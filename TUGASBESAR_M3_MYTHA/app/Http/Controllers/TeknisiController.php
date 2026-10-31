<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teknisi;

class TeknisiController extends Controller
{
    public function index()
    {
        $teknisis = Teknisi::all();

        return view('teknisi.index', compact('teknisis'));
    }

    public function create()
    {
        return view('teknisi.create');
    }

    public function store(Request $request)
    {
        Teknisi::create([
            'nama_teknisi' => $request->nama_teknisi,
            'keahlian' => $request->keahlian,
            'kontak_internal' => $request->kontak_internal,
        ]);

        return redirect()
            ->route('teknisi.create')
            ->with('success', 'Data teknisi berhasil disimpan.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $teknisi = Teknisi::findOrFail($id);

        return view('teknisi.edit', compact('teknisi'));
    }

    public function update(Request $request, string $id)
    {
        $teknisi = Teknisi::findOrFail($id);

        $teknisi->update([
            'nama_teknisi' => $request->nama_teknisi,
            'keahlian' => $request->keahlian,
            'kontak_internal' => $request->kontak_internal,
        ]);

        return redirect()->route('teknisi.index');
    }

    public function destroy(string $id)
    {
        $teknisi = Teknisi::findOrFail($id);

        $teknisi->delete();

        return redirect()->route('teknisi.index');
    }
}