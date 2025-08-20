<?php

namespace App\Http\Controllers;

use App\Models\Ruangan;
use App\Models\Gedung;
use Illuminate\Http\Request;

class RuanganController extends Controller
{
    public function index()
    {
        $allRuangan = Ruangan::all();
        return view('ruangan.index', compact('allRuangan'));
    }
    public function create()
    {
        $data_gedung = Gedung::all();
        return view(view: 'ruangan.create', data: compact('data_gedung'));
    }

    public function storeRuangan(Request $request)
    {
        $insert = Ruangan::create([
            'kode_ruangan'     => $request->kode_ruangan,
            'nama_ruangan'     => $request->nama_ruangan,
            'id_gedung'        => $request->id_gedung
        ]);
        
        return redirect()->route('ruangan.index')->with(['success' => 'Data Berhasil Disimpan!']);
    }

    public function edit($id_ruangan)
    {
        $ruangan = Ruangan::findOrFail($id_ruangan);
        $data_gedung = Gedung::all();
        return view('ruangan.edit', compact('ruangan','data_gedung'));
    }

    public function editStore(Request $request, $id)
    {
        $ruangan = Ruangan::findOrFail($id);
        $ruangan->update($request->all());
        return redirect('ruangan')->with('success', 'Product updated successfully');
    }

    // public function getDetailRuangan($id_ruangan)
    // {
    //     $ruangan = Ruangan::find($id_ruangan);
    //     return view('ruangan.', compact('ruangan'));
    // }
    
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_gedung' => 'required|max:1'
        ]);

        Ruangan::create($validatedData);

        Ruangan::create($request);
        return redirect()->route('ruangan.index');

    }
    public function update(Request $request, Ruangan $id_ruangan)
    {
        $validatedData = $request->validate([
            'kode_ruangan' => 'required',
            'nama_ruangan' =>'required',
            'nama_gedung' => 'required|max:1'
        ]);

        $id_ruangan = Ruangan::findOrFail($id_ruangan);
        if(!$id_ruangan){
            return dd($id_ruangan);
        }
        if(!$validatedData){
            return dd($validatedData);
        }
        $id_ruangan->save($request);

        return redirect()->route('ruangan.index')->with(['success' => 'Data Berhasil Disimpan!']);

    }
    // public function destroy($id_ruangan)
    // {
    //     $ruangan=Ruangan::find($id_ruangan);
    //     $ruangan->delete();
    //     return redirect()->route('ruangan.index');
    // }

    public function destroy($id)
    {
        $ruangan = Ruangan::findOrFail($id);
        $ruangan->delete();
        return redirect()->route('ruangan.index')->with('success', 'Product deleted successfully.');
    }
}