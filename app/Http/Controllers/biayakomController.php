<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\biayakelModel;
use App\Models\biayakomModel;
use Illuminate\Support\Facades\Log;

use function Laravel\Prompts\error;

class biayakomController extends Controller
{
    protected $kelompok;
    protected $komponen;

    public function __construct(biayakelModel $kelompok, biayakomModel $komponen)
    {
        $this->kelompok = $kelompok;
        $this->komponen = $komponen;
    }

    public function index(Request $request)
    {
        try {
            $search = $request->input('search');
            $data = $this->komponen
                ->with('kelompok')
                ->when($search, function ($query, $search) {
                    return $query->whereHas('kelompok', function ($q) use ($search) {
                        $q->where('nama_komponen', 'like', "%{$search}%");
                    });
                })
                ->paginate(5);
            $info = [
                'first' => $data->firstItem(),
                'last' => $data->lastItem(),
                'total' => $data->total(),
            ];

            return view('pages.master-admin.master-data.biaya-komponen.view-komponen', compact('data', 'info'));
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi Kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function create()
    {
        $data = $this->kelompok->all();
        return view('pages.master-admin.master-data.biaya-komponen.from-input-komponen', compact('data'));
    }

    public function store(Request $request)
    {
        $dataBaru = $request->validate([
            'kelompok_id'   => 'required|exists:tb_biaya_kel,id',
            'nama_komponen' => 'required|string|max:50',
            'status'        => 'required|in:publish,unpublish'
        ]);

        $tambahData = $this->komponen->create($dataBaru);

        if ($tambahData) {
            return redirect()->route('view-biayakom')->with('success', 'Data Biaya Komponen Berhasil diTambah');
        }
        return redirect()->refresh()->with('error', 'Data Biaya Komponen Gagal diTambahkan');
    }
    public function edit($id)
    {
        $data = $this->komponen->with('kelompok')->findOrFail($id);
        $dataKelompok = $this->kelompok->all();
        return view('pages.master-admin.master-data.biaya-komponen.from-edit-komponen', compact('data', 'dataKelompok'));
    }
    public function ubah(Request $request, $id)
    {
        // Ambil data berdasarkan ID
        $data = $this->komponen->findOrFail($id);

        // Validasi input
        $validated = $request->validate([
            'kelompok_id'   => 'required|exists:tb_biaya_kel,id',
            'nama_komponen' => 'required|string|max:50',
            'status'        => 'required|in:publish,unpublish',
        ]);

        // Update data
        $dataBaru = $data->update($validated);

        // Cek hasil dan redirect
        if ($dataBaru) {
            return redirect()
                ->route('view-biayakom')
                ->with('success', 'Data Biaya Komponen Berhasil diubah');
        }

        return back()->with('error', 'Data Biaya Komponen Gagal diubah');
    }

    public function hapus($id)
    {
        $data = $this->komponen->findOrFail($id);
        $hapusData =  $data->delete();
        if ($hapusData) {
            return redirect()->back()->with('seccess', 'Data Biaya Komponen Berhasil diHapus');
        }
    }
}
