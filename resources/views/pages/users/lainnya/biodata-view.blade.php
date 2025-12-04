@extends('layout.app')

@section('title', 'Biodata Dosen')

@section('content')
<div class="flex flex-col md:flex-row   gap-6">
    <div class="md:w-1/4 w-full bg-white shadow-md rounded-2xl p-6 flex flex-col items-center text-center">
        <div class="relative">
            @if (auth()->user()->dosen->foto_dosen)
            <img src="{{ asset('storage/foto_dosen/'.auth()->user()->dosen->foto_dosen ) }}" alt="Profile"
                class="w-28 h-28 rounded-full object-cover border-4 border-gray-100">
            @else
             <div class="w-28 h-28 rounded-full border-4 border-cyan-200 flex items-center justify-center bg-gray-100">
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#666666" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user-round-icon lucide-user-round"><circle cx="12" cy="6" r="5"/><path d="M20 21a8 8 0 0 0-16 0"/></svg>
            </div>
            @endif
            <button
                class="absolute bottom-2 right-2 bg-[#ff8b00] p-1.5 rounded-full text-white hover:bg-[#ff9f2e] transition">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="lucide lucide-edit-2">
                    <path d="M17 3a2.828 2.828 0 0 1 4 4L7 21H3v-4Z" />
                </svg>
            </button>
        </div>
        <h2 class="mt-4 text-lg font-semibold text-gray-800">{{ auth()->user()->dosen->nama_lengkap }}</h2>

        <ul class="mt-4 w-full space-y-2">
            <li>
                <span class="flex items-center justify-start gap-3 px-4 py-2 rounded-lg  text-gray-600 ">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-graduation-cap-icon lucide-graduation-cap"><path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z"/><path d="M22 10v6"/><path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"/></svg>
                    {{ auth()->user()->dosen->jenjang_pendidikan }} 
                </span>
            </li>
            <li>
                <span  class="flex items-center justify-start gap-3 px-4 py-2 rounded-lg text-gray-600 ">
                   <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-award-icon lucide-award"><path d="m15.477 12.89 1.515 8.526a.5.5 0 0 1-.81.47l-3.58-2.687a1 1 0 0 0-1.197 0l-3.586 2.686a.5.5 0 0 1-.81-.469l1.514-8.526"/><circle cx="12" cy="8" r="6"/></svg>
                    {{ auth()->user()->dosen->jabatan_akademik }} 
                </span>
            </li>
            {{-- <li>
               <a href="{{ route('dosen-view') }}"
                    class="flex items-center gap-2 px-5 py-2.5 rounded-lg text-gray-600  hover:bg-gray-400 hover:text-white  transition-all duration-200  ">
                    <!-- Ikon Save -->
                    <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-5 h-5 stroke-current"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                        <polyline points="16 17 21 12 16 7" />
                        <line x1="21" x2="9" y1="12" y2="12" />
                    </svg>
                    <span>Data Dosen</span>
                    </a>

            </li> --}}
        </ul>
    </div>

    <!-- Main Content -->
    <div class="flex-1 bg-white shadow-md rounded-2xl p-6 md:p-6">
        <h2 class="text-xl font-semibold text-gray-800 mb-6">Biodata</h2>

        <form action="#" method="POST" class="space-y-5">
            @csrf

            <!-- Gender -->
            <div class="flex gap-6">
                <label class="flex items-center gap-2">
                    <input type="radio" name="jenis_kelamin" value="Laki-laki" 
                        @checked(auth()->user()->dosen->jenis_kelamin == 'Laki-laki') class="text-[#ff8b00]">
                    <span>Male</span>
                </label>
                <label class="flex items-center gap-2">
                    <input type="radio" name="jenis_kelamin" value="Perempuan"
                        @checked(auth()->user()->dosen->jenis_kelamin == 'Perempuan') class="text-[#ff8b00]">
                    <span>Female</span>
                </label>
            </div>

            <!-- Grid Input -->
            <div class="grid md:grid-cols-2 gap-5">
                <div>
                    <label class="text-gray-600 text-sm">NIDN</label>
                    <input type="text" value="{{ auth()->user()->dosen->nidn }}" disabled
                        class="mt-1 w-full bg-gray-50 border border-gray-200 rounded-lg p-2.5 focus:outline-none">
                </div>
                <div>
                    <label class="text-gray-600 text-sm">NIK</label>
                    <input type="text" value="{{ auth()->user()->dosen->nik }}" disabled
                        class="mt-1 w-full bg-gray-50 border border-gray-200 rounded-lg p-2.5 focus:outline-none">
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-5 items-center">
                <div>
                    <label class="text-gray-600 text-sm">Email</label>
                    <div class="relative">
                        <input type="text" value="{{ auth()->user()->dosen->email }}" disabled
                            class="mt-1 w-full bg-gray-50 border border-gray-200 rounded-lg p-2.5 pr-20 focus:outline-none">
                        <span
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-green-600 bg-green-100 px-2 py-0.5 rounded-lg">Verified</span>
                    </div>
                </div>
                <div>
                    <label class="text-gray-600 text-sm">No HP</label>
                    <input disabled  type="text" value="{{ auth()->user()->dosen->no_hp }}" 
                        class="mt-1 w-full bg-gray-50 border border-gray-200 rounded-lg p-2.5 focus:ring-[#ff8b00] focus:border-[#ff8b00]">
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-5">
                <div>
                    <label class="text-gray-600 text-sm">Fakultas</label>
                    <input type="text" value="{{ auth()->user()->dosen->prodi->fakultas->nama_fakultas }}" disabled
                        class="mt-1 w-full bg-gray-50 border border-gray-200 rounded-lg p-2.5">
                </div>
                <div>
                    <label class="text-gray-600 text-sm">Program Studi</label>
                    <input type="text" value="{{ auth()->user()->dosen->prodi->nama_prodi }}" disabled
                        class="mt-1 w-full bg-gray-50 border border-gray-200 rounded-lg p-2.5">
                </div>
            </div>

            <div>
                <label class="text-gray-600 text-sm">Alamat</label>
                <textarea disabled  class="mt-1 w-full bg-gray-50 border border-gray-200 rounded-lg p-2.5 focus:ring-[#ff8b00]"
                    rows="2">{{ auth()->user()->dosen->alamat }}</textarea>
            </div>
          
        </form>
    </div>
</div>
@endsection
