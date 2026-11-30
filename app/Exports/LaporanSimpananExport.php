<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LaporanSimpananExport implements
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
            'Kode Transaksi',
            'Tanggal',
            'No Anggota',
            'Nama Anggota',
            'Jenis Simpanan',
            'Nominal',
            'Status',
        ];
    }

    public function map($row): array
    {
        return [
            $row->kode_transaksi,
            $row->tanggal_transaksi,
            $row->anggota->no_anggota ?? '-',
            $row->anggota->nama ?? '-',
            ucfirst($row->jenis),
            $row->nominal,
            ucfirst($row->status),
        ];
    }
}