<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\HtmlString;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (request()->ajax()) {
            $users = User::orderBy('created_at', 'desc');
            $number = 1;

            return datatables()->of($users)
                ->addColumn('DT_RowIndex', function () use (&$number) {
                    return $number++;
                })
                ->addColumn('action', function (User $row) {
                    $button = '';
                    if (auth()->user()->can('update', $row)) {
                        $button .= '<a href="javascript:void(0)" id="btn-edit-post" class="btn icon btn-primary btn-edit" data-id="' . $row->id . '"><i class="bi bi-diagram-2"></i></a> ';
                    }
                    if (auth()->user()->can('delete', $row)) {
                        $button .= '<a href="javascript:void(0)" class="btn icon btn-danger" onclick="deleteUser(' . $row->id . ')"><i class="bi bi-trash"></i></a>';
                    }

                    return new HtmlString($button);
                })
                ->addColumn('role', function (User $row) {
                    $badges = array_map(
                        fn ($role) => '<span class="badge bg-secondary">' . e(ucfirst($role)) . '</span>',
                        $row->getRoleNames()->toArray()
                    );

                    return empty($badges) ? '<span class="badge bg-light text-dark">No Role</span>' : implode(' ', $badges);
                })
                ->rawColumns(['role', 'action'])
                ->make(true);
        }

        $roles = User::ROLES;

        return view('user.index', compact('roles'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', User::class);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => ['required', Rules\Password::defaults()],
            'role' => ['required', Rule::in(User::ROLES)],
        ]);

        $user = (new User)->forceFill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'email_verified_at' => now(),
        ]);
        $user->save();
        $user->syncRoles([$validated['role']]);

        return redirect()->route('user.index')->with('success', 'Akun berhasil dibuat');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $this->authorize('update', $user);

        return response()->json([
            'status' => 200,
            'message' => 'Success',
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->roles->first()->name ?? '',
                'can_change_role' => auth()->user()->can('changeRole', $user),
            ],
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $this->authorize('update', $user);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => ['sometimes', 'required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['sometimes', 'required', Rule::in(User::ROLES)],
        ]);

        if (isset($validated['role']) && ! $user->hasRole($validated['role'])) {
            $this->authorize('changeRole', $user);
            $user->syncRoles([$validated['role']]);
        }

        $user->update(collect($validated)->only(['name', 'email'])->all());

        return redirect()->back()->with('success', 'Data akun berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $this->authorize('delete', $user);

        $user->delete();

        // 303 supaya fetch() mengikuti pengalihan dengan GET, bukan DELETE.
        return redirect()->route('user.index', [], 303)->with('success', 'data berhasil di hapus');
    }
}
