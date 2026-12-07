<?php

namespace App\Http\Controllers;

use App\Http\Requests\PenghuniRequest;
use App\Models\Penghuni;
use Illuminate\Http\Request;

class PenghuniController extends Controller
{
    public function index(Request $request)
    {
        $penghuni = Penghuni::search($request->q)
            ->when($request->lantai, fn ($q, $l) => $q->where('lantai', $l))
            ->withCount(['paket as paket_aktif_count' => fn ($q) => $q->where('status', 'belum')])
            ->orderBy('lantai')->orderBy('no_pintu')
            ->paginate(10)->withQueryString();

        return view('penghuni.index', compact('penghuni'));
    }

    public function create()
    {
        return view('penghuni.form', ['penghuni' => new Penghuni()]);
    }

    public function store(PenghuniRequest $request)
    {
        Penghuni::create($request->validated());

        return redirect()->route('penghuni.index')->with('success', 'Data penghuni berhasil ditambahkan.');
    }

    public function edit(Penghuni $penghuni)
    {
        return view('penghuni.form', compact('penghuni'));
    }

    public function update(PenghuniRequest $request, Penghuni $penghuni)
    {
        $penghuni->update($request->validated());

        return redirect()->route('penghuni.index')->with('success', 'Data penghuni berhasil diperbarui.');
    }

    public function destroy(Penghuni $penghuni)
    {
        if ($penghuni->paket()->exists()) {
            return back()->with('error', 'Penghuni tidak dapat dihapus karena masih memiliki riwayat paket.');
        }

        $penghuni->delete();

        return redirect()->route('penghuni.index')->with('success', 'Data penghuni berhasil dihapus.');
    }
}
