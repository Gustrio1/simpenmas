@extends('layout.app')

@section('title', 'Form Tambah Users Admin')

@section('content')

  <div class="bg-white dark:bg-white relative shadow-md sm:rounded-lg overflow-hidden p-3">
      <form class="w-full mx-auto"  action="{{ route('store.users') }}" method="POST">
        @csrf
              <div class="relative z-0 w-full mb-5 group">
                <label for="users_id" class="block mb-2 text-sm font-medium  dark:text-gray-700">Pilih Users</label>
                <select id="user_id" name="user_id"  class="text-gray-900 text-sm rounded-lg focus:outline-none  block w-full p-2.5 dark:bg-gray-200 dark:border-gray-300 dark:text-gray-700">
                    <option value="">-- Pilih  --</option>
                      @foreach ($dataDosen as $dosen)
                          <option value="{{ $dosen->id }}">{{ $dosen->nama_lengkap }}</option>
                      @endforeach
                </select>
              </div>
              <div class="relative z-0 w-full mb-5 group">
                  <label for="brand" class="block mb-2 text-sm font-medium  dark:text-gray-700">Password</label>
                  <input type="text" name="password" id="password" class="text-gray-900 text-sm rounded-lg focus:outline-none  block w-full p-2.5 dark:bg-gray-200 dark:border-gray-300 dark:text-gray-700" placeholder="password">
              </div>
              <div class="relative z-0 w-full mb-5 group">
                  <label for="brand" class="block mb-2 text-sm font-medium  dark:text-gray-700">Konfirmasi Password</label>
                  <input type="text" name="password_confirmation" id="konfirmasi_password" class="text-gray-900 text-sm rounded-lg focus:outline-none  block w-full p-2.5 dark:bg-gray-200 dark:border-gray-300 dark:text-gray-700" placeholder="password">
              </div>
               <div class="relative z-0 w-full mb-5 group">
                <label for="role" class="block mb-2 text-sm font-medium  dark:text-gray-700">Pilih Role</label>
                <select id="role" name="role" class="text-gray-900 text-sm rounded-lg focus:outline-none  block w-full p-2.5 dark:bg-gray-200 dark:border-gray-300 dark:text-gray-700">
                    <option selected>Role</option>
                    <option value="Admin">Admin</option>
                    <option value="Operator">Operator</option>
                    <option value="Dosen">Dosen</option>
                    <option value="Reviewer">Reviewer</option>
                </select>
              </div>
               <div class="relative z-0 w-full mb-5 group">
                <label for="status" class="block mb-2 text-sm font-medium  dark:text-gray-700">Pilih Status</label>
                <select id="status" name="status"   class="text-gray-900 text-sm rounded-lg focus:outline-none  block w-full p-2.5 dark:bg-gray-200 dark:border-gray-300 dark:text-gray-700">
                <option value="">-- Pilih Status --</option>
                <option value="aktif">Aktif</option>
                <option value="non_aktif">Nonaktif</option>
                </select>
              </div>
          <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
              Simpan Users
          </button>
      </form>
  </div>

 @if ($errors->any())
    <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-4">
        <strong>Terjadi kesalahan:</strong>
        <ul class="mt-2 list-disc list-inside text-sm ">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif



@endsection