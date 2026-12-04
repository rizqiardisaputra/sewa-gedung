<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;

class LaporanController extends Controller
{
    // Laporan per tanggal (buat kwitansi / bukti sewa)
    public function tanggal(Request $request, $tanggal_transaksi = null)
    {
        $tanggal = $tanggal_transaksi ?? $request->tanggal;
        $data = collect();
        if ($tanggal) {
            $data = Transaksi::with(['pelanggan', 'gedung'])
                    ->whereDate('tanggal', $tanggal)
                    ->latest()
                    ->get();
        } else {
            // kalau tidak pilih tanggal, tampilkan 20 terbaru biar tidak kosong
            $data = Transaksi::with(['pelanggan', 'gedung'])->latest()->take(20)->get();
        }
        return view('laporan.tanggal', compact('data', 'tanggal'));
    }

    // Print per tanggal
    public function print($tanggal = null)
    {
        if (!$tanggal) {
            return redirect()->route('laporans.tanggal');
        }
        $data = Transaksi::with(['pelanggan', 'gedung'])
                ->whereDate('tanggal', $tanggal)
                ->get();
        return view('laporan.print', compact('data', 'tanggal'));
    }

    // LAPORAN KEUANGAN - REKAP TAHUNAN & BULANAN (bukan kwitansi)
    public function keuangan(Request $request)
    {
        // Tahun yang dipilih, default tahun ini
        $tahunDipilih = $request->tahun ?? date('Y');

        // 1. Rekap per TAHUN (untuk melihat semua tahun ada berapa)
        $perTahun = Transaksi::selectRaw("YEAR(tanggal) as tahun, COUNT(*) as jml_transaksi, SUM(total_pembayaran) as total_pendapatan")
                    ->groupBy('tahun')
                    ->orderBy('tahun', 'desc')
                    ->get();

        // Jika belum ada data sama sekali, buat tahun sekarang biar dropdown tidak kosong
        if ($perTahun->isEmpty()) {
            $perTahun = collect([ (object)['tahun' => date('Y'), 'jml_transaksi' => 0, 'total_pendapatan' => 0] ]);
        }

        // 2. Rekap per BULAN di tahun yang dipilih
        $perBulan = Transaksi::selectRaw("MONTH(tanggal) as bulan, COUNT(*) as jml_transaksi, SUM(total_pembayaran) as total_pendapatan")
                    ->whereYear('tanggal', $tahunDipilih)
                    ->groupBy('bulan')
                    ->orderBy('bulan')
                    ->get();

        // 3. Total untuk tahun yang dipilih
        $totalTahunIni = Transaksi::whereYear('tanggal', $tahunDipilih)->sum('total_pembayaran');
        $jmlTahunIni = Transaksi::whereYear('tanggal', $tahunDipilih)->count();

        return view('laporan.keuangan', compact('tahunDipilih','perTahun','perBulan','totalTahunIni','jmlTahunIni'));
    }
}
