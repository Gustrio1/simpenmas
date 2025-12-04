<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SIMPENMAS</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 dark:bg-gray-900">

    <section class="flex flex-col items-center justify-center min-h-screen px-6 py-8">
        <a href="#" class="flex items-center mb-6 text-3xl font-bold text-gray-800 dark:text-gray-200">
            SIMPENMAS
        </a>

        {{-- ✅ Pesan Error --}}
        @if (session('error'))
            <div class="w-full max-w-md mb-4 p-4 text-sm text-red-800 border border-red-300 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400 dark:border-red-800">
                {{ session('error') }}
            </div>
        @endif

        {{-- ✅ Pesan Sukses --}}
        @if (session('success'))
            <div class="w-full max-w-md mb-4 p-4 text-sm text-green-800 border border-green-300 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400 dark:border-green-800">
                {{ session('success') }}
            </div>
        @endif

        {{-- ✅ Validasi Form Error --}}
        @if ($errors->any())
            <div class="w-full max-w-md mb-4 p-4 text-sm text-red-800 border border-red-300 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400 dark:border-red-800">
                <strong>Terjadi kesalahan:</strong>
                <ul class="mt-2 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ✅ Kartu Login --}}
        <div class="w-full bg-white rounded-lg shadow-lg dark:bg-gray-800 sm:max-w-md">
            <div class="p-6 space-y-6">
                <h1 class="text-2xl font-bold text-center text-gray-900 dark:text-white">Login Akun</h1>

                <form class="space-y-5" action="{{ route('auth.login') }}" method="POST">
                    @csrf

                    <div>
                        <label for="NIDN" class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">
                            NIDN
                        </label>
                        <input
                            type="number"
                            name="nidn"
                            id="email"
                            value="{{ old('email') }}"
                            placeholder="NIDN"
                            required
                            class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white"
                        >
                    </div>

                    <div>
                        <label for="password" class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">
                            Password
                        </label>
                        <input
                            type="text"
                            name="password"
                            id="password"
                            placeholder="••••••••"
                            required
                            class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white"
                        >
                    </div>

                    <button
                        type="submit"
                        class="w-full text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-semibold rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800 transition-all duration-200"
                    >
                        Masuk
                    </button>
                </form>
            </div>
        </div>
    </section>

</body>
</html>
