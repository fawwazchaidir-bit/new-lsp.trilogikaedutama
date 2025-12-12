<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $parents = Category::with(['children' => function($q){ $q->orderBy('name'); }])
            ->whereNull('parent_id')
            ->orderBy('name')
            ->get();
        return view('categories.index', compact('parents'));
    }

    public function create()
    {
        $parents = Category::whereNull('parent_id')->orderBy('name')->get();
        return view('categories.create', compact('parents'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:categories,id',
        ]);
        $data['slug'] = Str::slug($data['name']);

        Category::create($data);
        return redirect()->route('admin.categories.index')->with('success','Kategori berhasil dibuat');
    }

    public function edit(Category $category)
    {
        $parents = Category::whereNull('parent_id')->where('id','!=',$category->id)->orderBy('name')->get();
        return view('categories.edit', compact('category','parents'));
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:categories,id',
        ]);
        $data['slug'] = Str::slug($data['name']);

        // prevent setting itself as parent
        if(isset($data['parent_id']) && $data['parent_id'] == $category->id){
            return back()->withErrors(['parent_id' => 'Tidak boleh memilih diri sendiri sebagai parent']);
        }

        $category->update($data);
        return redirect()->route('admin.categories.index')->with('success','Kategori berhasil diperbarui');
    }

    public function destroy(Category $category)
    {
        if ($category->children()->exists()) {
            return back()->withErrors(['delete' => 'Hapus subkategori terlebih dahulu']);
        }
        if ($category->programs()->exists()) {
            return back()->withErrors(['delete' => 'Kategori terpakai oleh program']);
        }
        $category->delete();
        return redirect()->route('admin.categories.index')->with('success','Kategori dihapus');
    }
}
