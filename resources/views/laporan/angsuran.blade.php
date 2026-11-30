@extends('layouts.app')

@section('title', 'Laporan Angsuran')

@section('content')
    {{-- Filter --}}
    <div class="card card-outline card-primary">
        <div class="card-body">
            <form method="GET" action="{{ route('laporan.angsuran') }}" class="form-row">
                <div class="form-group col-md-3">
                    <label>Jatuh Tempo Dari</label>
                    <input type="date" name="tanggal_mulai" class="form-control"
                           value="{{ request('tanggal_mulai') }}">
                </div>

                <div class="form-group col-md-3">
                    <label>Jatuh Tempo Sampai</label>
                    <input type="date" name="tanggal_akhir" class="form-control"
                           value="{{ request('tanggal_akhir') }}">
                </div>

                <div class="form-group col-md-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="">Semua</option>
                        <option value="belum_bayar" @selected(request('status') === 'belum_bayar')>Belum bayar</option>
                        <option value="lunas" @selected(request('status') === 'lunas')>Lunas</option>
                    </select>
                </div>

                <div class="form-group col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary mr-2">Filter</button>
                    <a href="{{ route('laporan.angsuran.pdf', request()->query()) }}"
                       class="btn btn-danger">PDF</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Rekap --}}
    <div class="row">
        <div class="col-md-4">
            <div class="info-box">
                <div class="info-box-content">
                    <span class="info-box-text">Jumlah Angsuran</span>
                    <span class="info-box-number">{{ $rekap->jumlah_transaksi ?? 0 }}</span>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="info-box">
                <div class="info-box-content">
                    <span class="info-box-text">Total Tagihan</span>
                    <span class="info-box-number">
                        Rp {{ number_format($rekap->total_tagihan ?? 0, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="info-box">
                <div class="info-box-content">
                    <span class="info-box-text">Total Dibayar</span>
                    <span class="info-box-number">
                        Rp {{ number_format($rekap->total_dibayar ?? 0, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="card">
        <div class="card-body table-responsive p-0">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Anggota</th>
                        <th>Angsuran Ke</th>
                        <th>Jatuh Tempo</th>
                        <th>Tanggal Bayar</th>
                        <th class="text-right">Total Tagihan</th>
                        <th class="text-right">Total Dibayar</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($data as $index => $item)
                        <tr>
                            <td>{{ $data->firstItem() + $index }}</td>
                            <td>{{ $item->pinjaman->anggota->nama ?? '-' }}</td>
                            <td>{{ $item->angsuran_ke }}</td>
                            <td>{{ $item->jatuh_tempo?->format('d-m-Y') }}</td>
                            <td>{{ $item->paid_at?->format('d-m-Y') ?? '-' }}</td>
                            <td class="text-right">
                                Rp {{ number_format($item->total_tagihan, 0, ',', '.') }}
                            </td>
                            <td class="text-right">
                                Rp {{ number_format($item->total_dibayar, 0, ',', '.') }}
                            </td>
                            <td>{{ ucfirst(str_replace('_', ' ', $item->status)) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">Tidak ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            {{ $data->links() }}
        </div>
    </div>
@endsection