<form action="{{ route('penelitian.step4.save', ['step'=> 4]) }}" method="POST">
    @csrf
    
    <div class="bg-white rounded-xl p-6 shadow-sm mt-10">
        <h2 class="text-gray-800 text-base font-semibold mb-6">Data Mitra Kolaborasi</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- Jenis Mitra -->
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900">Jenis Mitra</label>
                <input type="text" name="mitra"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg w-full p-3"
                    value="{{ session('step3.mitra') }}"
                    placeholder="Contoh: Industri / Perguruan Tinggi"
                    required>
            </div>

            <!-- Nama Mitra -->
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900">Nama Mitra</label>
                <input type="text" name="nama_mitra"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg w-full p-3"
                    value="{{ session('step3.nama_mitra') }}"
                    placeholder="Masukkan nama lembaga mitra"
                    required>
            </div>

        </div>

        <div class="mt-6">
            <label class="block mb-2 text-sm font-medium text-gray-900">Kepakaran / Kontribusi</label>
            <textarea name="kepakaran" rows="3"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg w-full p-3"
                required>{{ session('step3.kepakaran') }}</textarea>
        </div>

        <div class="mt-6 flex justify-between">
            <!-- Kembali -->
            <a href="{{ route('penelitian.step', ['step' => 2]) }}"
                class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-3 rounded-lg text-sm font-medium">
                Kembali
            </a>

            <!-- Lanjutkan -->
            <button type="submit"
                class="text-white bg-blue-600 hover:bg-blue-700 font-medium rounded-lg text-sm px-6 py-3">
                Lanjutkan →
            </button>
        </div>
    </div>
</form>

<script>
    window.currentStep = 4;
</script>
