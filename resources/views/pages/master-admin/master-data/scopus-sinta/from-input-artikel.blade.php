@extends('layout.app')

@section('title', 'Form Scopus Dan Sinta    ')

@section('content')

<div class="bg-white dark:bg-white relative shadow-md sm:rounded-lg overflow-hidden p-3">
    <form class="w-full mx-auto" action="{{ route('store.artikel') }}" method="POST">
        @csrf
        <div class="relative z-0 w-full mb-5 group">
            <label for="sinta_level" class="block mb-2 text-sm font-medium  dark:text-gray-700">Sinta</label>
            <input type="text" name="sinta_level" id="sinta_level"   class="text-gray-900 text-sm rounded-lg focus:outline-none  block w-full p-2.5 dark:bg-gray-200 dark:border-gray-300 dark:text-gray-700" placeholder=" " required>
           
        </div>
        <div class="relative z-0 w-full mb-5 group">
            <label for="scopus_level" class="block mb-2 text-sm font-medium  dark:text-gray-700">Scopus</label>
           <input type="text" name="scopus_level" id="scopus_level"   class="text-gray-900 text-sm rounded-lg focus:outline-none  block w-full p-2.5 dark:bg-gray-200 dark:border-gray-300 dark:text-gray-700" placeholder=" " required>
        </div>
      <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Simpan</button>
    </form>
</div>
@endsection