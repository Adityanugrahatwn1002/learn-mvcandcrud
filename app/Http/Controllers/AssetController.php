<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    public function index()
{
    $assets = Asset::latest()->get();

    $totalPerangkat = Asset::sum('stok');
    $terpasang = Asset::where('status', 'Ready')->sum('stok');
    $dipinjam = Asset::where('status', 'Dipinjam Teknisi')->sum('stok');
    $perluKalibrasi = Asset::whereIn('status', ['Perlu Kalibrasi', 'Rusak'])->sum('stok');

    return view('layouts.dashboard', compact(
        'assets',
        'totalPerangkat',
        'terpasang',
        'dipinjam',
        'perluKalibrasi'
    ));
}

    public function create()
    {
        return view('assets.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'serial_number'   => 'required|string|max:255|unique:assets',
            'nama_perangkat'  => 'required|string|max:255',
            'kategori'        => 'required|string|max:255',
            'lokasi'          => 'required|string|max:255',
            'stok'            => 'required|integer|min:0',
            'status'          => 'required|string|max:255',
        ]);

        Asset::create($request->all());

        return redirect()->route('dashboard')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit(Asset $asset)
    {
        return view('assets.edit', compact('asset'));
    }

    public function update(Request $request, Asset $asset)
    {
        $request->validate([
            'serial_number'   => 'required|string|max:255|unique:assets,serial_number,' . $asset->id,
            'nama_perangkat'  => 'required|string|max:255',
            'kategori'        => 'required|string|max:255',
            'lokasi'          => 'required|string|max:255',
            'stok'            => 'required|integer|min:0',
            'status'          => 'required|string|max:255',
        ]);

        $asset->update($request->all());

        return redirect()->route('dashboard')->with('success', 'Data berhasil diupdate');
    }

    public function destroy(Asset $asset)
    {
        $asset->delete();

        return redirect()->route('dashboard')->with('success', 'Data berhasil dihapus');
    }
}
