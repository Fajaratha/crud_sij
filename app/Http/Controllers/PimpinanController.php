<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pimpinan;

class PimpinanController extends Controller
{
    public function index()
    {
        $pimpinan = \App\Models\Pimpinan::first();
        return view('home.pimpinan.index', compact('pimpinan'));
    }

    public function create()
    {
        return view('home.pimpinan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'pangkat' => 'required',
            'jabatan' => 'required',
        ]);

        Pimpinan::create($request->all());

        return redirect('/pimpinan')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $pimpinan = Pimpinan::findOrFail($id);
        return view('home.pimpinan.edit', compact('pimpinan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'pangkat' => 'required',
            'jabatan' => 'required',
        ]);

        $pimpinan = Pimpinan::findOrFail($id);
        $pimpinan->update($request->all());

        return redirect('/pimpinan')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $pimpinan = Pimpinan::findOrFail($id);
        $pimpinan->delete();

        return redirect('/pimpinan')->with('success', 'Data berhasil dihapus');
    }
}