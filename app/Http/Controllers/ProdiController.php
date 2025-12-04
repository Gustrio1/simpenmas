<?php

namespace App\Http\Controllers;

use App\Models\dosenModel;
use App\Models\prodiModel;
use Illuminate\Http\Request;
use App\Models\fakultasModel;
use Illuminate\Support\Facades\Log;

class ProdiController extends Controller
{
    protected $prodi;
    protected $fakultas;

    public function __construct(prodiModel $prodi, fakultasModel $fakultas)
    {
        $this->prodi = $prodi;
        $this->fakultas = $fakultas;
    }

    public function index(Request $request)
    {
        try {
            $search = $request->input('search');

            $data = $this->prodi->with('fakultas')
                ->when($search, function ($query, $search) {
                    return $query->where('nama_prodi', 'like', "%{$search}%");
                })
                ->paginate(10);

            $info = [
                'first' => $data->firstItem(),
                'last' => $data->lastItem(),
                'total' => $data->total(),
            ];
            return view('pages.master-admin.master-data.prodi.prodi-view', compact('data', 'info'));
        } catch (\Exception $e) {
            Log::error('Terjadi kesalahan saat memuat data fakultas: ' . $e->getMessage());
        }
    }

    public function create()
    {
        $data = $this->fakultas->all();
        return view('pages.master-admin.master-data.prodi.from-input-prodi', compact('data'));
    }

    public function store(Request $request)
    {
        $dataProdi = $request->validate([
            'fakultas_id' => 'required|exists:tb_fakultas,id',
            'nama_prodi' => 'required|max:50'
        ]);
        $tambahData = $this->prodi->create($dataProdi);
        if ($tambahData) {
            return redirect()->route('view-prodi')->with('success', 'Data Berhasil di tambahkan');
        } else {
            return redirect()->refresh()->with('error', 'Data Gagal di tambahkan');
        }
    }

    public function edit($id)
    {
        $dataProdi = $this->prodi->findOrFail($id);
        $dataFakultas = $this->fakultas->all();
        return view('pages.master-admin.master-data.prodi.from-edit-prodi', compact('dataProdi', 'dataFakultas'));
    }

    public function ubah(Request $request, $id)
    {
        $dataProdi = $this->prodi->findOrFail($id);

        $ubahDataProdi = $request->validate([
            'fakultas_id' => 'required|exists:tb_fakultas,id',
            'nama_prodi' => 'required|max:50'
        ]);

        $updateDataBaru = $dataProdi->update($ubahDataProdi);

        if ($updateDataBaru) {
            return redirect()->route('view-prodi')->with('success', 'Data Berhasil di ubah');
        } else {
            return redirect()->refresh()->with('error', 'Data Gagal di ubah');
        }
    }

    public function hapus($id)
    {
        $hapusDataProdi = $this->prodi->findOrFail($id);
        $dataHapus = $hapusDataProdi->delete();

        if ($dataHapus) {
            return redirect()->route('view-prodi')->with('success', 'Data Berhasil di hapus');
        } else {
            return redirect()->refresh()->with('error', 'Data Gagal di hapus');
        }
    }
}
