<?php

namespace App\Http\Controllers;

use App\Exports\LaporanAngsuranExport;
use App\Exports\LaporanPinjamanExport;
use App\Exports\LaporanSimpananExport;
use App\Models\Angsuran;
use App\Models\Pinjaman;
use App\Models\Simpanan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    private function periode(Request $request): array
    {
        $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_akhir' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
        ]);

        return [
            $request->tanggal_mulai,
            $request->tanggal_akhir,
        ];
    }

    private function queryPinjaman(Request $request)
    {
        [$mulai, $akhir] = $this->periode($request);

        return Pinjaman::with('anggota')
            ->when($mulai, fn ($q) => $q->whereDate('created_at', '>=', $mulai))
            ->when($akhir, fn ($q) => $q->whereDate('created_at', '<=', $akhir))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest();
    }

    private function querySimpanan(Request $request)
    {
        [$mulai, $akhir] = $this->periode($request);

        return Simpanan::with('anggota')
            ->when($mulai, fn ($q) => $q->whereDate('tanggal_transaksi', '>=', $mulai))
            ->when($akhir, fn ($q) => $q->whereDate('tanggal_transaksi', '<=', $akhir))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('jenis'), fn ($q) => $q->where('jenis', $request->jenis))
            ->latest('tanggal_transaksi');
    }

   private function queryAngsuran(Request $request)
{
    [$mulai, $akhir] = $this->periode($request);

    return Angsuran::with('pinjaman.anggota')
        ->when($mulai, fn ($q) => $q->whereDate('jatuh_tempo', '>=', $mulai))
        ->when($akhir, fn ($q) => $q->whereDate('jatuh_tempo', '<=', $akhir))
        ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
        ->latest('jatuh_tempo');
}
public function pinjaman(Request $request)
{
    $data = $this->queryPinjaman($request)
        ->paginate(15)
        ->withQueryString();

    $rekap = $this->queryPinjaman($request)
        ->reorder()
        ->selectRaw('
            COUNT(*) as jumlah_transaksi,
            SUM(jumlah_pengajuan) as total_pengajuan,
            SUM(jumlah_disetujui) as total_disetujui
        ')
        ->first();

    $tunggakan = Angsuran::with('pinjaman.anggota')
        ->where('status', 'belum_bayar')
        ->whereDate('jatuh_tempo', '<', now())
        ->orderBy('jatuh_tempo')
        ->get();

    return view('laporan.pinjaman', compact('data', 'rekap', 'tunggakan'));
}

    public function simpanan(Request $request)
    {
        $data = $this->querySimpanan($request)
            ->paginate(15)
            ->withQueryString();

        // Rekap penerimaan hanya transaksi terverifikasi.
        $rekap = $this->querySimpanan($request)
            ->where('status', 'terverifikasi')
            ->reorder()
            ->selectRaw('
                COUNT(*) as jumlah_transaksi,
                SUM(nominal) as total_simpanan
            ')
            ->first();

        return view('laporan.simpanan', compact('data', 'rekap'));
    }

    public function angsuran(Request $request)
    {
        $data = $this->queryAngsuran($request)
            ->paginate(15)
            ->withQueryString();

       $rekap = $this->queryAngsuran($request)
    ->reorder()
    ->selectRaw('
        COUNT(*) as jumlah_transaksi,
        SUM(total_tagihan) as total_tagihan,
        SUM(total_dibayar) as total_dibayar
    ')
    ->first();

        return view('laporan.angsuran', compact('data', 'rekap'));
    }

    // PDF

    public function pinjamanPdf(Request $request)
    {
        $data = $this->queryPinjaman($request)->get();

        return Pdf::loadView('laporan.pdf.pinjaman', compact('data'))
            ->setPaper('a4', 'landscape')
            ->download('laporan-pinjaman.pdf');
    }

    public function simpananPdf(Request $request)
    {
        $data = $this->querySimpanan($request)->get();

        return Pdf::loadView('laporan.pdf.simpanan', compact('data'))
            ->setPaper('a4', 'landscape')
            ->download('laporan-simpanan.pdf');
    }

    public function angsuranPdf(Request $request)
    {
        $data = $this->queryAngsuran($request)->get();

        return Pdf::loadView('laporan.pdf.angsuran', compact('data'))
            ->setPaper('a4', 'landscape')
            ->download('laporan-angsuran.pdf');
    }

    // Excel

    public function pinjamanExcel(Request $request)
    {
        return Excel::download(
            new LaporanPinjamanExport($this->queryPinjaman($request)->get()),
            'laporan-pinjaman.xlsx'
        );
    }

    public function simpananExcel(Request $request)
    {
        return Excel::download(
            new LaporanSimpananExport($this->querySimpanan($request)->get()),
            'laporan-simpanan.xlsx'
        );
    }

    public function angsuranExcel(Request $request)
    {
        return Excel::download(
            new LaporanAngsuranExport($this->queryAngsuran($request)->get()),
            'laporan-angsuran.xlsx'
        );
    }
}