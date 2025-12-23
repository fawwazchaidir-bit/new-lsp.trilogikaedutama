<?php

namespace App\Http\Controllers;

use App\Models\ReferralCode;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ReferralCodeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (request()->ajax()) {
            $data = ReferralCode::with('creator')->orderBy('created_at', 'desc');
            
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('type_badge', function ($row) {
                    if ($row->type === 'discount') {
                        return '<span class="badge bg-success">Diskon</span>';
                    }
                    return '<span class="badge bg-info">Cashback</span>';
                })
                ->addColumn('value_formatted', function ($row) {
                    if ($row->is_percentage) {
                        return number_format($row->value, 0) . '%';
                    }
                    return 'Rp ' . number_format($row->value, 0, ',', '.');
                })
                ->addColumn('status_badge', function ($row) {
                    if ($row->is_active) {
                        return '<span class="badge bg-success">Aktif</span>';
                    }
                    return '<span class="badge bg-secondary">Nonaktif</span>';
                })
                ->addColumn('creator_name', function ($row) {
                    return $row->creator->name ?? '-';
                })
                ->addColumn('action', function ($row) {
                    $editBtn = '<a href="' . route('referral-code.edit', $row->id) . '" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>';
                    $deleteBtn = '<button type="button" class="btn btn-sm btn-danger" onclick="deleteReferral(' . $row->id . ')"><i class="bi bi-trash"></i></button>';
                    return '<div class="btn-group">' . $editBtn . $deleteBtn . '</div>';
                })
                ->rawColumns(['type_badge', 'value_formatted', 'status_badge', 'action'])
                ->make(true);
        }

        return view('referral_code.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('referral_code.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:referral_codes,code',
            'name' => 'required|string|max:255',
            'type' => 'required|in:discount,cashback',
            'value' => 'required|numeric|min:0',
        ]);

        $validated['is_percentage'] = $request->has('is_percentage');
        $validated['is_active'] = $request->has('is_active');
        $validated['created_by'] = auth()->id();
        $validated['code'] = strtoupper($validated['code']);

        ReferralCode::create($validated);

        return redirect()->route('referral-code.index')
            ->with('success', 'Kode referral berhasil dibuat');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ReferralCode $referralCode)
    {
        return view('referral_code.edit', compact('referralCode'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ReferralCode $referralCode)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:referral_codes,code,' . $referralCode->id,
            'name' => 'required|string|max:255',
            'type' => 'required|in:discount,cashback',
            'value' => 'required|numeric|min:0',
        ]);

        $validated['is_percentage'] = $request->has('is_percentage');
        $validated['is_active'] = $request->has('is_active');
        $validated['code'] = strtoupper($validated['code']);

        $referralCode->update($validated);

        return redirect()->route('referral-code.index')
            ->with('success', 'Kode referral berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ReferralCode $referralCode)
    {
        $referralCode->delete();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['success' => 'Kode referral berhasil dihapus']);
        }

        return redirect()->route('referral-code.index')
            ->with('success', 'Kode referral berhasil dihapus');
    }

    /**
     * API endpoint to validate referral code
     */
    public function validateCode(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
            'price' => 'required|numeric|min:0',
        ]);

        $code = strtoupper($request->code);
        $price = $request->price;

        $referral = ReferralCode::where('code', $code)->first();

        if (!$referral) {
            return response()->json([
                'valid' => false,
                'message' => 'Kode referral tidak ditemukan',
            ], 404);
        }

        if (!$referral->isValid()) {
            return response()->json([
                'valid' => false,
                'message' => 'Kode referral tidak aktif',
            ], 400);
        }

        $discountAmount = $referral->calculateDiscount($price);

        return response()->json([
            'valid' => true,
            'referral' => [
                'id' => $referral->id,
                'code' => $referral->code,
                'name' => $referral->name,
                'type' => $referral->type,
                'value' => $referral->value,
                'is_percentage' => $referral->is_percentage,
            ],
            'discount_amount' => $discountAmount,
            'final_price' => $price - ($referral->type === 'discount' ? $discountAmount : 0),
            'cashback_amount' => $referral->type === 'cashback' ? $discountAmount : 0,
            'message' => $referral->type === 'discount' 
                ? 'Potongan Rp ' . number_format($discountAmount, 0, ',', '.') 
                : 'Cashback Rp ' . number_format($discountAmount, 0, ',', '.') . ' setelah pembayaran',
        ]);
    }
}
