<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gedung;
use Illuminate\Http\RedirectResponse;

class GedungController extends Controller
{
    public function index()
    {
        $data = Gedung::latest()->paginate(5);
        return view('gedung.index',compact('data'))
            ->with('i', (request()->input('page', 1) - 1) * 5);
    }

    public function create()
    {
        return view('gedung.create');
    }

    // Fungsi bantu buat bersihin Rp, titik, koma
    private function cleanTarif($tarif)
    {
        return (int) preg_replace('/[^0-9]/', '', $tarif);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_gedung' => 'required',
            'lokasi' => 'required',
            'kapasitas' => 'required',
            'tarif' => 'required',
        ]);

        Gedung::create([
            'nama_gedung' => $request->nama_gedung,
            'lokasi' => $request->lokasi,
            'kapasitas' => $request->kapasitas,
            'tarif' => $this->cleanTarif($request->tarif),
        ]);

        return redirect()->route('gedungs.index')
                        ->with('success','Gedung created successfully.');
    }

    public function show(Gedung $gedung)
    {
        return view('gedung.show', compact('gedung'));
    }

    public function edit(Gedung $gedung)
    {
        return view('gedung.edit',compact('gedung'));
    }

    public function update(Request $request, Gedung $gedung)
    {
        $request->validate([
            'nama_gedung' => 'required',
            'lokasi' => 'required',
            'kapasitas' => 'required',
            'tarif' => 'required',
        ]);

        $gedung->update([
            'nama_gedung' => $request->nama_gedung,
            'lokasi' => $request->lokasi,
            'kapasitas' => $request->kapasitas,
            'tarif' => $this->cleanTarif($request->tarif),
        ]);

        return redirect()->route('gedungs.index')
            ->with('success', 'Gedung updated successfully');
    }

    public function destroy(Gedung $gedung): RedirectResponse
    {
        $gedung->delete();
        return redirect()->route('gedungs.index')
                        ->with('success','gedung deleted successfully');
    }
}
