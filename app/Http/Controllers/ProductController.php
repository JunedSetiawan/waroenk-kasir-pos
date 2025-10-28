<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\View\ComponentAttributeBag;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:products index')->only('index', 'getActiveProducts');
        $this->middleware('can:products create')->only(['create', 'store']);
        $this->middleware('can:products edit')->only(['edit', 'update']);
        $this->middleware('can:products delete')->only('destroy');
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Product::with('category')->orderBy('created_at', 'desc');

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
                ->addColumn('image', function ($product) {
                    return view('components.table.thumbnail', [
                        'path' => $product->image ?  $product->image : null,
                        'attributes' => new ComponentAttributeBag(['class' => 'rounded'])
                    ])->render();
                })
                ->addColumn('category', function ($row) {
                    return $row->category ? $row->category->name : '-';
                })
                ->addColumn('price', function ($row) {
                    return 'Rp ' . number_format($row->price, 0, ',', '.');
                })
                ->addColumn('stock', function ($row) {
                    return $row->stock;
                })
                ->addColumn('is_active', function ($row) {
                    return $row->is_active
                        ? '<span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">Active</span>'
                        : '<span class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">Inactive</span>';
                })
                ->addColumn('actions', function ($row) {
                    $editUrl        = route('products.edit', $row->id);
                    $deleteUrl      = route('products.destroy', $row->id);
                    $permissionBase = 'products';

                    return view('components.table.actions', compact('editUrl', 'deleteUrl', 'permissionBase'))->render();
                })
                ->rawColumns(['checkbox', 'image', 'is_active', 'actions'])
                ->make(true);
        }

        return view('dashboard.pages.products.index');
    }

    public function create()
    {
        $categories = Category::get();
        return view('dashboard.pages.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|string',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|max:2048',
            'is_active' => 'required|boolean',
        ]);

        // Convert rupiah format to numeric
        $validated['price'] = unformatRupiah($validated['price']);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('images', 'public');
        }

        Product::create($validated);

        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        $categories = Category::get();
        return view('dashboard.pages.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|string',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'is_active' => 'boolean',
        ]);

        // Convert rupiah format to numeric
        $validated['price'] = unformatRupiah($validated['price']);

        if ($request->hasFile('image')) {
            // Hapus gambar lama
            if ($product->image) {
                Storage::disk('public')->delete('images/' . $product->image);
            }
            $validated['image'] = $request->file('image')->store('images', 'public');
        }

        $product->update($validated);

        return redirect()->route('products.index')->with('success', 'Produk berhasil diupdate');
    }

    // Hapus produk
    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete('images/' . $product->image);
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus');
    }

    // API untuk kasir - ambil produk aktif
    public function getActiveProducts()
    {
        $products = Product::with('category')
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->get();

        return response()->json($products);
    }
}
