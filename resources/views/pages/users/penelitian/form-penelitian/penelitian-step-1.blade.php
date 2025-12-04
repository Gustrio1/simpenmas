<form id="form-step-1" action="{{ route('penelitian.step1.save', ['step' => 1]) }}" method="POST">
    @csrf

    <div class="bg-white rounded-xl p-6 shadow-sm mt-10">

        <div class="flex justify-between items-center mb-6">
            <h2 class="text-gray-800 text-base font-semibold">Usulan Penelitian</h2>

            <select name="periode_id" id="periode_id"
                class="step-input text-gray-600 text-sm font-medium"
                required>
                <option value="">-- Pilih Periode --</option>
                @foreach ($periode as $item)
                    <option value="{{ $item->id }}">{{ $item->periode }}</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- Judul Penelitian --}}
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900">
                    Judul Penelitian
                </label>
                <input type="text" name="judul_penelitian"
                    value="{{ session('penelitian.judul_penelitian') }}"
                    class="step-input bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-3"
                    placeholder="Masukkan judul penelitian..."
                    required>
            </div>

            {{-- Skema Penelitian --}}
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900">
                    Skema Penelitian
                </label>
                <select name="pengajuan_id" id="pengajuan_id"
                    class="step-input bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-3"
                    required>
                    <option value="">-- Pilih Pengajuan -- </option>
                    @foreach ($pengajuan as $item)
                        <option value="{{ $item->id }}"
                            {{ session('penelitian.pengajuan_id') == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_jenis }}
                        </option>
                    @endforeach
                </select>
            </div>

        </div>

        <div class="mt-6 flex justify-end">
            <button type="submit"
                class="text-white bg-blue-600 hover:bg-blue-700 font-medium rounded-lg text-sm px-6 py-3 flex items-center gap-2">
                Lanjutkan
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </button>
        </div>

    </div>
</form>

<script>
    window.currentStep = 1;
</script>
