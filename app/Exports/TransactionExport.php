<?php

namespace App\Exports;

use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class TransactionExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    /**
     * Ambil semua transaksi beserta relasinya
     *
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Transaction::with(['user', 'product'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Judul kolom di Excel
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'ID Transaksi',
            'Nama Pembeli',
            'Email Pembeli',
            'Nama Produk',
            'Kategori Produk',
            'Harga Satuan',
            'Jumlah',
            'Total Harga',
            'Tanggal Transaksi',
            'Jam Transaksi'
        ];
    }

    /**
     * Mapping data tiap baris
     *
     * @param mixed $transaction
     * @return array
     */
    public function map($transaction): array
    {
        return [
            $transaction->id,
            $transaction->user ? $transaction->user->name : '-',
            $transaction->user ? $transaction->user->email : '-',
            $transaction->product ? $transaction->product->name : '-',
            $transaction->product ? ($transaction->product->category ?? 'Tidak ada kategori') : '-',
            $transaction->product ? 'Rp ' . number_format($transaction->product->price, 0, ',', '.') : '-',
            $transaction->quantity,
            'Rp ' . number_format($transaction->total_price, 0, ',', '.'),
            $transaction->created_at->format('d/m/Y'),
            $transaction->created_at->format('H:i:s')
        ];
    }
}
