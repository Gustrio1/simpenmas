@extends('layout.app')

@section('title', '')

@section('content')



<div class="relative p-4 rounded-2xl bg-gradient-to-r from-white-500 to-white-600 text-white shadow-lg overflow-hidden  bg-white rounded-2xl shadow-sm p-6 mb-7 h-40">
        <div class="absolute right-0 top-0 opacity-20 text-8xl translate-x-5 -translate-y-0">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRnkkDK2WsIJpQHV7xbhWCBHsMmnJry3aqLtg&s" class="h-25 w-25" alt="">
        </div>
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
            <div class="grid grid-cols-1">
                    <h1 class="text-4xl mt-4 font-bold text-gray-700">Assalamualaikum, Gus 👋 </h1>
                    <p class="text-sm text-gray-500 mt-1">Riset hari ini, inovasi esok hari.</p>   
            </div>
        </div>
    </div>
</div>


{{-- GRID 4 CARD --}}
<div class="grid grid-cols-1 sm:grid-cols-4 gap-2">
    <div class="relative p-4 rounded-2xl bg-gradient-to-r from-blue-500 to-blue-600 text-white shadow-lg overflow-hidden h-[95px]">
        <!-- background pattern -->
        <div class="absolute right-0 top-0 opacity-20 text-8xl translate-x-6 -translate-y-6">📘</div>
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <button  data-kategori="nasional_issn"  data-modal-target="addJurnalModal" data-modal-toggle="addJurnalModal" type="button"  class="open-modal-btn   bg-white text-blue-600 p-3 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-plus-icon lucide-circle-plus"><circle cx="12" cy="12" r="10"/><path d="M8 12h8"/><path d="M12 8v8"/></svg>
                </button>
                <div class="grid grid-cols-1">
                    <span class="text-sm font-medium">Nasional ISSN</span>
                    <div class="mt-1 text-2xl font-bold">{{ $nasionalIssnCount ?? 0 }}</div>
                </div>
            </div>
            <button class="text-white opacity-70 hover:opacity-100">⋮</button>
        </div>
    </div>

    <!-- Nasional Terakreditasi -->
    <div class="relative p-4 h-[95px]  rounded-2xl bg-gradient-to-r from-green-500 to-green-600 text-white shadow-lg overflow-hidden">
        <div class="absolute right-0 top-0 opacity-20 text-8xl translate-x-6 -translate-y-6">🏅</div>
        <div class="flex items-center justify-between">
            <div  class="flex items-center gap-3">
                <button data-kategori="nasional_terakreditasi"  data-modal-target="addJurnalModal" data-modal-toggle="addJurnalModal" type="button"  class="open-modal-btn  bg-white text-green-600 p-3 rounded-full"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-plus-icon lucide-circle-plus"><circle cx="12" cy="12" r="10"/><path d="M8 12h8"/><path d="M12 8v8"/></svg></button>
                <div class="grid grid-cols-1">
                    <span class="text-sm font-medium">Nasional Terakreditasi</span>
                    <div class="mt-1 text-2xl font-bold">{{ $nasionalAkreditasiCount ?? 0 }}</div>
                </div>

            </div>
            <button class="text-white opacity-70 hover:opacity-100">⋮</button>
        </div>

    </div>

    <!-- Internasional -->
    <div class="relative p-5 h-[95px]  rounded-2xl bg-gradient-to-r from-indigo-500 to-indigo-600 text-white shadow-lg overflow-hidden">
        <div class="absolute right-0 top-0 opacity-20 text-8xl translate-x-6 -translate-y-6">🌍</div>
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <button data-kategori="internasional"  data-modal-target="addJurnalModal" data-modal-toggle="addJurnalModal" type="button"  class="open-modal-btn  bg-white text-indigo-600 p-3 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-plus-icon lucide-circle-plus"><circle cx="12" cy="12" r="10"/><path d="M8 12h8"/><path d="M12 8v8"/></svg>
                </button>
                <div class="grid grid-cols-1">
                    <span class="text-sm font-medium">Internasional</span>
                    <div class=" text-2xl font-bold">{{ $internasionalCount ?? 0 }}</div>
                </div>
            </div>
            <button class="text-white opacity-70 hover:opacity-100">⋮</button>
        </div>

    </div>

    <!-- Internasional Terakreditasi -->
    <div class="relative p-4 h-[95px]  rounded-2xl bg-gradient-to-r from-orange-400 to-orange-500 text-white shadow-lg overflow-hidden">
        <div class="absolute right-0 top-0 opacity-20 text-8xl translate-x-6 -translate-y-6">🎓</div>

        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <button data-kategori="internasional_terakreditasi"   data-modal-target="addJurnalModal" data-modal-toggle="addJurnalModal" type="button"   class="open-modal-btn  bg-white text-orange-600 p-3 rounded-full"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-plus-icon lucide-circle-plus"><circle cx="12" cy="12" r="10"/><path d="M8 12h8"/><path d="M12 8v8"/></svg></button>
                <div class="grid grid-cols-1">
                    <span class="text-sm font-medium">Internasional Terakreditasi</span>
                    <div class="text-2xl font-bold">{{ $internasionalAkreditasiCount ?? 0 }}</div>

                </div>
            </div>
            <button class="text-white opacity-70 hover:opacity-100">⋮</button>
        </div>

    </div>

