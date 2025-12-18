<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Exports\TransactionExport;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource (Admin).
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $transactions = Transaction::with(['user', 'product'])->orderBy('created_at', 'desc')->get();

            return DataTables::of($transactions)
                ->addIndexColumn()
                ->addColumn('user_name', fn($row) => $row->user->name ?? '-')
                ->addColumn('product_name', fn($row) => $row->product->name ?? '-')
                ->addColumn('total_price', fn($row) => 'Rp ' . number_format($row->total_price, 0, ',', '.'))
                ->addColumn('action', function($row) {
                    if ($row->status === 'pending') {
                        return '<form method="POST" action="' . route('transactions.cancel', $row->id) . '" style="display:inline;">'
                            . csrf_field() .
                            '<button type="submit" class="btn btn-danger btn-sm" onclick="return confirm(\'Yakin ingin membatalkan pesanan ini?\')">Batalkan</button>
                        </form>';
                    }
                    return '<span class="badge bg-secondary">Dibatalkan</span>';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        $transactions = Transaction::with(['user', 'product'])->orderBy('created_at', 'desc')->get();
        return view('transactions.index', compact('transactions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('transactions.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'total_price' => 'required|numeric|min:0',
            'status' => 'required|string'
        ]);

        Transaction::create($validated);
        return redirect()->route('transactions.index')->with('success', 'Transaction created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaction $transaction)
    {
        return view('transactions.show', compact('transaction'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaction $transaction)
    {
        return view('transactions.edit', compact('transaction'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'total_price' => 'required|numeric|min:0',
            'status' => 'required|string'
        ]);

        $transaction->update($validated);
        return redirect()->route('transactions.index')->with('success', 'Transaction updated successfully.');
    }

    /**
     * Remove the specified resource from storage (soft delete).
     */
    public function destroy(Transaction $transaction)
    {
        $transaction->delete();
        return redirect()->route('transactions.index')->with('success', 'Transaction deleted successfully.');
    }

    /**
     * Restore a soft-deleted transaction.
     */
    public function restore($id)
    {
        $transaction = Transaction::withTrashed()->findOrFail($id);
        $transaction->restore();
        return redirect()->route('transactions.index')->with('success', 'Transaction restored successfully.');
    }

    /**
     * Permanently delete a transaction.
     */
    public function forceDelete($id)
    {
        $transaction = Transaction::withTrashed()->findOrFail($id);
        $transaction->forceDelete();
        return redirect()->route('transactions.index')->with('success', 'Transaction permanently deleted.');
    }

    /**
     * Export transactions to Excel.
     */
    public function export()
    {
        return Excel::download(new TransactionExport, 'transactions.xlsx');
    }

    /**
     * Cancel a single transaction (for admin).
     */
    public function cancel($id)
    {
        $transaction = Transaction::findOrFail($id);
        $transaction->update(['status' => 'cancelled']);
        return redirect()->back()->with('success', 'Pesanan berhasil dibatalkan.');
    }

    // ─────────────────────────────────────────────
    // USER TRANSACTIONS
    // ─────────────────────────────────────────────

    /**
     * Menampilkan daftar transaksi milik user yang login.
     */
    public function userIndex(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            abort(403);
        }

        $transactions = Transaction::with(['product'])
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy(fn($item) => $item->created_at->format('Y-m-d H'));

        return view('users.transactions.index', compact('transactions'));
    }

    /**
     * Menampilkan detail transaksi milik user yang login.
     */
    public function userShow(Request $request, Transaction $transaction)
    {
        $user = $request->user();
        if (!$user || $transaction->user_id !== $user->id) {
            abort(403);
        }

        return view('users.transactions.show', compact('transaction'));
    }

    /**
     * Membatalkan transaksi milik user yang login dengan pengembalian stok.
     */
    public function userCancel(Request $request, Transaction $transaction)
    {
        $user = $request->user();
        if (!$user || $transaction->user_id !== $user->id) {
            abort(403);
        }

        if ($transaction->status !== 'pending') {
            return redirect()->back()->with('error', 'Hanya pesanan pending yang bisa dibatalkan.');
        }

        // ✅ AMAN: Gunakan DB transaction untuk jamin konsistensi data
        DB::transaction(function () use ($transaction) {
            $transaction->update(['status' => 'cancelled']);
            if ($transaction->product) {
                $transaction->product->increment('stock', $transaction->quantity);
            }
        });

        return redirect()->route('users.transactions.index')
                        ->with('success', 'Pesanan dibatalkan dan stok dikembalikan.');
    }
}