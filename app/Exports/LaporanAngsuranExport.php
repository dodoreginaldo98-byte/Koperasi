<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LaporanAngsuranExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    ShouldAutoSize
{
    public function __construct(
        private Collection $data
    ) {}

    public function collection(): Collection
    {
        return $this->data;
    }

    public function headings(): array
{
    return [
        'Jatuh Tempo',
        'Tanggal Bayar',
        'No Anggota',
        'Nama Anggota',
        'Angsuran Ke',
        'Total Tagihan',
        'Total Dibayar',
        'Status',
    ];
}

public function map($row): array
{
    return [
        $row->jatuh_tempo?->format('d-m-Y'),
        $row->paid_at?->format('d-m-Y'),
        $row->pinjaman->anggota->no_anggota ?? '-',
        $row->pinjaman->anggota->nama ?? '-',
        $row->angsuran_ke,
        $row->total_tagihan,
        $row->total_dibayar,
        ucfirst(str_replace('_', ' ', $row->status)),
    ];
}
}