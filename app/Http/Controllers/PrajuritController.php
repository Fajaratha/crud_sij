<?php

namespace App\Http\Controllers;

use App\Models\Prajurit;
use App\Models\Sij;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PrajuritController extends Controller
{
    public function index()
    {
        if (auth()->user()->role === 'prajurit') {
            $pengajuan = Sij::where('user_id', auth()->id())
                ->orderByDesc('created_at')
                ->get();

            return view('home.prajurit.history', compact('pengajuan'));
        }

        $prajurit = DB::table('prajurit')->get();

        return view('home.prajurit.index', compact('prajurit'));
    }

    public function create()
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        return view('home.prajurit.create');
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $request->validate([
            'nama' => 'required',
            'nrp' => 'required',
            'pangkat' => 'required',
            'jabatan' => 'required',
            'satuan' => 'required',
        ]);

        Prajurit::create([
            'nama' => $request->nama,
            'nrp' => $request->nrp,
            'pangkat' => $request->pangkat,
            'jabatan' => $request->jabatan,
            'satuan' => $request->satuan
        ]);

        return redirect('/prajurit')->with('success', 'Data berhasil ditambahkan');
    }

    public function show($id)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $prajurit = Prajurit::findOrFail($id);

        return view('home.prajurit.show', compact('prajurit'));
    }

    public function edit($id)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $prajurit = Prajurit::findOrFail($id);

        return view('home.prajurit.edit', compact('prajurit'));
    }

    public function update(Request $request, $id)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $request->validate([
            'nama' => 'required',
            'nrp' => 'required',
            'pangkat' => 'required',
            'jabatan' => 'required',
            'satuan' => 'required',
        ]);

        $prajurit = Prajurit::findOrFail($id);

        $prajurit->update([
            'nama' => $request->nama,
            'nrp' => $request->nrp,
            'pangkat' => $request->pangkat,
            'jabatan' => $request->jabatan,
            'satuan' => $request->satuan
        ]);

        return redirect('/prajurit')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $prajurit = Prajurit::findOrFail($id);
        $prajurit->delete();

        return redirect('/prajurit')->with('success', 'Data berhasil dihapus');
    }
}
