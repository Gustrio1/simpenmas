<?php

namespace App\Http\Controllers;

use App\Models\dosenModel;
use App\Models\prodiModel;
use Illuminate\Http\Request;
use App\Models\fakultasModel;
use Illuminate\Support\Facades\Log;

class DosenController extends Controller
{
    protected  $dosen;
    protected $prodi;

    public function __construct(dosenModel $dosen, prodiModel $prodi)
    {
        $this->dosen = $dosen;
        $this->prodi = $prodi;
    }

    public function index(Request $request)
    {
        try {
            $search = $request->input('search');

            $data = $this->dosen
                ->with(['prodi']) // relasi langsung
                ->when($search, function ($query, $search) {
                    return $query->where('nama_lengkap', 'like', "%{$search}%");
                })
                ->paginate(10);


            $info = [
                'first' => $data->firstItem(),
                'last' => $data->lastItem(),
                'total' => $data->total(),
            ];
            return view('pages.master-admin.master-data.dosen.dosen-view', compact('data', 'info'));
        } catch (\Exception $e) {
            return response()->json($e);
        }
    }
    public function biodata(Request $request)
    {
        try {

            $data = $this->dosen
                ->with(['prodi']) // relasi langsung
                ->get();
            // dd($data->toArray());

            return view('pages.users.lainnya.biodata-view', compact('data'));
        } catch (\Exception $e) {
            return response()->json($e);
        }
    }

    public function identitas($id)
    {
        $item = $this->dosen->with('prodi')->findOrFail($id);
        return view('pages.master-admin.master-data.dosen.identitas', compact('item'));
    }

    public function create()
    {
        $data = $this->prodi->all();
        return view('pages.master-admin.master-data.dosen.from-input-dosen', compact('data'));
    }

    public function store(Request $request)
    {
        $inputDataDosen = $request->validate([
            'nidn' => 'required|string|max:10',
            'nik' => 'required|string|max:16',
            'prodi_id' => 'required|exists:tb_prodi,id',
            'nama_lengkap' => 'required|string|max:50',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'email' => 'required|string|max:50',
            'no_hp' => 'required|string|max:15',
            'jabatan_akademik' => 'required|string|max:20',
            'jenjang_pendidikan' => 'required|string|max:20',
            'alamat' => 'required|string|max:100',
            'foto_dosen' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('foto_dosen')) {
            $file = $request->file('foto_dosen');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/foto_dosen', $filename);
            $inputDataDosen['foto_dosen'] = $filename;
        }

        $tambahData = $this->dosen->create($inputDataDosen);
        if ($tambahData) {
            return redirect()->route('dosen-view')->with('success', ['Berhasil', 'Data Dosen Berhasil di tambahkan']);
        } else {
            return redirect()->refresh()->with(['Gagal', 'Data Dosen Gagal ditambahkan']);
        }
    }

    public function edit($id)
    {
        $dosen = $this->dosen->findOrFail($id);
        $data = $this->prodi->all();
        return view('pages.master-admin.master-data.dosen.from-edit-dosen', compact('dosen', 'data'));
    }

    public function ubah(Request $request, $id)
    {
        $dataDosen = $this->dosen->findOrFail($id);
        $ubahData = $request->validate([
            'nidn' => 'required|integer|max:20',
            'nik' => 'required|integer|max:20',
            'fakultas_id' => 'required|exists:fakultas_id,id',
            'nama_lengkap' => 'required|string|max:50',
            'jenis_kelamin' => 'required|in:laki-laki,perempuan',
            'email' => 'required|string|max:50',
            'no_hp' => 'required|string|max:15',
            'jabatan_akademik' => 'required|string|max:20',
            'alamat' => 'required|text',
            'foto_dosen' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);
        $dataDosen->update($ubahData);
        return redirect()->route('dosen-view')->with(['Berhasil', 'Data Berhasil diUbah']);
    }

    public function hapus($id)
    {
        $hapusDataDosen = $this->dosen->findOrFail($id);
        $hapusData =   $hapusDataDosen->delete();
        if ($hapusData) {
            return redirect()->route('dosen-view')->with(['Berhasil', 'Data Dosen Berhasil diHapus']);
        }
    }
}
