@extends('layout.app')

@section('title', '')

@section('content')

@php
    // Jumlah total step harus sesuai dengan jumlah elemen dalam $stepTitles
    $totalSteps = 5;

    $stepTitles = [
        1 => 'Identitas Usulan',
        2 => 'Substansi Penelitian',
        3 => 'Rab',
        4 => 'Dokumen Pendukung',
        5 => 'Konfirmasi & Submit'
    ];
@endphp

{{-- Stepper --}}
<div class="flex flex-col items-center mb-10">

    <div class="flex items-center justify-center mt-5 space-x-1">

        @for ($i = 1; $i <= $totalSteps; $i++)
            <div class="flex flex-col items-center">

                {{-- Circle --}}
                <div id="stepCircle{{ $i }}"
                    class="flex justify-center items-center h-12 w-12 rounded-full font-bold transition-all duration-300
                    @if($step > $i)
                        bg-green-500 text-white border-4 border-green-500
                    @elseif($step == $i)
                        bg-white text-blue-600 border-4 border-blue-500 shadow-md
                    @else
                        bg-gray-300 text-gray-600
                    @endif">

                    @if ($step > $i)
                        ✓
                    @elseif ($step == $i)
                        <span class="progress-text text-xs">0%</span>
                    @else
                        {{ $i }}
                    @endif
                </div>

                {{-- Label --}}
                <span class="mt-2 text-xs text-center font-semibold
                    {{ $step == $i ? 'text-blue-600' : 'text-gray-600' }}">
                    {{ $stepTitles[$i] ?? 'Step ' . $i }}
                </span>

            </div>

            {{-- Line --}}
            @if ($i < $totalSteps)
                <div class="w-20 h-[3px] mt-3 mb-5 rounded-full transition-all duration-300
                    {{ $step > $i ? 'bg-green-500' : 'bg-gray-300' }}">
                </div>
            @endif
        @endfor

    </div>
</div>

{{-- Dynamic Content --}}
@if ($step == 1)
    @include('pages.users.penelitian.form-penelitian.penelitian-step-1')
@elseif ($step == 2)
    @include('pages.users.penelitian.form-penelitian.penelitian-step-2')
@elseif ($step == 3)
    @include('pages.users.penelitian.form-penelitian.penelitian-step-3')
@elseif ($step == 4)
    @include('pages.users.penelitian.form-penelitian.penelitian-step-4')
@elseif ($step == 5)
    @include('pages.users.penelitian.form-penelitian.penelitian-step-5')
@endif

@endsection

{{-- Load Progress Script --}}
@vite(['resources/js/step-progress.js'])
