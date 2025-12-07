@extends('layout.app')

@section('title', 'Data Scopus dan Mitra')

@section('content')
<section class="bg-white dark:bg-white">
    <div class="mx-auto max-w-screen-xl">
        <div class="bg-white dark:bg-white relative shadow-md sm:rounded-lg overflow-hidden">
            <div class="flex flex-col md:flex-row items-center justify-between space-y-3 md:space-y-0 md:space-x-4 p-4">
                <div class="w-full md:w-1/2">
                    <form class="flex items-center gap-3" method="GET" action="{{ route('view-artikel') }}">
                        <label for="simple-search" class="sr-only">Search</label>
                        <div class="relative w-full">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <svg aria-hidden="true" class="w-5 h-5 text-gray-500 dark:text-blue-400 " fill="currentColor" viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <input type="text"  name="search"  value="{{ request('search') }}"  class="bg-gray-50 focus:outline-none  border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full pl-10 p-2 dark:bg-gray-100 dark:border-gray-100 dark:placeholder-gray-400 dark:text-dark dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="Search" required >
                        </div>
                        <button type="submit" class="text-blue-700 hover:text-white border border-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2 text-center me-2 mb-2 dark:border-blue-500 dark:text-blue-500 dark:hover:text-white dark:hover:bg-blue-500 dark:focus:ring-blue-800">Search</button>
                    </form>
                </div>
                 <div class="w-full md:w-auto flex flex-col md:flex-row space-y-2 md:space-y-0 items-stretch md:items-center justify-end md:space-x-3 flex-shrink-0">
                    <div class="flex items-center space-x-3 w-full md:w-auto">
                        <a href="{{ route('create.artikel') }}"  class="w-full md:w-auto flex items-center justify-center py-2 px-4 text-green-700 hover:text-white border border-green-700 hover:bg-green-800 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center me-2 mb-2 dark:border-green-500 dark:text-green-500 dark:hover:text-white dark:hover:bg-green-600 dark:focus:ring-green-800" type="button">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus-icon lucide-plus h-4 w-4 mr-2 text-blue-400"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                            Tambah
                        </a>
                    </div>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-500">
                        <tr>
                            <th scope="col" class="px-4 py-3 bg-[#f4f9ff]">#</th>
                            <th scope="col" class="px-15 py-3 bg-[#f4f9ff]">Sinta</th>
                            <th scope="col" class="px-15 py-3 bg-[#f4f9ff]">Scopus</th>
                            <th scope="col" class="px-4 py-3 bg-[#f4f9ff]">Dibuat</th>
                            <th scope="col" class="flex justify-center  px-15 py-3 bg-[#f4f9ff]">Act</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($data->count() > 0)
                            @foreach ($data as $index => $item)
                            <tr class=" border-b dark:border-gray-300">
                                <th scope="row" class="px-4 py-3 font-medium text-gray-400 whitespace-nowrap dark:text-gray-400"> {{ $data->firstItem() + $index}}</th>
                                <td class="px-15 py-1 dark:text-gray-500 font-semibold">{{ $item->sinta_level }}</td>
                                <td class="px-15 py-1 dark:text-gray-500 font-semibold">{{ $item->scopus_level }}</td>
                                <td class="px-4 py-3 dark:text-gray-500 font-semibold">{{ $item->created_at->translatedFormat('l, d F Y H:i') }}  <span>{{ $item->updated_at->diffForHumans() }}</span></td>
                                <td class="px-4 py-3">
                                    <div class="z-10 w-full bg-white">
                                        <ul class="py-1 text-sm text-gray-700  flex items-center justify-center">
                                            <li>                                            
                                                <x-confrim-modal 
                                                :id="'confirmDelete' . $item"
                                                :action="route('hapus.artikel', $item)"
                                                :message="'Yakin ingin menghapus data ini?'"
                                            />
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        @else
                             <tr>
                                <td colspan="5" class="text-center text-gray-500 py-4">Tidak Ada Data</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            <nav class="flex flex-col md:flex-row justify-between items-start md:items-center space-y-3 md:space-y-0 p-4" aria-label="Table navigation">
                <span class="text-sm font-normal text-gray-500 dark:text-gray-400">
                    Showing
                    <span class="font-semibold text-gray-900 dark:text-gray-500">{{ $info['first'] }}-{{ $info['last'] }}</span>
                    of
                    <span class="font-semibold text-gray-900 dark:text-gray-500">{{ $info['total'] }}</span>
                </span>
                <ul>
                    <li>
                        <span class="bg-white">{{ $data->appends(['search' => request('search')])->links('vendor.pagination.simple-tailwind') }}</span>   
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
 </section>
@endsection
