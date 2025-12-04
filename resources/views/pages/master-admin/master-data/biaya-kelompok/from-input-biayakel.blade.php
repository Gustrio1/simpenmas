@extends('layout.app')

@section('title', 'Form Tambah Jenis Luaran')

@section('content')

<div class="bg-white dark:bg-white relative shadow-md sm:rounded-lg overflow-hidden p-3">
    <form class="w-full mx-auto" action="{{ route('store.biayakel') }}" method="POST">
        @csrf
         @if ($errors->any())
        <div class="mb-6 bg-red-50 border border-red-300 text-red-800 text-sm rounded-lg p-4" role="alert">
            <div class="font-semibold text-red-700">⚠️ Terjadi Kesalahan!</div>
            <ul class="mt-2 list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
        <div class="relative z-0 w-full mb-5 group">
            <label for="nama_biaya" class="block mb-2 text-sm font-medium  dark:text-gray-700">Nama Kelompok</label>
            <input type="text" name="nama_biaya" id="nama_biaya" class="text-gray-900 text-sm rounded-lg focus:outline-none  block w-full p-2.5 dark:bg-gray-200 dark:border-gray-300 dark:text-gray-700" placeholder=" " required />
        </div>
      <div class="relative z-0 w-full mb-5 group">
         <select name="status" id="fakultas_id" 
            class="text-gray-900 text-sm rounded-lg focus:outline-none  block w-full p-2.5 dark:bg-gray-200 dark:border-gray-300 dark:text-gray-700">
            <option value="" disabled selected>- Status -</option>
            <option value="publish" >Aktif</option>
            <option value="unpublish">Nonaktif</option>
        </select>
      </div>
      <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Simpan</button>
    </form>
</div>
@endsection