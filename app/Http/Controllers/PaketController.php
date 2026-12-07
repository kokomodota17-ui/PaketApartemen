<?php

namespace App\Http\Controllers;

use App\Http\Requests\AmbilPaketRequest;
use App\Http\Requests\PaketRequest;
use App\Models\Paket;
use App\Models\Penghuni;
use Illuminate\Http\Request;

class PaketController extends Controller
{
    public function index(Request $request)
    {
        $paket = Paket::with('penghuni')
            ->when($request->q, function ($q, $kw) {
                $q->where(function ($w) use ($kw) {
                    $w->where('no_resi', 'like', "%{$kw}%")
                      ->orWhereHas('penghuni', fn ($p) => $p->where('nama', 'like', "%{$kw}%"));
                });
            })
            ->when(in_array($request->status, ['belum', 'sudah']), fn ($q) => $q->where('status', $request->status))
            ->when($request->ekspedisi, fn ($q, $e) => $q->where('ekspedisi', $e))
            ->when($request->dari, fn ($q, $d) => $q->whereDate('tgl_datang', '>=', $d))
            ->when($request->sampai, fn ($q, $d) => $q->whereDate('tgl_datang', '<=', $d))
            ->latest('tgl_datang')
            ->paginate(10)->withQueryString();

        return view('paket.index', [
            'paket'     => $paket,
            'ekspedisi' => Paket::EKSPEDISI,
        ]);
    }

    public function create()
    {
        return view('paket.create', [
            'penghuni'  => Penghuni::orderBy('lantai')->orderBy('no_pintu')->get(),
            'ekspedisi' => Paket::EKSPEDISI,
        ]);
    }

    public function store(PaketRequest $request)
    {
        Paket::create($request->validated() + [
            'tgl_datang' => now(),
            'status'     => 'belum',
        ]);

        return redirect()->route('paket.index')->with('success', 'Paket masuk berhasil dicatat.');
    }

    public function show(Paket $paket)
    {
        $paket->load('penghuni');

        return view('paket.show', compact('paket'));
    }

    /** Tandai paket sudah diambil */
    public function ambil(AmbilPaketRequest $request, Paket $paket)
    {
        if ($paket->status === 'sudah') {
            return back()->with('error', 'Paket ini sudah pernah diambil.');
        }

        $paket->update([
            'status'         => 'sudah',
            'tgl_ambil'      => now(),
            'nama_pengambil' => $request->nama_pengambil,
        ]);

        return back()->with('success', "Paket {$paket->no_resi} berhasil ditandai diambil.");
    }

    public function destroy(Paket $paket)
    {
        $paket->delete();

        return redirect()->route('paket.index')->with('success', 'Data paket berhasil dihapus.');
    }
}
