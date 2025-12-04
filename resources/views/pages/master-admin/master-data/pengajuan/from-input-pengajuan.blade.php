@extends('layout.app')

@section('title', 'Form Tambah Jenis Pengajuan')

@section('content')

<div class="bg-white dark:bg-white relative shadow-md sm:rounded-lg overflow-hidden p-3">
    <form class="w-full mx-auto" action="{{ route('store.pengajuan') }}" method="POST">
        @csrf
        <div class="relative z-0 w-full mb-5 group">
            <label for="nama_jenis" class="block mb-2 text-sm font-medium  dark:text-gray-700">Nama Jenis</label>
            <input type="text" name="nama_jenis" id="nama_jenis" class="text-gray-900 text-sm rounded-lg focus:outline-none  block w-full p-2.5 dark:bg-gray-200 dark:border-gray-300 dark:text-gray-700" placeholder=" " required />
        </div>
      <div class="relative z-0 w-full mb-5 group">
         <select name="kategori" id="fakultas_id" 
            class="text-gray-900 text-sm rounded-lg focus:outline-none  block w-full p-2.5 dark:bg-gray-200 dark:border-gray-300 dark:text-gray-700">
            <option value="" disabled selected>- Pilih -</option>
            <option value="Pengabdian">Pengabdian</option>
            <option value="Penelitian">Penelitian</option>
        </select>
      </div>
      <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Simpan</button>
    </form>
</div>
@endsection