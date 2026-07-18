<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MataKuliah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MataKuliahController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_mk' => 'required|string|unique:mata_kuliah,kode_mk',
            'nama_mk' => 'required|string|max:255',
            'sks' => 'required|integer|min:1|max:10',
            'program_studi' => 'required|string|max:255',
            'deskripsi_cpmk' => 'required|string',
            'file_rps' => 'nullable|mimes:pdf|max:5120', // Max 5MB PDF
        ]);

        $data = $request->except('file_rps');

        if ($request->hasFile('file_rps')) {
            $data['file_rps'] = $request->file('file_rps')->store('rps_mata_kuliah', 'public');
        }

        MataKuliah::create($data);

        return redirect()->route('admin.dashboard')->with('success', 'Data Mata Kuliah berhasil ditambahkan.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MataKuliah $mataKuliah)
    {
        $request->validate([
            'kode_mk' => 'required|string|unique:mata_kuliah,kode_mk,' . $mataKuliah->id,
            'nama_mk' => 'required|string|max:255',
            'sks' => 'required|integer|min:1|max:10',
            'program_studi' => 'required|string|max:255',
            'deskripsi_cpmk' => 'required|string',
            'file_rps' => 'nullable|mimes:pdf|max:5120',
        ]);

        $data = $request->except('file_rps');

        if ($request->hasFile('file_rps')) {
            // Delete old file if exists
            if ($mataKuliah->file_rps && Storage::disk('public')->exists($mataKuliah->file_rps)) {
                Storage::disk('public')->delete($mataKuliah->file_rps);
            }
            $data['file_rps'] = $request->file('file_rps')->store('rps_mata_kuliah', 'public');
        }

        $mataKuliah->update($data);

        return redirect()->route('admin.dashboard')->with('success', 'Data Mata Kuliah berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MataKuliah $mataKuliah)
    {
        try {
            // Delete file if exists
            if ($mataKuliah->file_rps && Storage::disk('public')->exists($mataKuliah->file_rps)) {
                Storage::disk('public')->delete($mataKuliah->file_rps);
            }

            $mataKuliah->delete();

            return redirect()->route('admin.dashboard')->with('success', 'Data Mata Kuliah berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('admin.dashboard')->with('error', 'Gagal menghapus Mata Kuliah. Mungkin data ini sedang digunakan di tabel lain.');
        }
    }
}
