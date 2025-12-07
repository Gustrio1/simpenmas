@extends('layout.app')


@section('content')

<div class="bg-white dark:bg-white relative shadow-md sm:rounded-lg overflow-hidden p-3">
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
    <form class="w-full mx-auto" action="{{ route('ubah.mitra', $data->id) }}" method="POST">
        @csrf
        @method('PUT')
      <div class="relative z-0 w-full mb-5 group">
          <label for="mitra" class="block mb-2 text-sm font-medium  dark:text-gray-700">Nama Jenis</label>
          <input value="{{ old('mitra') ?? $data->mitra}}"  type="text" name="mitra" id="mitra" class="text-gray-900 text-sm rounded-lg focus:outline-none  block w-full p-2.5 dark:bg-gray-200 dark:border-gray-300 dark:text-gray-700" placeholder="" required />
      </div>
      <div class="relative z-0 w-full mb-5 group">
          <label for="nama_mitra" class="block mb-2 text-sm font-medium  dark:text-gray-700">Nama Mitra</label>
          <input value="{{ old('nama_mitra') ?? $data->nama_mitra}}"  type="text" name="nama_mitra" id="nama_mitra" class="text-gray-900 text-sm rounded-lg focus:outline-none  block w-full p-2.5 dark:bg-gray-200 dark:border-gray-300 dark:text-gray-700" placeholder="" required />
      </div>
      <div class="relative z-0 w-full mb-5 group">
          <label for="kepakaran" class="block mb-2 text-sm font-medium  dark:text-gray-700">Kepakaran</label>
          <input value="{{ old('kepakaran') ?? $data->kepakaran}}"  type="text" name="kepakaran" id="kepakaran" class="text-gray-900 text-sm rounded-lg focus:outline-none  block w-full p-2.5 dark:bg-gray-200 dark:border-gray-300 dark:text-gray-700" placeholder="" required />
      </div>
    
      <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Ubah Mitra</button>
    </form>
</div>



@endsection