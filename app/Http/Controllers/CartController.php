<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class CartController extends Controller
{
    // tampilkan halaman keranjang
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $carts = Cart::with(['product', 'user'])
                        ->where('user_id', Auth::id())
                        ->get();

            return DataTables::of($carts)
                ->addIndexColumn()
                ->addColumn('product_name', function($row){
                    return $row->product->name;
                })
                ->addColumn('user_name', function($row){
                    return $row->user->name;
                })
                ->addColumn('total_price', function($row){
                    return $row->quantity * $row->product->price;
                })
                ->addColumn('action', function($row){
                    return '<form method="POST" action="'.route('carts.force-delete', $row->id).'">
                                '.csrf_field().method_field('DELETE').'
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm(\'Yakin hapus?\')">Hapus</button>
                            </form>';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('cartt.index');
    }

    // tambah ke keranjang
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $productId = $request->product_id;
        $userId = Auth::id();

        // cek cart aktif
        $cart = Cart::where('user_id', $userId)
                    ->where('product_id', $productId)
                    ->first();

        if ($cart) {
            $cart->quantity += $request->quantity;
            $cart->save();
        } else {
            // cek cart soft deleted
            $cartDeleted = Cart::onlyTrashed()
                               ->where('user_id', $userId)
                               ->where('product_id', $productId)
                               ->first();

            if ($cartDeleted) {
                $cartDeleted->restore();
                $cartDeleted->quantity = $request->quantity;
                $cartDeleted->save();
            } else {
                Cart::create([
                    'user_id' => $userId,
                    'product_id' => $productId,
                    'quantity' => $request->quantity,
                ]);
            }
        }

        return redirect()->route('carts.index')->with('success', 'Produk berhasil ditambahkan ke keranjang');
    }

    // hapus (soft delete)
    public function destroy($id)
    {
        $cart = Cart::findOrFail($id);
        $cart->delete();
        return redirect()->route('carts.index')->with('success', 'Produk dihapus dari keranjang');
    }

    // restore cart soft deleted
    public function restore($id)
    {
        $cart = Cart::onlyTrashed()->findOrFail($id);
        $cart->restore();
        return redirect()->route('carts.index')->with('success', 'Produk berhasil dikembalikan');
    }

    // hapus permanen
    public function forceDelete($id)
    {
        $cart = Cart::onlyTrashed()->findOrFail($id);
        $cart->forceDelete();
        return redirect()->route('carts.index')->with('success', 'Produk berhasil dihapus permanen');
    }

    // checkout
    public function checkout()
    {
        $userId = Auth::id();
        $carts = Cart::with('product')->where('user_id', $userId)->get();

        if ($carts->isEmpty()) {
            return redirect()->route('carts.index')->with('error', 'Keranjang kosong');
        }

        $total = $carts->sum(function($cart){
            return $cart->quantity * $cart->product->price;
        });

        // bisa disesuaikan buat masuk ke table transactions
        // misal: Transaction::create([...]);

        // hapus semua  cart setelah checkout
        Cart::where('user_id', $userId)->delete();

        return redirect()->route('carts.index')->with('success', 'Checkout berhasil, total: Rp '.$total);
    }
}
