<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CartController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $carts = Cart::with(['product', 'user'])
                        ->where('user_id', Auth::id())
                        ->get();

            return DataTables::of($carts)
                ->addIndexColumn()
                ->addColumn('product_name', function($row){
                    if ($row->product) {
                        return $row->product->name;
                    }
                    return 'Produk tidak ditemukan';
                })
                ->addColumn('user_name', function($row){
                    return $row->user->name;
                })
                ->addColumn('total_price', function($row){
                    if ($row->product) {
                        return $row->quantity * $row->product->price;
                    }
                    return 0;
                })
                ->addColumn('action', function($row){
                    return '<form method="POST" action="'.route('carts.destroy', $row->id).'">
                                '.csrf_field().method_field('DELETE').'
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm(\'Yakin hapus dari keranjang?\')">Hapus</button>
                            </form>';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        $carts = Cart::with(['product'])->where('user_id', Auth::id())->get();
        return view('cart.index', compact('carts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $user = $request->user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $productId = $request->product_id;
        $userId = $user->id;
        $product = Product::find($productId);

        if (!$product) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan.');
        }

        if ($request->quantity > $product->stock) {
            return redirect()->back()->with('error', 'Jumlah melebihi stok tersedia (' . $product->stock . ')');
        }

        $cart = Cart::withTrashed()
                    ->where('user_id', $userId)
                    ->where('product_id', $productId)
                    ->first();

        if ($cart) {
            if ($cart->trashed()) {
                $cart->restore();
            }

            $newQuantity = $cart->quantity + $request->quantity;
            if ($newQuantity > $product->stock) {
                return redirect()->back()->with('error', 'Total jumlah melebihi stok (' . $product->stock . ')');
            }

            $cart->quantity = $newQuantity;
            $cart->save();
        } else {
            Cart::create([
                'user_id' => $userId,
                'product_id' => $productId,
                'quantity' => $request->quantity,
            ]);
        }

        return redirect()->route('carts.index')->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function destroy($id)
    {
        $user = request()->user();
        if (!$user) {
            return redirect()->route('login');
        }

        $cart = Cart::where('id', $id)->where('user_id', $user->id)->first();
        if (!$cart) {
            return redirect()->route('carts.index')->with('error', 'Item keranjang tidak ditemukan.');
        }

        $cart->delete();
        return redirect()->route('carts.index')->with('success', 'Produk dihapus dari keranjang.');
    }

    public function restore($id)
    {
        $user = request()->user();
        if (!$user) {
            return redirect()->route('login');
        }

        $cart = Cart::onlyTrashed()
                    ->where('id', $id)
                    ->where('user_id', $user->id)
                    ->first();

        if (!$cart) {
            return redirect()->route('carts.index')->with('error', 'Item tidak ditemukan.');
        }

        $cart->restore();
        return redirect()->route('carts.index')->with('success', 'Produk berhasil dikembalikan ke keranjang.');
    }

    public function forceDelete($id)
    {
        $user = request()->user();
        if (!$user) {
            return redirect()->route('login');
        }

        $cart = Cart::withTrashed()
                    ->where('id', $id)
                    ->where('user_id', $user->id)
                    ->first();

        if (!$cart) {
            return redirect()->route('carts.index')->with('error', 'Item tidak ditemukan.');
        }

        $cart->forceDelete();
        return redirect()->route('carts.index')->with('success', 'Produk dihapus permanen.');
    }

    public function checkout(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $carts = Cart::with('product')->where('user_id', $user->id)->get();

        if ($carts->isEmpty()) {
            return redirect()->route('carts.index')->with('error', 'Keranjang kosong.');
        }

        foreach ($carts as $cart) {
            $product = $cart->product;
            if (!$product) {
                return redirect()->route('carts.index')->with('error', 'Salah satu produk tidak ditemukan.');
            }
            if ($cart->quantity > $product->stock) {
                $productName = $product->name ?? 'produk';
                return redirect()->route('carts.index')->with('error', 'Stok ' . $productName . ' tidak mencukupi.');
            }
        }

        try {
            DB::transaction(function () use ($carts, $user) {
                $timestamp = now();
                foreach ($carts as $cart) {
                    Transaction::create([
                        'user_id' => $user->id,
                        'product_id' => $cart->product->id,
                        'quantity' => $cart->quantity,
                        'total_price' => $cart->quantity * $cart->product->price,
                        'status' => 'pending',
                        'created_at' => $timestamp,
                        'updated_at' => $timestamp,
                    ]);

                    $cart->product->decrement('stock', $cart->quantity);
                }

                Cart::where('user_id', $user->id)->delete();
            });

            return redirect()->route('users.transactions.index')
                             ->with('success', 'Checkout berhasil! Silakan cek riwayat transaksi Anda.');
        } catch (\Exception $e) {
            Log::error('Checkout error: ' . $e->getMessage());
            return redirect()->route('carts.index')
                             ->with('error', 'Checkout gagal. Silakan coba lagi.');
        }
    }
}