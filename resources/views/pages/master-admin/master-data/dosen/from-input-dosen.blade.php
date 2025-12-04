@extends('layout.app')


@section('content')
<div class="bg-white dark:bg-white relative shadow-md sm:rounded-lg overflow-hidden p-3">
     
       
        <form class="w-full mx-auto" action="{{ route('store.dosen') }}" method="POST" enctype="multipart/form-data">
            @csrf
          <div class="relative z-0 w-full mb-5 group">
              <label for="nidn" class="block mb-2 text-sm font-medium  dark:text-gray-700">NIDN</label>
              <input type="number" name="nidn" id="nidn" class="text-gray-900 text-sm rounded-lg focus:outline-none  block w-full p-2.5 dark:bg-gray-200 dark:border-gray-300 dark:text-gray-700" placeholder=" " required />
          </div>
          <div class="relative z-0 w-full mb-5 group">
              <label for="nik" class="block mb-2 text-sm font-medium  dark:text-gray-700">NIK</label>
              <input type="number" name="nik" id="nik" class="text-gray-900 text-sm rounded-lg focus:outline-none  block w-full p-2.5 dark:bg-gray-200 dark:border-gray-300 dark:text-gray-700" placeholder=" " required />
          </div>
          <div class="relative z-0 w-full mb-5 group">
              <label for="nama_lengkap" class="block mb-2 text-sm font-medium  dark:text-gray-700">Nama Lengkap</label>
              <input type="text" name="nama_lengkap" id="nama_lengkap" class="text-gray-900 text-sm rounded-lg focus:outline-none  block w-full p-2.5 dark:bg-gray-200 dark:border-gray-300 dark:text-gray-700" placeholder=" " required />
          </div>
          <div class="relative z-0 w-full mb-5 group">
            
                <label for="countries_disabled" class="block mb-2 text-sm font-medium  dark:text-gray-700">-- Pilih Jenis Kelamin --</label>
                <select name="jenis_kelamin"  id="countries_disabled" class="text-gray-900 text-sm rounded-lg focus:outline-none  block w-full p-2.5 dark:bg-gray-200 dark:border-gray-300 dark:text-gray-700">
                    {{-- @dump($item->toArray()) --}}
                   <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-Laki</option>
                   <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
          </div>
           <div class="relative z-0 w-full mb-5 group">
               <label for="email" class="block mb-2 text-sm font-medium  dark:text-gray-700">Email</label>
              <input type="text" name="email" id="email" class="text-gray-900 text-sm rounded-lg focus:outline-none  block w-full p-2.5 dark:bg-gray-200 dark:border-gray-300 dark:text-gray-700" placeholder=" " required />
          </div>
           <div class="relative z-0 w-full mb-5 group">
               <label for="no_hp" class="block mb-2 text-sm font-medium  dark:text-gray-700">No Hp</label>
              <input type="number" name="no_hp" id="no_hp" class="text-gray-900 text-sm rounded-lg focus:outline-none  block w-full p-2.5 dark:bg-gray-200 dark:border-gray-300 dark:text-gray-700" placeholder=" " required />
          </div>
           <div class="relative z-0 w-full mb-5 group">
             <label for="no_hp" class="block mb-2 text-sm font-medium  dark:text-gray-700">Fakultas</label>
               <select name="prodi_id" id="prodi_id" class="text-gray-900 text-sm rounded-lg focus:outline-none  block w-full p-2.5 dark:bg-gray-200 dark:border-gray-300 dark:text-gray-700">
            <option value="" disabled selected>-- Pilih Fakultas --</option>
            @foreach ($data as $item)
                <option value="{{$item->id}}">{{ $item->nama_prodi }}</option>
            @endforeach
        </select>
          </div>
           <div class="relative z-0 w-full mb-5 group">
               <label for="jabatan_akademik" class="block mb-2 text-sm font-medium  dark:text-gray-700">Jabatan Akademik</label>
              <input type="text" name="jabatan_akademik" id="jabatan_akademik" class="text-gray-900 text-sm rounded-lg focus:outline-none  block w-full p-2.5 dark:bg-gray-200 dark:border-gray-300 dark:text-gray-700" placeholder=" " required />
          </div>
           <div class="relative z-0 w-full mb-5 group">
               <label for="jenjang_pendidikan" class="block mb-2 text-sm font-medium  dark:text-gray-700">Jenjang Pendidikan</label>
              <input type="text" name="jenjang_pendidikan" id="jenjang_pendidikan" class="text-gray-900 text-sm rounded-lg focus:outline-none  block w-full p-2.5 dark:bg-gray-200 dark:border-gray-300 dark:text-gray-700" placeholder=" " required />
          </div>
           <div class="relative z-0 w-full mb-5 group">
               <label for="alamat" class="block mb-2 text-sm font-medium  dark:text-gray-700">Alamat</label>
              <input type="text" name="alamat" id="alamat" class="text-gray-900 text-sm rounded-lg focus:outline-none  block w-full p-2.5 dark:bg-gray-200 dark:border-gray-300 dark:text-gray-700" placeholder=" " required />
          </div>
       <div class="relative z-0 mb-5 group">
            <label for="foto_dosen" class="block mb-2 text-sm font-medium dark:text-gray-700">Foto</label>
            
            <div class="flex items-start justify-start">
                <label for="foto_dosen"
                class="flex flex-col items-center justify-center w-full h-50 border-2 border-dashed border-gray-300 rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 p-4">

                <div id="preview-container" class="flex flex-col items-center justify-center pt-5 pb-6">
                    <svg class="w-8 h-8 mb-4 text-gray-500 dark:text-gray-400" aria-hidden="true"
                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5A5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2" />
                    </svg>
                    <p class="mb-2 text-sm text-gray-500 dark:text-gray-400">
                    <span class="font-semibold">Klik Upload Gambar</span> atau drag and drop
                    </p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">PNG, JPG, GIF (MAX. 2MB)</p>
                </div>

                <!-- Preview Gambar -->
                <img id="preview-image" class="hidden object-contain h-50 rounded-lg" />

                <input id="foto_dosen" type="file" name="foto_dosen" accept="image/*" class="hidden" required />
                </label>
            </div>
        </div>
          <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Simpan</button>
        </form>
</div>




@endsection