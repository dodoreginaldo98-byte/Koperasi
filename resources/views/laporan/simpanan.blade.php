@extends('layouts.app')

@section('title', 'Laporan Simpanan')

@section('content')
    {{-- Filter --}}
    <div class="card card-outline card-primary">
        <div class="card-body">
            <form method="GET" action="{{ route('laporan.simpanan') }}" class="form-row">
                <div class="form-group col-md-3">
                    <label>Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" class="form-control"
                           value="{{ request('tanggal_mulai') }}">
                </div>

                <div class="form-group col-md-3">
                    <label>Tanggal Akhir</label>
                    <input type="date" name="tanggal_akhir" class="form-control"
                           value="{{ request('tanggal_akhir') }}">
                </div>

                <div class="form-group col-md-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="">Semua</option>
                        <option value="terverifikasi" @selected(request('status') === 'terverifikasi')>Terverifikasi</option>
                        <option value="menunggu" @selected(request('status') === 'menunggu')>Menunggu</option>
                    </select>
                </div>

                <div class="form-group col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary mr-2">Filter</button>
                    <a href="{{ route('laporan.simpanan.pdf', request()->query()) }}"
                       class="btn btn-danger mr-2">PDF</a>
                    <a href="{{ route('laporan.simpanan.excel', request()->query()) }}"
                       class="btn btn-success">Excel</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Rekap --}}
    <div class="row">
        <div class="col-md-6">
            <div class="info-box">
                <div class="info-box-content">
                    <span class="info-box-text">Jumlah Transaksi (Terverifikasi)</span>
                    <span class="info-box-number">{{ $rekap->jumlah_transaksi ?? 0 }}</span>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="info-box">
                <div class="info-box-content">
                    <span class="info-box-text">Total Simpanan</span>
                    <span class="info-box-number">
                        Rp {{ number_format($rekap->total_simpanan ?? 0, 0, ',', '.') }}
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
                        <th>Kode Transaksi</th>
                        <th>Tanggal</th>
                        <th>Anggota</th>
                        <th>Jenis</th>
                        <th class="text-right">Nominal</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($data as $index => $item)
                        <tr>
                            <td>{{ $data->firstItem() + $index }}</td>
                            <td>{{ $item->kode_transaksi }}</td>
                            <td>{{ $item->tanggal_transaksi?->format('d-m-Y') }}</td>
                            <td>{{ $item->anggota->nama ?? '-' }}</td>
                            <td>{{ ucfirst($item->jenis) }}</td>
                            <td class="text-right">
                                Rp {{ number_format($item->nominal, 0, ',', '.') }}
                            </td>
                            <td>{{ ucfirst($item->status) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada data.</td>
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