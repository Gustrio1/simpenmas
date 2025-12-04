<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\biayakelModel;
use Illuminate\Support\Facades\Log;

class BiayakelController extends Controller
{
    protected $biayaKel;
    public function __construct(biayakelModel $biayakel)
    {
        $this->biayaKel = $biayakel;
    }

    public function index(Request $request)
    {
        try {
            $search = $request->input('search');
            $data = $this->biayaKel->when($search, function ($query, $search) {
                return $query->where('nama_biaya', 'like', "%{$search}");
            })->paginate(1);

            $info = [
                'first' => $data->firstItem(),
                'last' => $data->lastItem(),
                'total' => $data->total(),
            ];
            return view('pages.master-admin.master-data.biaya-kelompok.view-biayakel', compact('data', 'info'));
        } catch (\Exception $e) {
            Log::error('Terjadi kesalahan saat memuat data fakultas: ' . $e->getMessage());
        }
    }
    public function create()
    {
        return view('pages.master-admin.master-data.biaya-kelompok.from-input-biayakel');
    }
    public function store(Request $request)
    {
        $tambahData = $request->validate([
            'nama_biaya' => 'required|string|max:50',
            'status' => 'required|in:publish,unpublish',
        ]);
        $dataBaru = $this->biayaKel->create($tambahData);

        if ($dataBaru) {
            return redirect()->route('view-biayakel')->with('success', 'Data Berhasil diTambahakan');
        }
        return redirect()->refresh()->with('error', 'Data Gagal diTambahakan');
    }
    public function edit($id)
    {
        $data = $this->biayaKel->findOrFail($id);
        return view('pages.master-admin.master-data.biaya-kelompok.from-edit-biayakel', compact('data'));
    }
    public function ubah(Request $request, $id)
    {
        $data = $this->biayaKel->findOrFail($id);
        $ubahData = $request->validate([
            'nama_biaya' => 'required|string|max:50',
            'status' => 'required|in:publish,unpublish',
        ]);
        $dataBaru = $data->update($ubahData);

        if ($dataBaru) {
            return redirect()->route('view-biayakel')->with('success', 'Data Berhasil diUbah');
        }
        return redirect()->refresh()->with('error', 'Data Gagal diUbah');
    }
    public function hapus($id)
    {
        $data = $this->biayaKel->findOrFail($id);
        $data->delete();
        return redirect()->back()->with('success', 'Data Berhasil diHapus');
    }
}
