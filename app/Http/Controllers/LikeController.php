<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;

class LikeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            if ($request->has('trashed') && $request->trashed == 1) {
                $likes = Like::withTrashed()->with(['user', 'product'])->where('user_id', Auth::id())->select(['id', 'user_id', 'product_id', 'created_at', 'deleted_at']);
            } else {
                $likes = Like::with(['user', 'product'])->where('user_id', Auth::id())->select(['id', 'user_id', 'product_id', 'created_at', 'deleted_at']);
            }

            return DataTables::of($likes)
                ->addColumn('user_name', function ($like) {
                    return $like->user->name;
                })
                ->addColumn('product_name', function ($like) {
                    return $like->product->name;
                })
                ->addColumn('product_price', function ($like) {
                    return 'Rp ' . number_format($like->product->price, 0, ',', '.');
                })
                ->addColumn('action', function ($like) {
                    $actions = '<a href="' . route('likes.show', $like->id) . '" class="btn btn-sm btn-info">View</a> ';

                    if ($like->deleted_at) {
                        $actions .= '<a href="' . route('likes.restore', $like->id) . '" class="btn btn-sm btn-warning">Restore</a> ';
                        $actions .= '<form action="' . route('likes.force-delete', $like->id) . '" method="POST" style="display:inline;">' .
                                   csrf_field() . method_field('DELETE') .
                                   '<button type="submit" class="btn btn-sm btn-danger" onclick="return confirm(\'Are you sure you want to permanently delete this like?\')">Force Delete</button>' .
                                   '</form>';
                    } else {
                        $actions .= '<form action="' . route('likes.destroy', $like->id) . '" method="POST" style="display:inline;">' .
                                   csrf_field() . method_field('DELETE') .
                                   '<button type="submit" class="btn btn-sm btn-danger" onclick="return confirm(\'Are you sure?\')">Remove Like</button>' .
                                   '</form>';
                    }

                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('likes.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::all();
        return view('likes.create', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $existingLike = Like::where('user_id', Auth::id())
                           ->where('product_id', $request->product_id)
                           ->first();

        if ($existingLike) {
            return redirect()->back()->with('error', 'You have already liked this product.');
        }

        Like::create([
            'user_id' => Auth::id(),
            'product_id' => $request->product_id,
        ]);

        return redirect()->route('likes.index')->with('success', 'Product liked successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Like $like)
    {
        if ($like->user_id !== Auth::id()) {
            abort(403);
        }
        return view('likes.show', compact('like'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Like $like)
    {
        if ($like->user_id !== Auth::id()) {
            abort(403);
        }
        $products = Product::all();
        return view('likes.edit', compact('like', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Like $like)
    {
        if ($like->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $like->update($request->only(['product_id']));

        return redirect()->route('likes.index')->with('success', 'Like updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Like $like)
    {
        if ($like->user_id !== Auth::id()) {
            abort(403);
        }

        $like->delete();

        return redirect()->route('likes.index')->with('success', 'Like removed successfully.');
    }

    /**
     * Restore the specified resource from soft delete.
     */
    public function restore($id)
    {
        $like = Like::withTrashed()->where('user_id', Auth::id())->findOrFail($id);
        $like->restore();

        return redirect()->route('likes.index')->with('success', 'Like restored successfully.');
    }

    /**
     * Force delete the specified resource.
     */
    public function forceDelete($id)
    {
        $like = Like::withTrashed()->where('user_id', Auth::id())->findOrFail($id);
        $like->forceDelete();

        return redirect()->route('likes.index')->with('success', 'Like permanently deleted successfully.');
    }

    /**
     * Toggle like for a product (AJAX endpoint)
     */
    public function toggle(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $like = Like::where('user_id', Auth::id())
                   ->where('product_id', $request->product_id)
                   ->first();

        if ($like) {
            $like->delete();
            return response()->json(['liked' => false, 'message' => 'Product unliked successfully.']);
        } else {
            Like::create([
                'user_id' => Auth::id(),
                'product_id' => $request->product_id,
            ]);
            return response()->json(['liked' => true, 'message' => 'Product liked successfully.']);
        }
    }
}
