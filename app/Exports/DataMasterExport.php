<?php

namespace App\Exports;

use App\Models\DataMaster;

// 🔴 INI WAJIB ADA (jangan kurang satu pun)
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class DataMasterExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    public function collection()
    {
        return DataMaster::select(
            'id',
            'name',
            'description',
            'category',
            'created_at'
        )->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama',
            'Deskripsi',
            'Kategori',
            'Created At',
        ];
    }
}
