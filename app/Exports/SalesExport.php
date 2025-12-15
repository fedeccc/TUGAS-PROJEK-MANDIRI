<?php

namespace App\Exports;

use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class SalesExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    protected $from;
    protected $to;

    /**
     * Optional: terima filter tanggal jika mau.
     * new SalesExport('2025-01-01', '2025-12-31')
     */
    public function __construct($from = null, $to = null)
    {
        $this->from = $from;
        $this->to = $to;
    }

    /**
     * Kembalikan koleksi yang akan diexport.
     */
    public function collection()
    {
        $query = Transaction::with(['user', 'product']);

        if ($this->from) {
            $query->whereDate('created_at', '>=', $this->from);
        }
        if ($this->to) {
            $query->whereDate('created_at', '<=', $this->to);
        }

        // Ambil data lalu map ke array sederhana agar format Excel rapi
        return $query->get()->map(function (Transaction $t) {
            return [
                'id'          => $t->id,
                'user'        => $t->user?->name,
                'product'     => $t->product?->name,
                'quantity'    => $t->quantity ?? null,
                'total_price' => $t->total_price,
                'created_at'  => $t->created_at?->toDateTimeString(),
            ];
        });
    }

    /**
     * Heading kolom Excel
     */
    public function headings(): array
    {
        return [
            'ID',
            'User',
            'Product',
            'Quantity',
            'Total Price',
            'Created At',
        ];
    }
}
