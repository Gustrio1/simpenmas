<?php

namespace App\Http\Controllers;

use App\Models\luaranModel;
use Illuminate\Http\Request;
use PhpParser\Node\Expr\FuncCall;
use Illuminate\Support\Facades\Log;

class LuaranController extends Controller
{
    protected $luaran;

    public function __construct(LuaranModel $luaran)
    {
        $this->luaran = $luaran;
    }

    public function index(Request $request)
    {
        try {
            $search = $request->input('search');

            $data = $this->luaran->when(
                $request->search,
                function ($query, $search) {
                    $query->where('nama_luaran', 'like', "%{$search}%");
                }
            )->paginate(2);


            // if ($data->isEmpty()) {
            //     return back()->with('warning', 'Data Tidak diTemukan');
            // }

            $info = [
                'first' => $data->firstItem(),
                'last' => $data->lastItem(),
                'total' => $data->total(),
            ];


            return view('pages.master-admin.master-data.luaran.view-luaran', compact('data', 'info'));
        } catch (\Exception $e) {
            Log::error('Terjadi kesalahan saat memuat data Luaran: ' . $e->getMessage());
        }
    }

    public function create()
    {
        return view('pages.master-admin.master-data.luaran.from-input-luaran');
    }

    public function store(Request $request)
    {
        $tambahDataBaru = $request->validate([
            'nama_luaran' => 'required|string|max:50',
            'kategori' => 'required|in:Pengabdian,Penelitian',
            'jenis' => 'required|in:Wajib,Tambahan'
        ]);

        $dataBaru = $this->luaran->create($tambahDataBaru);

        if ($dataBaru) {
            return redirect()->route('view-luaran')->with('success', 'Data Luaran Berhasil diTambahakan');
        }
        return redirect()->refresh()->with('error', 'Data Luaran Gagal diTambahakan');
    }

    public function edit($id)
    {
        $data = $this->luaran->findOrFail($id);
        return view('pages.master-admin.master-data.luaran.from-edit-luaran', compact('data'));
    }

    public function ubah(Request $request, $id)
    {
        $data = $this->luaran->findOrFail($id);

        $ubahData = $request->validate([
            'nama_luaran' => 'required|string|max:50',
            'kategori' => 'required|in:Pengabdian,Penelitian',
            'jenis' => 'required|in:Wajib,Tambahan'
        ]);

        $ubahDataBaru = $data->update(
            $ubahData
        );

        if ($ubahDataBaru) {
            return redirect()->route('view-luaran')->with('success', 'Data Berhasil diUbah');
        }
        return redirect()->refresh()->with('error', 'Data Gagal diUbah');
    }

    public function hapus($id)
    {
        $data = $this->luaran->findOrFail($id);
        $data->delete();
        return redirect()->back()->with('success', 'Data Berhasil diHapus');
    }
}