</div>


{{-- MODAL TAMBAH --}}
<div id="addJurnalModal" tabindex="-1" aria-hidden="true"
    class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm">
    <div class="relative p-4 w-full max-w-3xl max-h-full">
        <div class="relative bg-white rounded-lg shadow-lg">

            <div class="flex justify-between items-center p-4 border-b">
                <h3 class="text-xl font-semibold">Tambah Arsip Jurnal</h3>
                <button data-modal-hide="addJurnalModal" type="button"
                    class="text-gray-600 hover:text-gray-900 text-2xl font-bold">×</button>
            </div>

            <form action="{{ route('store.arsip') }}" method="POST" class="p-4 space-y-4" id="jurnalForm">
                @csrf

                @php
                    $user = auth()->user();
                @endphp

                <input type="hidden" name="kategori" id="kategoriField">
                {{-- dosen_id otomatis dari user login --}}
                <input type="hidden" name="dosen_id" value="{{ $user->dosen->id ?? '' }}">

                <div>
                    <label class="block mb-1 text-sm">Nama Jurnal</label>
                    <input name="nama_jurnal" class="w-full rounded-lg border-gray-300 focus:ring-blue-600" required>
                </div>

                <div>
                    <label class="block mb-1 text-sm">Judul Artikel</label>
                    <input name="judul_artikel" class="w-full rounded-lg border-gray-300 focus:ring-blue-600" required>
                </div>
                {{-- Dropdown SINTA --}}
                <!-- Hidden field yang akan dikirim ke database -->
                <input type="hidden" name="arsip_id" id="arsipField">


                <div id="sintaField" class="hidden">
                    <label class="block mb-1 text-sm">SINTA Level</label>
                    <select id="sinta_select" class="w-full rounded-lg border-gray-300">
                        <option value="">-- Pilih SINTA --</option>
                        @foreach ($sinta as $item)
                            @if ($item->sinta_level)
                                <option value="{{ $item->id }}">SINTA {{ $item->sinta_level }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>


                {{-- Dropdown Scopus --}}
              <div id="scopusField" class="hidden">
                <label class="block mb-1 text-sm">Scopus Level</label>
                <select id="scopus_select" class="w-full rounded-lg border-gray-300">
                    <option value="">-- Pilih Scopus --</option>
                    @foreach ($sinta as $item)
                        @if ($item->scopus_level)
                            <option value="{{ $item->id }}">Scopus {{ $item->scopus_level }}</option>
                        @endif
                    @endforeach
                </select>
                </div>

                <div>
                    <label class="block mb-1 text-sm">URL Artikel</label>
                    <input type="url" name="url_artikel" class="w-full rounded-lg border-gray-300">
                </div>
                <div>
                    <label class="block mb-1 text-sm">URL Google scholar</label>
                    <input type="url" name="url_google_scholar" class="w-full rounded-lg border-gray-300">
                </div>
                <div>
                    <label class="block mb-1 text-sm">URL Garuda</label>
                    <input type="url" name="url_garuda" class="w-full rounded-lg border-gray-300">
                </div>

                <div class="text-end">
                    <button type="submit" class="px-6 py-2 bg-blue-700 text-white rounded-lg hover:bg-blue-800">
                        Simpan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>



<div class="grid grid-cols-1 gap-4 mt-3">
    @forelse ($dataArsip->sortByDesc('created_at')->take(10) as $item)
        <div class="bg-white rounded-2xl shadow-sm  p-4 flex justify-between items-start">

            <!-- KIRI -->
            <div class="flex gap-4">

                <!-- Avatar -->
                <div class="w-14 h-14 rounded-full bg-gray-100  flex items-center justify-center shadow-inner">
                    <span class="text-2xl font-serif text-gray-600">
                        {{ strtoupper(substr($item->nama_jurnal, 0, 1)) }}
                    </span>
                </div>

                <!-- Konten -->
                <div>
                    <!-- Nama Jurnal -->
                    <h2 class="text-blue-700 font-bold text-lg leading-tight">
                        {{ $item->nama_jurnal }}
                    </h2>

                    <!-- Judul Artikel -->
                    <p class="text-sm text-gray-600 mb-2">
                        {{ $item->judul_artikel }}
                    </p>

                    <!-- Tombol Links -->
                    <div class="flex items-center justify-between ">
                        <div class="flex flex-wrap gap-2">
                            @if(!empty($item->url_artikel))
                                <a href="{{ $item->url_artikel }}" target="_blank"
                                   class="flex items-center gap-1 px-3 py-1 text-xs bg-gray-100 rounded-full  hover:bg-gray-200">
                                   
                                    📰 Artikel
                                </a>
                            @endif
    
                            @if(!empty($item->url_google_scholar))
                                <a href="{{ $item->url_google_scholar }}" target="_blank"
                                   class="flex items-center gap-1 px-3 py-1 text-xs bg-gray-100 rounded-full  hover:bg-gray-200">
                                   <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/c/c7/Google_Scholar_logo.svg/2048px-Google_Scholar_logo.svg.png" class="h-5 w-5" alt="">
                                     <span class="flex font-semibold">
                                        <span class="text-blue-500">G</span>
                                        <span class="text-red-500">o</span>
                                        <span class="text-yellow-500">o</span>
                                        <span class="text-blue-500">g</span>
                                        <span class="text-green-500">l</span>
                                        <span class="text-red-500">e</span>
                                    </span>
                                    <span class="text-gray-600">Scholar</span>
                                </a>
                            @endif
    
                            @if(!empty($item->url_garuda))
                                <a href="{{ $item->url_garuda }}" target="_blank"
                                   class="flex items-center gap-1 px-3 py-1 text-xs bg-gray-100 rounded-full  hover:bg-gray-200">
                                   <img src="https://storage.googleapis.com/kaggle-datasets-images/7640609/12182960/f7b1e9c39c1772a87091eb61585ecd61/dataset-thumbnail.png?t=2025-06-22-16-46-59" class="h-5 w-5"  alt="">
                                     GARUDA
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- KANAN -->
            <div class="flex flex-col items-end gap-2">

                <!-- Badge Scopus / Sinta -->
                @if ($item->kategori === 'internasional_terakreditasi' && !empty($item->kategorijurnal->scopus_level))
                    <span class="px-3 py-1 text-xs font-semibold bg-fuchsia-500 text-white rounded-lg">
                        Scopus: {{ $item->kategorijurnal->scopus_level }}
                    </span>
                @elseif ($item->kategori === 'nasional_terakreditasi' && !empty($item->kategorijurnal->sinta_level))
                    <span class="px-3 py-1 text-xs font-semibold bg-green-500 text-white rounded-lg">
                        Sinta: {{ $item->kategorijurnal->sinta_level }}
                    </span>
                @endif

                <!-- Icon Aksi -->
                <div class="flex gap-2 text-gray-500 mt-6">
                    <a href="#" class="hover:text-blue-600 text-lg"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#a9bcb6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-pencil-icon lucide-pencil"><path d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z"/><path d="m15 5 4 4"/></svg></a>
                    <a href="#" class="hover:text-red-600 text-lg"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#a30505" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-trash-icon lucide-trash"><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M3 6h18"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg></a>
                </div>

            </div>

        </div>
    @empty
        <p class="text-sm text-gray-500">Tidak ada data terbaru.</p>
    @endforelse
</div>



   <script>
document.addEventListener("DOMContentLoaded", () => {
    const kategoriField = document.getElementById('kategoriField');
    const arsipField    = document.getElementById('arsipField');

    const sintaField  = document.getElementById('sintaField');
    const scopusField = document.getElementById('scopusField');

    const sintaSelect  = document.getElementById('sinta_select');
    const scopusSelect = document.getElementById('scopus_select');

    const form = document.getElementById('jurnalForm');

    function updateFields() {
        const kategori = kategoriField.value;

        // reset
        sintaField.classList.add('hidden');
        scopusField.classList.add('hidden');
        sintaSelect.value = '';
        scopusSelect.value = '';
        arsipField.value = '';

        if (kategori === "nasional_terakreditasi") {
            sintaField.classList.remove('hidden');
        }

        if (kategori === "internasional_terakreditasi") {
            scopusField.classList.remove('hidden');
        }
    }

    // klik tombol kategori
    document.querySelectorAll('.open-modal-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            kategoriField.value = btn.dataset.kategori;
            updateFields();
        });
    });

    // submit form
    form.addEventListener('submit', (e) => {
        const kategori = kategoriField.value;
        let selectedValue = '';

        if (kategori === 'nasional_terakreditasi') {
            selectedValue = sintaSelect.value;
        }

        if (kategori === 'internasional_terakreditasi') {
            selectedValue = scopusSelect.value;
        }

        if (['nasional_terakreditasi','internasional_terakreditasi'].includes(kategori) && !selectedValue) {
            alert("Silahkan pilih Level SINTA / Scopus!");
            e.preventDefault();
            return;
        }

        arsipField.value = selectedValue;
    });

    // reset saat modal ditutup
    document.querySelectorAll('[data-modal-hide="addJurnalModal"]').forEach(btn => {
        btn.addEventListener('click', () => {
            kategoriField.value = '';
            arsipField.value = '';
            sintaField.classList.add('hidden');
            scopusField.classList.add('hidden');
            sintaSelect.value = '';
            scopusSelect.value = '';
        });
    });
});
</script>
@endsection
