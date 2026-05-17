<?php

namespace App\Exports;

use App\Models\Peminjaman;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PeminjamanExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        // Ambil semua data peminjaman beserta relasi user-nya
        return Peminjaman::with('user')->get();
    }

    public function headings(): array
    {
        // Ini buat judul di baris paling atas Excel lu
        return [
            'No',
            'Nama Peminjam',
            'Nama Alat',
            'Tanggal Pinjam',
            'Tanggal Kembali',
            'Status'
        ];
    }

    public function map($pinjam): array
    {
        // Ini buat nyocokin datanya per baris
        static $no = 0;
        $no++;
        
        return [
            $no,
            $pinjam->user->name ?? 'User Dihapus',
            $pinjam->alat,
            \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->format('d-M-Y'),
            \Carbon\Carbon::parse($pinjam->tanggal_kembali)->format('d-M-Y'),
            $pinjam->status
        ];
    }
}