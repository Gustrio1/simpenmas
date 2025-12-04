<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\pengajuanModel;
use Illuminate\Support\Facades\Log;

class PengajuanController extends Controller
{
    protected $pengajuan;

    public function __construct(PengajuanModel $pengajuan)
    {
        $this->pengajuan = $pengajuan;
    }

    public function index(Request $request)
    {
        try {
            $search = $request->input('search');

            $data = $this->pengajuan->when($search, function ($query, $search) {
                return $query->where('nama_jenis', 'like', "%{$search}%");
            })->paginate('10');


            // if ($data->isEmpty()) {
            //     return back()->with('warning', 'Data tidak ditemukan');
            // }

            $info = [
                'first' => $data->firstItem(),
                'last' => $data->lastItem(),
                'total' => $data->total(),
            ];

            return view('pages.master-admin.master-data.pengajuan.view-pengajuan', compact('data', 'info'));
        } catch (\Exception $e) {

            Log::error('Terjadi kesalahan saat memuat data fakultas: ' . $e->getMessage());
        }
    }

    public function create()
    {
        return view('pages.master-admin.master-data.pengajuan.from-input-pengajuan');
    }

    public function store(Request $request)
    {
        $tambahDataPengajuan = $request->validate([
            'nama_jenis' => 'required|string|max:50',
            'kategori' => 'required|in:Penelitian,Pengabdian'
        ]);
        $tambahData = $this->pengajuan->create($tambahDataPengajuan);
        if ($tambahData) {
            return redirect()->route('view-pengajuan')->with('success', 'Data Berhasil Di tambah');
        } else {
            return redirect()->refresh()->with('error', 'Data Gagal di tambahkan');
        }
    }

    public function edit($id)
    {
        $dataPengajuan = $this->pengajuan->findOrFail($id);
        return view('pages.master-admin.master-data.pengajuan.from-edit-pengajuan', compact('dataPengajuan'));
    }

    public function ubah(Request $request, $id)
    {
        $dataPengajuan = $this->pengajuan->findOrFail($id);
        $ubahPengajuan = $request->validate([
            'nama_jenis' => 'require|string|max:50',
            'kategori' => 'required|in:Penelitian,Pengabdian'
        ]);

        $dataBaru = $dataPengajuan->update($ubahPengajuan);

        if ($dataBaru) {
            return redirect()->route('view-pengajuan')->with('success', 'Data Berhasil Di ubah');
        }
        return redirect()->back()->with('error', 'Gagal ubah data');
    }

    public function hapus($id)
    {
        $dataPengajuan = $this->pengajuan->findOrFail($id);
        if ($dataPengajuan->delete()) {
            return redirect()->route('view-pengajuan')->with('success', 'Data Berhasil Di Hapus');
        }
    }
}
