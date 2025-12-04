<?php

namespace App\Http\Controllers;

use App\Models\MitraModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;


class MitraController extends Controller
{
    protected $mitra;
    public function __construct(MitraModel $mitra)
    {
        $this->mitra = $mitra;
    }

    public function index(Request $request)
    {
        try {
            $search = $request->input('search');
            $data = $this->mitra->query()->when($request->search, function ($query) use ($request) {
                $query->where('nama_mitra', 'like', "%{$request->search}%");
            })->paginate(10);
            $info = [
                'first' => $data->firstItem(),
                'last' => $data->lastItem(),
                'total' => $data->total(),
            ];
            return view('pages.master-admin.master-data.mitra.view-mitra', compact('data', 'info'));
        } catch (\Exception $e) {
            Log::error('Terjadi kesalahan saat memuat data mitra: ' . $e->getMessage());
        }
    }

    public function create()
    {
        return view('pages.master-admin.master-data.mitra.from-input-mitra');
    }

    public function store(Request $request)
    {
        $validasi = $request->validate([
            'mitra' => 'required|max:100',
            'nama_mitra' => 'required|max:100',
            'kepakaran' => 'required|max:100',
        ]);

        $data  = $this->mitra->create($validasi);
        if (!$data) {
            return redirect()->back()->with('error', 'Gagal menambahkan data Mitra');
        }

        return redirect()->route('view-mitra')->with('success', 'Data Mitra Berhasil Ditambahkan');
    }
    public function edit($id)
    {
        $data = $this->mitra->findOrFail($id);
        return view('pages.master-admin.master-data.mitra.from-edit-mitra', compact('data'));
    }

    public function ubah(Request $request, $id)
    {
        $data = $this->mitra->findOrFail($id);

        $validasi = $request->validate([
            'mitra' => 'required|max:100',
            'nama_mitra' => 'required|max:100',
            'kepakaran' => 'required|max:100',
        ]);
        $ubah = $data->update($validasi);

        if (!$ubah) {
            return redirect()->back()->with('error', 'Gagal mengubah data Mitra');
        }
        return redirect()->route('view-mitra')->with('success', 'Data Mitra Berhasil Diubah');
    }

    public function hapus($id)
    {
        $data = $this->mitra->findOrFail($id);
        $hapus = $data->delete();

        if (!$hapus) {
            return redirect()->back()->with('error', 'Gagal menghapus data Mitra');
        }
        return redirect()->route('view-mitra')->with('success', 'Data Mitra Berhasil Dihapus');
    }
}
