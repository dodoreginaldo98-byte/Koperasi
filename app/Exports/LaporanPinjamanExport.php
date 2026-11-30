<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LaporanPinjamanExport implements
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
            'Tanggal Pengajuan',
            'No Anggota',
            'Nama Anggota',
            'Jumlah Pengajuan',
            'Jumlah Disetujui',
            'Bunga (%)',
            'Tenor (Bulan)',
            'Status',
        ];
    }

    public function map($row): array
    {
        return [
            $row->created_at?->format('d-m-Y'),
            $row->anggota->no_anggota ?? '-',
            $row->anggota->nama ?? '-',
            $row->jumlah_pengajuan,
            $row->jumlah_disetujui,
            $row->bunga_persen,
            $row->tenor_bulan,
            ucfirst($row->status),
        ];
    }
}