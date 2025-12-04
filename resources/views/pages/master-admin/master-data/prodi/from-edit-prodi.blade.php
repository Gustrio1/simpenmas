@extends('layout.app')

@section('title', 'Form Edit Prodi')

@section('content')

<div class="bg-white dark:bg-white relative shadow-md sm:rounded-lg overflow-hidden p-3">
    <form class="w-full mx-auto" action="{{ route('ubah.prodi', $dataProdi->id) }}" method="POST">
        @csrf
        @method('PUT')
      <div class="relative z-0 w-full mb-5 group">
        <label for="fakultas_id" class="block mb-2 text-sm font-medium dark:text-gray-700">Fakultas</label>
        <select name="fakultas_id" id="fakultas_id"
            class="text-gray-900 text-sm rounded-lg focus:outline-none block w-full p-2.5 dark:bg-gray-200 dark:border-gray-300 dark:text-gray-700">

            @foreach ($dataFakultas as $item)
                <option value="{{ $item->id }}" {{ $item->id == $dataProdi->fakultas_id ? 'selected' : '' }}>
                    {{ $item->nama_fakultas }}
                </option>
            @endforeach

        </select>
    </div>

    {{-- Nama Prodi --}}
    <div class="relative z-0 w-full mb-5 group">
        <label for="nama_prodi" class="block mb-2 text-sm font-medium dark:text-gray-700">Program Studi</label>
        <input type="text"
               name="nama_prodi"
               id="nama_prodi"
               value="{{ old('nama_prodi', $dataProdi->nama_prodi) }}"
               class="text-gray-900 text-sm rounded-lg focus:outline-none block w-full p-2.5 dark:bg-gray-200 dark:border-gray-300 dark:text-gray-700"
               required />
    </div>
      <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Simpan</button>
      <a href="{{ route('view-prodi') }}"  class="text-white bg-gradient-to-r from-purple-500 via-purple-600 to-purple-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-purple-300 dark:focus:ring-purple-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center me-2 mb-2">Data Prodi</a>
    </form>
</div>


@endsection