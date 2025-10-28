<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class CategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:categories index')->only('index');
        $this->middleware('can:categories create')->only(['create', 'store']);
        $this->middleware('can:categories edit')->only(['edit', 'update']);
        $this->middleware('can:categories delete')->only('destroy');
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Category::withCount('products')->orderBy('created_at', 'desc');

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('created_at', function ($row) {
                    return $row->created_at->format('Y-m-d H:i:s');
                })
                ->addColumn('updated_at', function ($row) {
                    return $row->updated_at->format('Y-m-d H:i:s');
                })
                ->addColumn('checkbox', function ($row) {
                    return view('components.table.checkbox', ['value' => $row->id])->render();
                })
                ->addColumn('products_count', function ($row) {
                    return '<span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">'
                        . $row->products_count . ' Products</span>';
                })
                ->addColumn('actions', function ($row) {
                    $editUrl        = route('categories.edit', $row->id);
                    $deleteUrl      = route('categories.destroy', $row->id);
                    $permissionBase = 'categories';

                    return view('components.table.actions', compact('editUrl', 'deleteUrl', 'permissionBase'))->render();
                })
                ->rawColumns(['checkbox', 'products_count', 'actions'])
                ->make(true);
        }

        return view('dashboard.pages.categories.index');
    }

    public function create()
    {
        return view('dashboard.pages.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Category::create($validated);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil ditambahkan');
    }

    public function edit(Category $category)
    {
        return view('dashboard.pages.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $category->update($validated);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diupdate');
    }

    public function destroy(Category $category)
    {
        // Cek apakah masih ada produk di kategori ini
        if ($category->products()->count() > 0) {
            return redirect()->route('categories.index')
                ->with('error', 'Kategori tidak bisa dihapus karena masih ada produk');
        }

        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus');
    }
}
