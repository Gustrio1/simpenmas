<?php

namespace App\Http\Controllers;

use App\Models\ArsipModel;
use App\Models\DosenModel;
use Illuminate\Http\Request;
use App\Models\ScopusSintaModel;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;


class ArsipController extends Controller
{
    protected $arsip;
    protected $sinta;
    protected $dosen;

    public function __construct(ArsipModel $arsip, DosenModel $dosen, ScopusSintaModel $sinta)
    {
        $this->arsip = $arsip;
        $this->dosen = $dosen;
        $this->sinta = $sinta;
    }

    public function index()
    {
        $data = $this->arsip->with('dosen')->paginate(10);
        return view('pages.users.arsip-artikel.view-arsip-artikel', compact('data'));
    }

    public function create()
    {
        $user = Auth::user(); // ambil user yang login
        $dosenId = $user->dosen->id ?? null; // pastikan relasi ke dosen ada
        $nasionalIssnCount = $this->arsip->where('kategori', 'nasional_issn')
            ->where('dosen_id', $dosenId)
            ->count();

        $nasionalAkreditasiCount = $this->arsip->where('kategori', 'nasional_terakreditasi')
            ->where('dosen_id', $dosenId)
            ->count();

        $internasionalCount = $this->arsip->where('kategori', 'internasional')
            ->where('dosen_id', $dosenId)
            ->count();

        $internasionalAkreditasiCount = $this->arsip->where('kategori', 'internasional_terakreditasi')
            ->where('dosen_id', $dosenId)
            ->count();

        ///
        $dataArsip = $this->arsip->with('kategorijurnal')
            ->where('dosen_id', $dosenId)
            ->orderByDesc('created_at') // urut dari terbaru
            ->take(10) // ambil 10 data terbaru
            ->get();

        // dd($dataArsip['nasional_terakreditasi']->first()->kategorijurnal);

        $sinta = $this->sinta->all();
        return view('pages.users.arsip-artikel.contoh', compact(
            'sinta',
            'nasionalIssnCount',
            'nasionalAkreditasiCount',
            'internasionalCount',
            'internasionalAkreditasiCount',
            'dataArsip'
        ));
    }
    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            // 'dosen_id' => 'required|exists:tb_dosen,id',
            'nama_jurnal' => 'required|string|max:255',
            'judul_artikel' => 'required|string|max:255',
            'kategori' => 'required|string',
            'arsip_id' => 'nullable|exists:tb_scopus_sinta,id',
            'url_artikel' => 'nullable|url',
            'url_google_scholar' => 'nullable|url',
            'url_garuda' => 'nullable|url',
        ]);
        $validated['dosen_id'] = $user->dosen->id ?? null;

        // Khusus kategori yang wajib arsip_id
        // Debug: cek seluruh input yg tervalidasi
        Log::info('Validated Input:', $validated);

        // Debug: kategori yg dipilih
        Log::info('Kategori Dipilih: ' . $validated['kategori']);

        // Debug: Cek jika arsip_id tidak ada padahal wajib ada
        if (in_array($validated['kategori'], ['nasional_terakreditasi', 'internasional_terakreditasi'])) {

            Log::info("Kategori membutuhkan arsip_id (SINTA/Scopus)");

            if (!isset($validated['arsip_id']) || $validated['arsip_id'] == null || $validated['arsip_id'] == "") {

                Log::warning("arsip_id KOSONG! Debug: ", [
                    'arsip_id' => $validated['arsip_id'] ?? 'NULL'
                ]);

                return back()->withErrors([
                    'arsip_id' => 'Level SINTA atau Scopus wajib dipilih!'
                ])->withInput();
            }

            Log::info("arsip_id Valid: " . $validated['arsip_id']);
        } else {

            Log::info("Kategori tidak butuh arsip_id → set NULL");
            $validated['arsip_id'] = null;
        }

        // Debug akhir sebelum simpan DB
        Log::info("Data sebelum insert DB:", $validated);


        $this->arsip->create($validated);

        return back()->with('success', 'Data berhasil disimpan!');
    }


    public function edit($id)
    {
        $data = $this->arsip->findOrFail($id);
        $dosens = $this->dosen->all();
        return view('pages.users.arsip-artikel.edit', compact('data', 'dosens'));
    }

    public function ubah(Request $request, $id)
    {
        $data = $this->arsip->findOrFail($id);

        $validated = $request->validate([
            'dosen_id'           => 'required|exists:tb_dosen,id',
            'nama_jurnal'        => 'required|string|max:255',
            'judul_artikel'      => 'required|string|max:255',
            'kategori'           => 'required|in:nasional_issn,nasional_terakreditasi,internasional,internasional_terakreditasi',
            'sinta_level'        => 'nullable|integer|min:1|max:6',
            'scopus_level'       => 'nullable|string|max:20',
            'url_artikel'        => 'nullable|url|max:255',
            'url_google_scholar' => 'nullable|url|max:255',
            'url_garuda'         => 'nullable|url|max:255',
        ]);

        $data->update($validated);
        return redirect()->route('view-arsip')->with('success', 'Data Berhasil Diubah');
    }

    public function hapus($id)
    {
        $data = $this->arsip->findOrFail($id);
        $data->delete();

        return redirect()->route('view-arsip')->with('success', 'Data Berhasil Dihapus');
    }
}
