@extends('layout.app')

@section('title', 'Form Edit Users')

@section('content')
  <div class="bg-white dark:bg-white relative shadow-md sm:rounded-lg overflow-hidden p-3">
      <form class="w-full mx-auto"  action="{{ route('ubah.users', $dataUser->id) }}" method="POST">
        @csrf
        @method('PUT')
          <div class="relative z-0 w-full mb-5 group">
                <label for="users_id" class="block mb-2 text-sm font-medium  dark:text-gray-700">Pilih Users</label>
                <select id="user_id" name="user_id"  class="text-gray-900 text-sm rounded-lg focus:outline-none  block w-full p-2.5 dark:bg-gray-200 dark:border-gray-300 dark:text-gray-700">
                    <option value="">-- Pilih  --</option>
                      @foreach ($dataDosen as $dosen)
                        <option value="{{ $dosen->id }}"
                            {{ old('user_id', $dataUser->user_id) == $dosen->id ? 'selected' : '' }}>
                            {{ $dosen->nama_lengkap }}
                        </option>
                      @endforeach
                </select>
              </div>
              <div class="relative z-0 w-full mb-5 group">
                  <label for="brand" class="block mb-2 text-sm font-medium  dark:text-gray-700">Password</label>
                  <input value="{{ old('password', $dataUser->password) }}"  type="text" name="password" id="password" class="text-gray-900 text-sm rounded-lg focus:outline-none  block w-full p-2.5 dark:bg-gray-200 dark:border-gray-300 dark:text-gray-700" placeholder="password">
              </div>
              <div class="relative z-0 w-full mb-5 group">
                  <label for="brand" class="block mb-2 text-sm font-medium  dark:text-gray-700">Konfirmasi Password</label>
                  <input value="{{ old('password', $dataUser->password) }}"  type="text" name="password_confirmation" id="konfirmasi_password" class="text-gray-900 text-sm rounded-lg focus:outline-none  block w-full p-2.5 dark:bg-gray-200 dark:border-gray-300 dark:text-gray-700" placeholder="password">
              </div>
               <div class="relative z-0 w-full mb-5 group">
                <label for="role" class="block mb-2 text-sm font-medium  dark:text-gray-700">Pilih Role</label>
                <select id="role" name="role" class="text-gray-900 text-sm rounded-lg focus:outline-none  block w-full p-2.5 dark:bg-gray-200 dark:border-gray-300 dark:text-gray-700">
                    <option selected>Role</option>
                    <option value="Admin" {{ $dataUser->role == 'Admin' ? 'selected' : '' }}>Admin</option>
                    <option value="Operator" {{ $dataUser->role == 'Operator' ? 'selected' : '' }}>Operator</option>
                    <option value="Dosen" {{ $dataUser->role == 'Dosen' ? 'selected' : '' }}>Dosen</option>
                    <option value="Reviewer" {{ $dataUser->role == 'Reviewer' ? 'selected' : '' }}>Reviewer</option>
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
@endsection