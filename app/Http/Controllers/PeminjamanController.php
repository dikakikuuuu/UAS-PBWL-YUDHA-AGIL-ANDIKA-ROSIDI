<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $peminjaman = Peminjaman::with(['buku', 'anggota'])
                        ->where('status', 'Dipinjam')
                        ->orderBy('tanggal_pinjam', 'desc')
                        ->get();
        return view('peminjaman.index', compact('peminjaman'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $buku = Buku::where('stok', '>', 0)->get(); // Only show books with stock
        $anggota = Anggota::all();
        return view('peminjaman.create', compact('buku', 'anggota'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'buku_id' => 'required|exists:buku,id',
            'anggota_id' => 'required|exists:anggota,id',
            'tanggal_pinjam' => 'required|date',
        ]);

        $buku = Buku::findOrFail($request->buku_id);

        if ($buku->stok <= 0) {
            return redirect()->back()->withErrors(['buku_id' => 'Stok buku ini tidak mencukupi.'])->withInput();
        }

        Peminjaman::create($request->all());

        $buku->decrement('stok'); // Decrease stock

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman buku berhasil dicatat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Not used
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Not used
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->status == 'Dipinjam') {
            $peminjaman->update([
                'tanggal_kembali' => Carbon::now()->toDateString(),
                'status' => 'Kembali',
            ]);

            $buku = Buku::findOrFail($peminjaman->buku_id);
            $buku->increment('stok'); // Increase stock
        }

        return redirect()->route('peminjaman.index')->with('success', 'Buku berhasil dikembalikan.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Not typically allowed for transactions, but can be implemented if needed
    }
}
