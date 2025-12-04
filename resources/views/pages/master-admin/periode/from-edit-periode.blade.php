@extends('layout.app')

@section('title', 'Form Edit Periode Proposal')

@section('content')

<div class="bg-white dark:bg-white relative shadow-md sm:rounded-lg overflow-hidden p-3">

    @if($errors->any())
        <div style="margin-bottom: 15px;">
            <h4 style="color: #f6ad55; margin-bottom: 5px;">⚠️ Validation Errors:</h4>
            <ul style="background: #2d3748; padding: 15px; border-radius: 3px;">
                @foreach($errors->all() as $error)
                    <li style="color: #f6ad55; margin-bottom: 5px;">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('ubah.periode', $data) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- PERIODE -->
        <div>
            <label class="block mb-2 text-sm font-medium text-gray-900">Periode</label>
            <input type="text" name="periode"
                value="{{ old('periode', $data->periode) }}"
                placeholder="Exp : 2021/2022"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" />
        </div>

        <!-- TAHUN AKADEMIK -->
        <div>
            <label class="block mb-2 text-sm font-medium text-gray-900">Tahun Akademik</label>
            <input type="text" name="tahun_akademik"
                value="{{ old('tahun_akademik', $data ->tahun_akademik) }}"
                placeholder="Exp : 20211"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" />
        </div>

        <!-- TAHUN PELAKSANAAN -->
        <div>
            <label class="block mb-2 text-sm font-medium text-gray-900">Tahun Pelaksanaan</label>
            <input type="number" name="tahun_pelaksanaan"
                value="{{ old('tahun_pelaksanaan', $data  ->tahun_pelaksanaan) }}"
                placeholder="Exp : 2022"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" />
        </div>

        <!-- BATCH -->
        <div>
            <label class="block mb-2 text-sm font-medium text-gray-900">Batch</label>
            <input type="number" name="batch"
                value="{{ old('batch', $data  ->batch) }}"
                placeholder="Exp : 3"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" />
        </div>

        <!-- KETERANGAN -->
        <div>
            <label class="block mb-2 text-sm font-medium text-gray-900">Keterangan</label>
            <textarea name="keterangan" rows="3" 
                placeholder="Tuliskan keterangan"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">{{ old('keterangan', $data->keterangan) }}</textarea>
        </div>

        <!-- TANGGAL PENGAJUAN -->
        <div>
            <label class="block mb-2 text-sm font-medium text-gray-900">Tanggal Pengajuan</label>
            <div class="flex items-center">
                <input name="tgl_pengajuan_start" type="datetime-local"
                    value="{{ old('tgl_pengajuan_start', $data->tgl_pengajuan_start) }}"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" />

                <span class="mx-4 text-gray-500">s/d</span>

                <input name="tgl_pengajuan_end" type="datetime-local"
                    value="{{ old('tgl_pengajuan_end', $data  ->tgl_pengajuan_end) }}"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" />
            </div>
        </div>

        <!-- TANGGAL PENGUMUMAN -->
        <div>
            <label class="block mb-2 text-sm font-medium text-gray-900">Tanggal Pengumuman (disetujui/tidak)</label>
            <input type="datetime-local" name="tgl_pengumuman"
                value="{{ old('tgl_pengumuman', $data ->tgl_pengumuman) }}"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" />
        </div>

        <!-- TANGGAL PELAKSANAAN -->
        <div>
            <label class="block mb-2 text-sm font-medium text-gray-900">Tanggal Pelaksanaan</label>
            <div class="flex items-center">
                <input name="tgl_pelaksanaan_start" type="datetime-local"
                    value="{{ old('tgl_pelaksanaan_start', $data  ->tgl_pelaksanaan_start) }}"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" />

                <span class="mx-4 text-gray-500">s/d</span>

                <input name="tgl_pelaksanaan_end" type="datetime-local"
                    value="{{ old('tgl_pelaksanaan_end', $data->tgl_pelaksanaan_end) }}"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" />
            </div>
        </div>

        <!-- TANGGAL PELAPORAN -->
        <div>
            <label class="block mb-2 text-sm font-medium text-gray-900">Tanggal Pelaporan</label>
            <div class="flex items-center">
                <input name="tgl_pelaporan_start" type="datetime-local"
                    value="{{ old('tgl_pelaporan_start', $data->tgl_pelaporan_start) }}"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" />

                <span class="mx-4 text-gray-500">s/d</span>

                <input name="tgl_pelaporan_end" type="datetime-local"
                    value="{{ old('tgl_pelaporan_end', $data  ->tgl_pelaporan_end) }}"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" />
            </div>
        </div>

        <!-- STATUS -->
        <div>
            <label class="block mb-2 text-sm font-medium text-gray-900">Status</label>
            <select name="status"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                <option value="aktif" {{ $data->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ $data ->status == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </div>

        <!-- BUTTON -->
        <div class="flex gap-3 pt-4">
            <button type="submit"
                class="text-white bg-green-600 hover:bg-green-700 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5">
                Update
            </button>

            <a href="{{ route('view-periode') }}"
                class="text-white bg-blue-500 hover:bg-blue-600 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
