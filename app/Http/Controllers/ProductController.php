<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\DataTables;

class ProductController extends Controller
{


    // ============================
    // DATATABLES AJAX DATA
    // ============================
    public function getData(Request $request)
    {
        // Handle exact match checking for smart search
        if ($request->has('check_exact') && $request->check_exact == 1 && $request->has('search')) {
            $searchTerm = trim($request->search);

            $exactMatches = Product::where(function ($q) use ($searchTerm) {
                $q->whereRaw('LOWER(name) = ?', [strtolower($searchTerm)])
                  ->orWhere('id', '=', $searchTerm);
            })->get();

            if ($exactMatches->count() === 1) {
                return response()->json([
                    'exact_match' => true,
                    'product_id' => $exactMatches->first()->id
                ]);
            }

            return response()->json(['exact_match' => false]);
        }

        $query = Product::query();

        if ($request->trashed) {
            $query = Product::onlyTrashed();
        }

        // Handle URL-based search parameter (for direct links)
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'LIKE', '%' . $searchTerm . '%')
                  ->orWhere('brand', 'LIKE', '%' . $searchTerm . '%')
                  ->orWhere('category', 'LIKE', '%' . $searchTerm . '%')
                  ->orWhere('id', 'LIKE', '%' . $searchTerm . '%');
            });
        }

        $user = $request->user();

        // Only filter by user_id for non-admin users
        if ($user && $user->role !== 'admin') {
            $query->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhereNull('user_id');
            });
        }

        return DataTables::of($query)
            ->addColumn('action', function ($row) {
                return '
                    <a href="'.route('products.show', $row->id).'" class="btn btn-info btn-sm">View</a>
                    <a href="'.route('products.edit', $row->id).'" class="btn btn-primary btn-sm">Edit</a>
                    <form action="'.route('products.destroy', $row->id).'" method="POST" style="display:inline-block;">
                        '.csrf_field().'
                        '.method_field("DELETE").'
                        <button class="btn btn-danger btn-sm" onclick="return confirm(`Hapus?`)">Delete</button>
                    </form>
                ';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'      => 'required',
            'brand'     => 'required',
            'category'  => 'required',
            'price'     => 'required|numeric',
            'stock'     => 'required|numeric',
            'image'     => 'required|image|mimes:jpg,png,gif|max:2048',
        ]);

        $data['user_id'] = Auth::id();

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $data['image'] = $imagePath;
        }

        Product::create($data);

        return redirect()->route('admin.products')->with('success', 'Produk ditambahkan');
    }

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name'      => 'required',
            'brand'     => 'required',
            'category'  => 'required',
            'price'     => 'required|numeric',
            'stock'     => 'required|numeric',
            'image'     => 'required|image|mimes:jpg,png,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            // Store new image
            $imagePath = $request->file('image')->store('products', 'public');
            $data['image'] = $imagePath;
        }

        $product->update($data);

        return redirect()->route('admin.products')->with('success', 'Produk diupdate');
    }

    public function destroy(Product $product)
    {
        // Delete image if exists
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();
        return redirect()->route('products.index')->with('success', 'Produk dihapus');
    }
}
