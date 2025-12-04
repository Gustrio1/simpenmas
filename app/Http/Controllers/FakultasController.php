<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FakultasModel;
use App\Models\ProdiModel;
use Illuminate\Support\Facades\Log;


class FakultasController extends Controller
{
    protected $fakultas;
    protected $prodi;

    public function __construct(FakultasModel $fakultas, ProdiModel $prodi)
    {
        $this->fakultas = $fakultas;
        $this->prodi = $prodi;
    }

    public function index(Request $request)
    {
        try {
            $search = $request->input('search');

            $data =  $this->fakultas->query()
                ->when(
                    $request->search,
                    function ($query) use ($request) {
                        $query->where('nama_fakultas', 'like', "%{$request->search}%");
                    }
                )
                ->paginate(10);

            // if ($data->isEmpty()) {
            //     return back()->with('warning', 'Data tidak ditemukan.');
            // }

            $info = [
                'first' => $data->firstItem(),
                'last' => $data->lastItem(),
                'total' => $data->total(),
            ];
            return view('pages.master-admin.master-data.fakultas.fakultas-view', compact('data', 'info'));
        } catch (\Exception $e) {
            Log::error('Terjadi kesalahan saat memuat data fakultas: ' . $e->getMessage());
        }
    }

    public function create()
    {

        return view('pages.master-admin.master-data.fakultas.from-input');
    }

    public function store(Request $request)
    {
        $validasi = $request->validate([
            'nama_fakultas' => 'required|max:50'
        ]);
        $data = $this->fakultas->create($validasi);
        if ($data) {
            return redirect()->route('view-fakultas')->with('success', 'Data Berhasil ditambahkan');
        } else {
            return redirect()->refresh()->with('Gagal', 'Data Gagal ditambahkan');
        }
    }

    public function edit($id)
    {
        $data = $this->fakultas->findOrFail($id);

        return view('pages.master-admin.master-data.fakultas.from-edit', compact('data'));
    }

    public function ubah(Request $request, $id)
    {
        $data = $this->fakultas->findOrFail($id);

        $validasi = $request->validate([
            'nama_fakultas' => 'required|max:50'
        ]);

        $data->update($validasi);

        return redirect()->back()->with('success', 'Data Berhasil diUpdate');
    }

    public function hapus($id)
    {
        $data = $this->fakultas->findOrFail($id);
        $data->delete();

        return redirect()->route('view-fakultas')->with('success', 'Data Berhasil Dihapus');
    }
}
