<?php

namespace App\Http\Controllers;

use App\Models\PenelitianModel;
use App\Models\DosenModel;
use App\Models\LuaranModel;
use App\Models\MitraModel;
use App\Models\PeriodeModel;
use App\Models\PengajuanModel;
use Illuminate\Http\Request;

class PenelitianSteper extends Controller
{
    // ===========================
    //  VIEW STEPPER
    // ===========================
    public function index($step)
    {
        return view('pages.users.penelitian.penelitian-view', [
            'step' => $step,
            'periode' => PeriodeModel::all(),
            'pengajuan' => PengajuanModel::all(),
            'dosen' => DosenModel::all(),
            'mitra' => MitraModel::all(),
            'luaran' => LuaranModel::all(),
            'session' => [
                'step1' => session('step1', []),
                'anggota' => session('anggota', []),
                'step3' => session('step3', []),
                'step4' => session('step4', []),
            ],
        ]);
    }

    // ===========================
    // STEP 1 — DATA UMUM
    // ===========================
    public function storeStep1(Request $request)
    {
        $validated = $request->validate([
            'judul_penelitian' => 'required|string|max:255',
            'periode_id' => 'required|exists:tb_periode,id',
            'pengajuan_id' => 'required|exists:tb_jenis_pengajuan,id',
        ]);

        session(['step1' => $validated]);

        return redirect()->route('penelitian.step', ['step' => 2]);
    }

    // ===========================
    // STEP 2 — ANGGOTA
    // ===========================
    public function storeStep2(Request $request)
    {
        $validated = $request->validate([
            // anggota
            'dosen_id' => 'required|exists:tb_dosen,id',
            'peran' => 'required|string|max:255',
            'tugas' => 'required|string|max:255',

            // mitra
            'mitra' => 'required|string|max:100',
            'nama_mitra' => 'required|string|max:100',
            'kepakaran' => 'required|string|max:100',

            // luaran
            'proluaran_id' => 'required|exists:tb_luaran,id',
            'tahun' => 'required|digits:1',
        ]);

        $anggota = session()->get('anggota', []);
        $anggota[] = [
            'dosen_id' => $validated['dosen_id'],
            'peran' => $validated['peran'],
            'tugas' => $validated['tugas'],
        ];
        session(['anggota' => $anggota]);

        $mitratest = session()->get('mitra', []);
        $mitratest[] = [
            'mitra' => $validated['mitra'],
            'nama_mitra' => $validated['nama_mitra'],
            'kepakaran' => $validated['kepakaran']
        ];
        session(['mitra' => $mitratest]);

        $luaran = session()->get('proposal_luaran', []);
        $luaran[] = [
            'proluaran_id' => $validated['proluaran_id'],
            'tahun' => $validated['tahun'],
        ];
        session(['proposal_luaran' => $luaran]);
        return back()->with('success', 'Data berhasil ditambahkan ke sesi.');
    }



    public function hapusAnggota($index)
    {
        $anggota = session()->get('anggota', []);

        if (isset($anggota[$index])) {
            unset($anggota[$index]);
            session(['anggota' => array_values($anggota)]);
        }

        return back()->with('success', 'Anggota dihapus.');
    }

    // ===========================
    // STEP 3 — MITRA
    // ===========================
    public function storeStep3(Request $request)
    {
        $validated = $request->validate([
            'mitra' => 'required|string|max:100',
            'nama_mitra' => 'required|string|max:100',
            'kepakaran' => 'required|string|max:100'
        ]);

        session(['step3' => $validated]);

        return redirect()->route('penelitian.step', ['step' => 4]);
    }

    // ===========================
    // STEP 4 — UPLOAD DOKUMEN
    // ===========================
    public function storeStep4(Request $request)
    {
        $validated = $request->validate([
            'penelitian_id' => 'required|exists:tb_penelitian,id',
            'komponen' => 'required|string|max:100',
            'item' => 'required|string|max:100',
            'satuan' => 'required|string|max:100',
            'volume' => 'required|integer',
            'harga' => 'required|decimal:15,2',
            'total' => 'required|decimal:15,2'
        ]);

        $file = $request->file('dokumen');
        $path = $file->store('dokumen_penelitian');

        session(['step4' => ['dokumen' => $path]]);

        return redirect()->route('penelitian.step', ['step' => 5]);
    }

    // ===========================
    // STEP 5 — FINISH (SIMPAN DB)
    // ===========================
    public function finish()
    {
        if (!session('step1') || !session('anggota') || !session('step3') || !session('step4')) {
            return back()->with('error', 'Form belum lengkap.');
        }

        $p = PenelitianModel::create([
            'judul_penelitian' => session('step1')['judul_penelitian'],
            'periode_id' => session('step1')['periode_id'],
            'pengajuan_id' => session('step1')['pengajuan_id'],
            'mitra_id' => session('step3')['mitra_id'],
            'dokumen' => session('step4')['dokumen'],

        ]);

        // Simpan anggota
        foreach (session('anggota') as $a) {
            $p->anggota()->create([
                'user_id' => $a['dosen_id'],
                'peran' => $a['peran'],
                'tugas' => $a['tugas'],
            ]);
        }

        // Hapus session
        session()->forget(['step1', 'anggota', 'step3', 'step4']);

        return redirect()->route('penelitian.step', ['step' => 1])
            ->with('success', 'Pengajuan penelitian berhasil disimpan!');
    }
}
