<?php

namespace App\Http\Controllers;

use App\Models\Menteri;
use Illuminate\Http\Request;

class MenteriController extends Controller
{
    // READ
    public function index()
    {
        $menteris = Menteri::orderBy('nama')->get();
        return view('menteri.index', compact('menteris'));
    }

    // CREATE FORM
    public function create()
    {
        return view('menteri.create');
    }

    // CREATE DATA
    public function store(Request $request)
    {
        Menteri::create($this->validated($request));

        return redirect()->route('menteri.index')
            ->with('success', 'Data menteri berhasil ditambahkan.');
    }

    // UPDATE FORM
    public function edit(Menteri $menteri)
    {
        return view('menteri.edit', compact('menteri'));
    }

    // UPDATE DATA
    public function update(Request $request, Menteri $menteri)
    {
        $menteri->update($this->validated($request));

        return redirect()->route('menteri.index')
            ->with('success', 'Data menteri berhasil diperbarui.');
    }

    // DELETE
    public function destroy(Menteri $menteri)
    {
        $menteri->delete();

        return redirect()->route('menteri.index')
            ->with('success', 'Data menteri berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date|before:today',
            'jabatan' => 'required|string|max:255',
        ]);
    }
}