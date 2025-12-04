<?php

namespace App\Http\Controllers;

use App\Models\roleModel;
use App\Models\dosenModel;
use App\Models\usersModel;
use Illuminate\Http\Request;
use PhpParser\Node\Expr\FuncCall;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;

class UsersController extends Controller
{
    protected $users;
    protected $dosen;


    public function __construct(usersModel $users, dosenModel $dosen)
    {
        $this->users = $users;
        $this->dosen = $dosen;
    }

    public function index(Request $request)
    {
        try {
            $search = $request->input('search');

            $data = $this->users->with('dosen.user')->when($search, function ($query, $search) {
                return $query->whereHas('dosen', function ($i) use ($search) {
                    $i->where('nama_lengkap', 'like', "%{$search}%");
                });
            })->paginate('10');

            // if ($data->isEmpty()) {
            //     return back()->with('warning', 'Data tidak di Temukan');
            // }

            $info = [
                'first' => $data->firstItem(),
                'last' => $data->lastItem(),
                'total' => $data->total(),
            ];

            // dd($dataUsers->toArray());
            return view('pages.master-admin.master-data.users.users-view', compact('data', 'info'));
        } catch (\Exception $e) {
            return response()->json($e);
        }
    }

    public function create()
    {
        $dataDosen = $this->dosen->with('user')->get();
        return view('pages.master-admin.master-data.users.from-input-users', compact('dataDosen',));
    }

    public function store(Request $request)
    {
        $inputDataUsers = $request->validate(
            [
                'user_id' => 'required|exists:tb_dosen,id',
                'password' => 'required|min:8|confirmed',
                'status' => 'required|in:aktif,non_aktif',
                'role' => 'required|in:Admin,Operator,Dosen,Reviewer',
            ],
            [
                'password.confirmed' => 'Konfirmasi password tidak sesuai.',
                'password.min' => 'Password minimal 8 karakter.',
            ]
        );
        $inputDataUsers['password'] = Hash::make($inputDataUsers['password']);

        $tambahData = $this->users->create($inputDataUsers);

        if ($tambahData) {
            return redirect()->route('users-view')->with('success', 'Data Users Berhasil di tambahkan');
        } else {
            return redirect()->back()->with('error',  'Data Users Gagal di tambahkan');
        }
    }

    public function edit($id)
    {
        $dataUser = $this->users->findOrFail($id);
        $dataDosen = $this->dosen->with('user')->get();
        return view('pages.master-admin.master-data.users.from-edit-users', compact('dataDosen', 'dataUser'));
    }

    public function ubah(Request $request, $id)
    {
        $dataUsers = $this->users->findOrFail($id);
        $ubahDataUsers = $request->validate(
            [
                'user_id' => 'required|exists:tb_dosen,id',
                'password' => 'required|min:8|confirmed',
                'status' => 'required|in:aktif,non_aktif',
                'role' => 'required|in:Admin,Operator,Dosen,Reviewer',
            ],
            [
                'password.confirmed' => 'Konfirmasi password tidak sesuai.',
                'password.min' => 'Password minimal 8 karakter.',
            ]
        );
        $ubahDataUsers['password'] = Hash::make($ubahDataUsers['password']);

        $tambahData = $dataUsers->update($ubahDataUsers);

        if ($tambahData) {
            return redirect()->route('users-view')->with('success', 'Data Users Berhasil di Ubah');
        }
        return redirect()->back()->with('error',  'Data Users Gagal di Ubah');
    }
}
