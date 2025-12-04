@extends('layout.app')


@section('content')

<form class="max-w-md mx-auto" action="{{ route('ubah.prodi', $dataProdi->id) }}" method="POST">
    @csrf
    @method('PUT')
  <div class="relative z-0 w-full mb-5 group">
      <input type="text" name="nama_prodi" id="nama_prodi" class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-blue-500 focus:outline-none focus:ring-0 focus:border-blue-600 peer" placeholder=" " required />
      <label for="nama_prodi" class="peer-focus:font-medium absolute text-sm text-gray-500 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto peer-focus:text-blue-600 peer-focus:dark:text-blue-500 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">{{ old('nama_prodi') ?? $dataProdi->nama_prodi}}</label>
  </div>
  <div class="relative z-0 w-full mb-5 group">
     <select name="fakultas_id" id="fakultas_id" 
        class="block w-full border border-gray-300 rounded-lg p-2 text-gray-700 focus:ring-blue-500 focus:border-blue-500">
        <option  disabled selected>Pilih Fakultas</option>
        @foreach ($dataFakultas as $item)
        
            <option value="{{ $item->id }}" {{ $item->id == $dataProdi->fakultas->id ? 'selected' : '' }}  >{{ $item->nama_fakultas }}</option>
        @endforeach
    </select>
    @error('fakultas_id')
        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
    @enderror
  </div>
  <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Submit</button>
</form>

@if($dataProdi->fakultas_id == 1)
    @dump('Masuk kondisi fakultas 1', $dataProdi->fakultas_id)
    <p>Fakultas Teknik</p>
@elseif($dataProdi->fakultas_id == 2)
    @dump('Masuk kondisi fakultas 2', $dataProdi->fakultas_id)
    <p>Fakultas Ekonomi</p>
@else
    @dump('Masuk kondisi else', $dataProdi->fakultas_id)
    
@endif




@endsection