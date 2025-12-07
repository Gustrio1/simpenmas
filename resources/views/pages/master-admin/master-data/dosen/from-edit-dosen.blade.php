@extends('layout.app')

@section('content')
<div class="bg-white dark:bg-white relative shadow-md sm:rounded-lg overflow-hidden p-3">

    <form class="w-full mx-auto" action="{{ route('ubah.dosen', $dosen->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="relative z-0 w-full mb-5 group">
            <label for="nidn" class="block mb-2 text-sm font-medium dark:text-gray-700">NIDN</label>
            <input value="{{ old('nidn', $dosen->nidn) }}" type="number" name="nidn" id="nidn"
                class="text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-200 dark:text-gray-700" required />
        </div>

        <div class="relative z-0 w-full mb-5 group">
            <label for="nik" class="block mb-2 text-sm font-medium dark:text-gray-700">NIK</label>
            <input value="{{ old('nik', $dosen->nik) }}" type="number" name="nik" id="nik"
                class="text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-200 dark:text-gray-700" required />
        </div>

        <div class="relative z-0 w-full mb-5 group">
            <label for="nama_lengkap" class="block mb-2 text-sm font-medium dark:text-gray-700">Nama Lengkap</label>
            <input value="{{ old('nama_lengkap', $dosen->nama_lengkap) }}" type="text" name="nama_lengkap"
                id="nama_lengkap"
                class="text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-200 dark:text-gray-700"
                required />
        </div>

        <div class="relative z-0 w-full mb-5 group">
            <label class="block mb-2 text-sm font-medium dark:text-gray-700">Jenis Kelamin</label>
            <select name="jenis_kelamin" id="jenis_kelamin"
                class="text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-200 dark:text-gray-700">
                <option value="Laki-laki" {{ old('jenis_kelamin', $dosen->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-Laki</option>
                <option value="Perempuan" {{ old('jenis_kelamin', $dosen->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>

        <div class="relative z-0 w-full mb-5 group">
            <label class="block mb-2 text-sm font-medium dark:text-gray-700">Email</label>
            <input value="{{ old('email', $dosen->email) }}" type="email" name="email" id="email"
                class="text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-200 dark:text-gray-700"
                required />
        </div>
        <div class="relative z-0 w-full mb-5 group">
            <label class="block mb-2 text-sm font-medium dark:text-gray-700">No Hp</label>
            <input value="{{ old('no_hp', $dosen->no_hp) }}" type="number" name="no_hp" id="no_hp"
                class="text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-200 dark:text-gray-700"
                required />
        </div>

        <div class="relative z-0 w-full mb-5 group">
            <label class="block mb-2 text-sm font-medium dark:text-gray-700">Fakultas</label>
            <select name="prodi_id" id="prodi_id"
                class="text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-200 dark:text-gray-700">
                <option value="" disabled>-- Pilih Fakultas --</option>
                @foreach ($data as $item)
                    <option value="{{ $item->id }}" {{ $item->id == $dosen->prodi_id ? 'selected' : '' }}>
                        {{ $item->nama_prodi }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="relative z-0 w-full mb-5 group">
            <label class="block mb-2 text-sm font-medium dark:text-gray-700">Jabatan Akademik</label>
            <input value="{{ old('jabatan_akademik', $dosen->jabatan_akademik) }}" type="text" name="jabatan_akademik"
                id="jabatan_akademik"
                class="text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-200 dark:text-gray-700"
                required />
        </div>

        <div class="relative z-0 w-full mb-5 group">
            <label class="block mb-2 text-sm font-medium dark:text-gray-700">Jenjang Pendidikan</label>
            <input value="{{ old('jenjang_pendidikan', $dosen->jenjang_pendidikan) }}" type="text" name="jenjang_pendidikan"
                id="jenjang_pendidikan"
                class="text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-200 dark:text-gray-700"
                required />
        </div>

        <div class="relative z-0 w-full mb-5 group">
            <label class="block mb-2 text-sm font-medium dark:text-gray-700">Alamat</label>
            <input value="{{ old('alamat', $dosen->alamat) }}" type="text" name="alamat" id="alamat"
                class="text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-200 dark:text-gray-700"
                required />
        </div>

        {{-- FOTO --}}
        <div class="relative z-0 mb-5 group">
            <label class="block mb-2 text-sm font-medium dark:text-gray-700">Foto</label>

            <div class="flex items-start justify-start">
                <label for="foto_dosen" class="flex flex-col items-center justify-center w-full h-50 border-2 border-dashed border-gray-300 rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 p-4">

                    <div id="preview-container" class="flex flex-col items-center justify-center pt-5 pb-6">
                        @if($dosen->foto_dosen)
                            <img id="preview-image" src="{{ asset('storage/foto_dosen/'.$dosen->foto_dosen) }}" class="object-contain h-50 rounded-lg"/>
                        @else
                            <svg class="w-8 h-8 mb-4 text-gray-500"></svg>
                            <p class="text-sm text-gray-500">Klik Upload Gambar</p>
                        @endif
                    </div>

                    <input type="file" name="foto_dosen" id="foto_dosen" accept="image/*" class="hidden" />
                </label>
            </div>
        </div>

        <button type="submit"
            class="text-white bg-green-700 hover:bg-green-800 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center">Update</button>
    </form>

</div>
@endsection
