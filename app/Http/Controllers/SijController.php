<?php

namespace App\Http\Controllers;

use App\Models\Sij;
use Illuminate\Http\Request;

class SijController extends Controller
{
    public function index()
    {
        if (auth()->user()->role === 'prajurit') {
            return redirect()->route('prajurit.index');
        }

        abort_unless(auth()->user()->role === 'admin', 403);

        $sij = Sij::orderByDesc('created_at')->get();

        return view('home.sij.index', compact('sij'));
    }

    public function create()
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        return view('home.sij.create');
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $request->validate([
            'nama' => 'required',
            'nrp' => 'required',
            'jabatan' => 'required|string|max:191',
            'tujuan' => 'required',
            'tanggal_berangkat' => 'required',
            'tanggal_kembali' => 'required',
            'keperluan' => 'required',
        ]);

        Sij::create([
            'nama' => $request->nama,
            'nrp' => $request->nrp,
            'jabatan' => $request->jabatan,
            'tujuan' => $request->tujuan,
            'tanggal_berangkat' => $request->tanggal_berangkat,
            'tanggal_kembali' => $request->tanggal_kembali,
            'keperluan' => $request->keperluan,
            'nomor_sij' => $this->generateNomorSIJ(),
            'status' => 'disetujui',
            'user_id' => null,
        ]);

        return redirect()->route('sij.index')->with('success', 'Data SIJ berhasil ditambahkan');
    }

    public function edit($id)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $sij = Sij::findOrFail($id);

        return view('home.sij.edit', compact('sij'));
    }

    public function update(Request $request, $id)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $rules = [
            'nama' => 'required',
            'nrp' => 'required',
            'jabatan' => 'required|string|max:191',
            'tujuan' => 'required',
            'tanggal_berangkat' => 'required',
            'tanggal_kembali' => 'required',
            'keperluan' => 'required',
            'status' => 'required|in:menunggu,disetujui,ditolak',
        ];

        $validated = $request->validate($rules);

        $sij = Sij::findOrFail($id);
        $sij->update($validated);

        return redirect()->route('sij.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $sij = Sij::findOrFail($id);
        $sij->delete();

        return redirect()->route('sij.index')->with('success', 'Data berhasil dihapus');
    }

    public function updateStatus(Request $request, $id)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $request->validate([
            'status' => 'required|in:menunggu,disetujui,ditolak',
        ]);

        $sij = Sij::findOrFail($id);
        $sij->update(['status' => $request->status]);

        return back()->with('success', 'Status pengajuan diperbarui.');
    }

    public function cetak($id)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $sij = Sij::findOrFail($id);

        abort_unless($sij->isDisetujui(), 403, 'Surat hanya dapat dicetak setelah disetujui.');

        $emblemDataUri = $this->pdfEmblemDataUri();

        $pdf = app()->make('dompdf.wrapper');
        $pdf->loadView('home.sij.cetak', compact('sij', 'emblemDataUri'));

        return $pdf->stream('surat_sij.pdf');
    }

    /**
     * Logo lambang TNI AU untuk PDF (data URI agar Dompdf selalu bisa render).
     */
    private function pdfEmblemDataUri(): ?string
    {
        $path = public_path('img/tni-au-emblem.png');
        if (! is_readable($path)) {
            return null;
        }

        return 'data:image/png;base64,'.base64_encode((string) file_get_contents($path));
    }

    public function formPrajurit()
    {
        abort_unless(auth()->user()->role === 'prajurit', 403);

        return view('home.prajurit.ajukan');
    }

    public function storePrajurit(Request $request)
    {
        abort_unless(auth()->user()->role === 'prajurit', 403);

        $request->validate([
            'nama' => 'required',
            'nrp' => 'required',
            'jabatan' => 'required|string|max:191',
            'tujuan' => 'required',
            'tanggal_berangkat' => 'required',
            'tanggal_kembali' => 'required',
            'keperluan' => 'required',
        ]);

        Sij::create([
            'nama' => $request->nama,
            'nrp' => $request->nrp,
            'jabatan' => $request->jabatan,
            'tujuan' => $request->tujuan,
            'tanggal_berangkat' => $request->tanggal_berangkat,
            'tanggal_kembali' => $request->tanggal_kembali,
            'keperluan' => $request->keperluan,
            'nomor_sij' => $this->generateNomorSIJ(),
            'status' => 'menunggu',
            'user_id' => auth()->id(),
        ]);

        return back()->with('success', 'Pengajuan berhasil dikirim. Menunggu persetujuan admin.');
    }

    private function generateNomorSIJ()
    {
        $last = Sij::latest()->first();

        if ($last && $last->nomor_sij) {
            preg_match('/SIJ \/ (\d+)/', $last->nomor_sij, $matches);
            $nextNumber = isset($matches[1]) ? ((int) $matches[1] + 1) : 1;
        } else {
            $nextNumber = 1;
        }

        $bulan = [
            1 => 'I', 'II', 'III', 'IV', 'V', 'VI',
            'VII', 'VIII', 'IX', 'X', 'XI', 'XII',
        ];

        return 'SIJ / '.str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT)
            .' / '.$bulan[(int) date('n')]
            .' / '.date('Y');
    }
}
