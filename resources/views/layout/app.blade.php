<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>SIMPENMAS</title>
    @vite('resources/css/app.css')
    @vite('resources/js/preview-image.js');
    @vite('resources/js/step-circale.js');
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Crimson+Pro:wght@200..900&display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">
</head>
<body class="antialiased bg-[#f4f9ff]">

    @include('components.sidebar')
    @include('components.navbar')


    <main class="p-4 md:ml-64 h-auto pt-13">
        <div class="flex justify-between">
            <div class="container mx-auto px-2 py-3 mb-3">
                <h1 class="text-2xl font-sans  font-semibold text-gray-800">
                    @yield('title', 'Dashboard')
                </h1>
            </div>
            <div class="w-full flex justify-end">
                @if (session('success'))
                    <x-toast type="success" :message="session('success')" />
                @endif
    
                @if (session('error'))
                    <x-toast type="danger" :message="session('error')" />
                @endif
    
                @if (session('warning'))
                    <x-toast type="warning" :message="session('warning')" />
                @endif
                @if ($errors->any())
                    @foreach ($errors->all() as $error)
                        <x-toast type="danger" :message="$error" />
                    @endforeach
                @endif
            </div>
        </div>
        @yield('content')
    </main>
    
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
</body>
</html>