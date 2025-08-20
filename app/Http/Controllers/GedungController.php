<?php

namespace App\Http\Controllers;

use App\Models\Gedung;
use Illuminate\Http\Request;

class GedungController extends Controller
{
    public function index()
    {
        $gedung = Gedung::all();
        return view('gedung.index', compact('gedung'));
    }

    public function create()
    {
        return view('gedung.create');
    }

    public function storeGedung(Request $request)
    {
        $insert = Gedung::create([
            'nama_gedung' => $request->nama_gedung,
            'kode_gedung' => $request->kode_gedung,
        ]);

        return redirect()->route('gedung.index')->with(['success' => 'Data Berhasil Disimpan!']);
    }

    public function store(Request $request)
    {
        Gedung::create($request->all());
        return redirect('gedung')->with('success', 'Product created successfully.');
    }

    public function edit($id)
    {
        $gedung = Gedung::findOrFail($id);
        return view('gedung.edit', compact('gedung'));
    }

    public function update(Request $request, $id)
    {
        $gedung = Gedung::findOrFail($id);

        $gedung->kode_gedung = $request->kode_gedung;
        $gedung->nama_gedung = $request->nama_gedung;

        $gedung->update();
        
        return redirect('gedung')->with('success', 'Product updated successfully.');
    }

    public function destroy($id)
    {
        $gedung = Gedung::findOrFail($id);
        $gedung->delete();
        return redirect('gedung')->with('success', 'Product deleted successfully.');
    }

    public function getAllGedung()
    {
        $data = Gedung::all();
    }
}
