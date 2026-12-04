<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Pelanggan;
use App\Models\Gedung;

class Transaksicontroller extends Controller
{
    public function index()
    {
        $data = Transaksi::latest()->paginate(5);
        return view('transaksi.index',compact('data'))
            ->with('i', (request()->input('page', 1) - 1) * 5);
    }

    public function create()
    {
        $pelanggan = Pelanggan::pluck('nama_lengkap','id');
        $gedung = Gedung::pluck('nama_gedung','id');
        return view('transaksi.create',compact('pelanggan','gedung'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_pelanggan' => 'required',
            'id_gedung' => 'required',
            'tanggal' => 'required',
            'jam_masuk' => 'required',
            'jumlah_jam' => 'required',
            'keterangan' => 'required',
        ]);

        $gedungModel = Gedung::find($request->input('id_gedung'));
        $total_pembayaran = $gedungModel->tarif * $request->input('jumlah_jam');

        Transaksi::create([
            'id_pelanggan' => $request->input('id_pelanggan'),
            'id_gedung' => $request->input('id_gedung'),
            'tanggal' => $request->input('tanggal'),
            'jam_masuk' => $request->input('jam_masuk'),
            'jumlah_jam' => $request->input('jumlah_jam'),
            'total_pembayaran' => $total_pembayaran,
            'keterangan' => $request->input('keterangan'),
        ]);

        return redirect()->route('transaksis.index')
                        ->with('success','transaksi created successfully.');
    }

    public function show(Transaksi $transaksi)
    {
        return view('transaksi.show',compact('transaksi'));
    }

    public function edit(Transaksi $transaksi)
    {
        $pelanggan = Pelanggan::pluck('nama_lengkap','id');
        $gedung = Gedung::pluck('nama_gedung','id');
        return view('transaksi.edit',compact('transaksi','pelanggan','gedung'));
    }

    public function update(Request $request, Transaksi $transaksi): RedirectResponse
    {
        $request->validate([
            'id_pelanggan' => 'required',
            'id_gedung' => 'required',
            'tanggal' => 'required',
            'jam_masuk' => 'required',
            'jumlah_jam' => 'required',
            'keterangan' => 'required',
        ]);

        $gedungModel = Gedung::find($request->input('id_gedung'));
        $total_pembayaran = $gedungModel->tarif * $request->input('jumlah_jam');

        $transaksi->update([
            'id_pelanggan' => $request->input('id_pelanggan'),
            'id_gedung' => $request->input('id_gedung'),
            'tanggal' => $request->input('tanggal'),
            'jam_masuk' => $request->input('jam_masuk'),
            'jumlah_jam' => $request->input('jumlah_jam'),
            'total_pembayaran' => $total_pembayaran,
            'keterangan' => $request->input('keterangan'),
        ]);

        return redirect()->route('transaksis.index')
                        ->with('success','transaksi updated successfully');
    }

    public function destroy(Transaksi $transaksi): RedirectResponse
    {
        $transaksi->delete();
        return redirect()->route('transaksis.index')
                        ->with('success','Transaksi deleted successfully');
    }

    // === TAMBAHAN BARU UNTUK KWITANSI RAPI ===
    public function kwitansi($id)
    {
        $transaksi = Transaksi::with(['pelanggan','gedung'])->findOrFail($id);
        return view('transaksi.kwitansi', compact('transaksi'));
    }
}
