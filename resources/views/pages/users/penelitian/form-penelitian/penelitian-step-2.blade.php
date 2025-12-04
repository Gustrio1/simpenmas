<div id="stepCircle2" class="bg-white rounded-xl p-6 shadow-md">
    <h2 class="text-xl font-bold mb-5 text-gray-700">Step 2: Anggota, Mitra & Luaran</h2>

    {{-- Alert Success --}}
    @if(session('success'))
        <div class="p-3 mb-4 text-sm text-green-700 bg-green-100 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    {{-- VALIDATION ERROR LIST --}}
    @if ($errors->any())
        <div class="p-3 mb-4 text-sm text-red-700 bg-red-100 rounded-lg">
            <ul class="list-disc ml-4">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('penelitian.step2.save', ['step' => 2]) }}" method="POST">
        @csrf

        <!-- ====================== ANGGOTA ====================== -->
        <h3 class="text-lg font-semibold mb-2 text-gray-800">Data Anggota</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div>
                <label class="block text-sm font-medium">Pilih Dosen</label>
                <select name="dosen_id" class="w-full p-2 border rounded-lg">
                    <option value="">-- Pilih --</option>
                    @foreach($dosen as $d)
                        <option value="{{ $d->id }}">{{ $d->nama_lengkap }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium">Peran</label>
                <input type="text" name="peran" class="w-full p-2 border rounded-lg">
            </div>

            <div>
                <label class="block text-sm font-medium">Tugas</label>
                <input type="text" name="tugas" class="w-full p-2 border rounded-lg">
            </div>
        </div>

        <!-- ====================== MITRA ====================== -->
        <h3 class="text-lg font-semibold mb-2 text-gray-800">Data Mitra</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div>
                <label class="block text-sm font-medium">Jenis Mitra</label>
                <input type="text" name="mitra" class="w-full p-2 border rounded-lg">
            </input>
            </div>

            <div>
                <label class="block text-sm font-medium">Nama Mitra</label>
                <input type="text" name="nama_mitra" class="w-full p-2 border rounded-lg">
            </div>

            <div>
                <label class="block text-sm font-medium">Kepakaran</label>
                <input type="text" name="kepakaran" class="w-full p-2 border rounded-lg">
            </div>
        </div>

        <!-- ====================== LUARAN ====================== -->
        <h3 class="text-lg font-semibold mb-2 text-gray-800">Target Luaran</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

            <div>
                <label class="block text-sm font-medium">Pilih Luaran</label>
                <select name="proluaran_id" class="w-full p-2 border rounded-lg">
                    <option value="">-- Pilih --</option>
                    @foreach($luaran as $l)
                        <option value="{{ $l->id }}">{{ $l->nama_luaran }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium">Tahun Target</label>
                <input type="number" name="tahun" class="w-full p-2 border rounded-lg">
            </div>
        </div>

        <!-- BUTTON TAMBAH -->
        <button type="submit"
            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            ➕ Tambah ke Daftar
        </button>

    </form>

    <hr class="my-6">

    {{-- Tampilkan Data yang Sudah ada di Session --}}
    <div class="mt-6">
        <h3 class="font-bold text-gray-800 mb-3">Data Anggota Ditambahkan:</h3>
        <ul class="list-disc ml-4">
            @foreach(session('anggota', []) as $a)
                <li>{{ $a['dosen_id'] }} - {{ $a['peran'] }}</li>
            @endforeach
        </ul>
    </div>

    <div class="mt-6">
        <h3 class="font-bold text-gray-800 mb-3">Mitra Ditambahkan:</h3>
        <ul class="list-disc ml-4">
            @foreach(session('mitra_penelitian', []) as $m)
                <li>{{ $m['nama_mitra'] }} - {{ $m['kepakaran'] }}</li>
            @endforeach
        </ul>
    </div>

    <div class="mt-6">
        <h3 class="font-bold text-gray-800 mb-3">Target Luaran Ditambahkan:</h3>
        <ul class="list-disc ml-4">
            @foreach(session('luaran_penelitian', []) as $l)
                <li>{{ $l['luaran_id'] }} - Tahun {{ $l['tahun'] }}</li>
            @endforeach
        </ul>
    </div>

    {{-- BUTTON NEXT STEP --}}
    <div class="flex justify-end mt-8">
        <a href="{{ route('penelitian.step', ['step' => 3]) }}"
            class="px-5 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
            Selanjutnya ➜
        </a>
    </div>

</div>

<script>
    window.currentStep = 1;
</script>