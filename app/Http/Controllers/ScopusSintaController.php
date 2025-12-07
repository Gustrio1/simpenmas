<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ScopusSintaModel;
use Illuminate\Support\Facades\Log;

class ScopusSintaController extends Controller
{
    protected $scopus_sinta;

    public function __construct(ScopusSintaModel $scopus_sinta)
    {
        $this->scopus_sinta = $scopus_sinta;
    }

    public function index(Request $request)
    {
        try {
            $search = $request->input('search');
            $data = $this->scopus_sinta->query()->when($request->search, function ($query) use ($request) {
                $query->where('sinta_level', 'scopus_level', 'like', "%{$request->search}%");
            })->paginate(10);
            $info = [
                'first' => $data->firstItem(),
                'last' => $data->lastItem(),
                'total' => $data->total(),
            ];
            return view('pages.master-admin.master-data.scopus-sinta.view-artikel', compact('data', 'info'));
        } catch (\Exception $e) {
            Log::error('Terjadi kesalahan saat memuat data artikel: ' . $e->getMessage());
        }
    }

    public function create()
    {
        return view('pages.master-admin.master-data.scopus-sinta.from-input-artike');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sinta_level' => 'required|string|max:20',
            'scopus_level' => 'nullable|string|max:20'
        ]);

        $tambahData = $this->scopus_sinta->create($validated);

        if ($tambahData) {
            return redirect()->route('view-artikel')->with('success', 'Data Berhasil disimpan');
        }
        return redirect()->back()->with('error', 'Data tidak tersimpan');
    }

    public function edit($id)
    {
        $data = $this->scopus_sinta->findOrFail($id);
        return view('pages.master-admin.master-data.scopus-sinta.from-edit-artike', compact('data'));
    }

    public function hapus($id)
    {
        $data = $this->scopus_sinta->findOrFail($id);
        $hapus = $data->delete();
        if (!$hapus) {
            return redirect()->back()->with('error', 'Gagal menghapus data');
        }
        return redirect()->route('view-artikel')->with('success', 'Data Berhasil Dihapus');
    }
}
