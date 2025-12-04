<?php

namespace App\Http\Controllers;

use App\Models\PeriodeModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PeriodeController extends Controller
{
    protected $periode;
    public function __construct(PeriodeModel $periode)
    {
        $this->periode = $periode;
    }

    public function index(Request $request)
    {
        try {
            $search = $request->input('search');
            $data = $this->periode->query()->when($request->search, function ($query) use ($request) {
                $query->where('periode', 'like', "%{$request->search}%");
            })->paginate(10);

            $info = [
                'first' => $data->firstItem(),
                'last' => $data->lastItem(),
                'total' => $data->total(),
            ];

            return view('pages.master-admin.periode.periode-view', compact('data', 'info'));
        } catch (\Exception $e) {
            Log::error('Terjadi kesalahan saat memuat data periode: ' . $e->getMessage());
        }
    }

    public function create()
    {
        return view('pages.master-admin.periode.from-input-periode');
    }

    public function store(Request $request)
    {
        $validasi = $request->validate([
            'periode' => 'required|max:20',
            'tahun_akademik' => 'required|max:10',
            'tahun_pelaksanaan' => 'required|digits:4|integer',
            'batch' => 'required|integer',
            'keterangan' => 'nullable',
            'tgl_pengajuan_start' => 'required|date',
            'tgl_pengajuan_end' => 'required|date|after_or_equal:tgl_pengajuan_start',
            'tgl_pengumuman' => 'required|date',
            'tgl_pelaksanaan_start' => 'required|date',
            'tgl_pelaksanaan_end' => 'required|date|after_or_equal:tgl_pelaksanaan_start',
            'tgl_pelaporan_start' => 'required|date',
            'tgl_pelaporan_end' => 'required|date|after_or_equal:tgl_pelaporan_start',
            'status' => 'required|in:aktif,nonaktif',
        ]);


        $data  = $this->periode->create($validasi);
        if (!$data) {;
            return redirect()->back()->with('error', 'Gagal menambahkan data Periode');
        }

        return redirect()->route('view-periode')->with('success', 'Data Periode Berhasil Ditambahkan');
    }

    public function edit($id)
    {
        $data = $this->periode->findOrFail($id);
        return view('pages.master-admin.periode.from-edit-periode', compact('data'));
    }

    public function ubah(Request $request, $id)
    {
        $data = $this->periode->findOrFail($id);

        $validasi = $request->validate([
            'periode' => 'required|max:20',
            'tahun_akademik' => 'required|max:10',
            'tahun_pelaksanaan' => 'required|digits:4|integer',
            'batch' => 'required|integer',
            'keterangan' => 'nullable',
            'tgl_pengajuan_start' => 'required|date',
            'tgl_pengajuan_end' => 'required|date|after_or_equal:tgl_pengajuan_start',
            'tgl_pengumuman' => 'required|date',
            'tgl_pelaksanaan_start' => 'required|date',
            'tgl_pelaksanaan_end' => 'required|date|after_or_equal:tgl_pelaksanaan_start',
            'tgl_pelaporan_start' => 'required|date',
            'tgl_pelaporan_end' => 'required|date|after_or_equal:tgl_pelaporan_start',
            'status' => 'required|in:aktif,nonaktif',
        ]);
        $ubah = $data->update($validasi);

        if (!$ubah) {
            return redirect()->back()->with('error', 'Gagal mengubah data Periode');
        }

        return redirect()->route('view-periode')->with('success', 'Data Periode Berhasil Diubah');
    }

    public function hapus($id)
    {
        $data = $this->periode->findOrFail($id);
        $hapus = $data->delete();

        if (!$hapus) {
            return redirect()->back()->with('error', 'Gagal menghapus data Periode');
        }
        return redirect()->route('view-periode')->with('success', 'Data Periode Berhasil Dihapus');
    }
}
