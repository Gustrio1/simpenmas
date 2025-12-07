<aside
      class="fixed top-0 left-0 z-50 w-64 h-screen    transition-transform -translate-x-full bg-white  md:translate-x-0 dark:border-gray-700"
      aria-label="Sidenav"
      id="drawer-navigation"
    >
      <div class="overflow-y-auto py-5 px-2 h-full bg-white  rounded-lg ">
        <div class="mb-7 flex items-center justify-center">
            <a href="https://flowbite.com" class="flex items-center  mr-4">
                <img
                  src="{{ asset('storage/logoUmgo.png') }}"
                  class="mr-2 w-8 w-8 mb-1"
                  alt="Flowbite Logo"
                />
                <span class="font-inter text-[17px] font-medium text-gray-700 tracking-[0.1px]" style=" font-family: 'Inter', sans-serif;">SIMPENMAS</span>
              </a>
        </div>
        @if(Auth::user()->role === 'Admin')
        <ul class="space-y-2">
          <li>
            <a
              href="{{ route('dashboard-admin') }}"
              class="flex items-center p-2 text-base font-medium text-gray-800 rounded-lg dark:text-gray-600 hover:bg-white dark:hover:bg-[#8c52ff] group"
            >
              <svg
                aria-hidden="true"
                class="w-6 h-6 text-gray-500 transition duration-75 dark:text-gray-450 group-hover:text-gray-300 dark:group-hover:text-white"
                fill="currentColor"
                viewBox="0 0 20 20"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path d="M2 10a8 8 0 018-8v8h8a8 8 0 11-16 0z"></path>
                <path d="M12 2.252A8.014 8.014 0 0117.748 8H12V2.252z"></path>
              </svg>
              <span class="ml-3 dark:group-hover:text-white dark:text-gray-450">Dashboard</span>
            </a>
          </li>
          <li>
            <a
              href="{{ route('view-periode') }}"               
              class="flex items-center p-2 w-full text-base font-medium text-gray-800 rounded-lg transition duration-75   group hover:bg-gray-600 dark:text-gray-600 dark:hover:bg-[#8c52ff]"
            >
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-users-round-icon lucide-users-round dark:text-gray-450 group-hover:text-gray-300 dark:group-hover:text-white   "><path d="M18 21a8 8 0 0 0-16 0"/><circle cx="10" cy="8" r="5"/><path d="M22 20c0-3.37-2-6.5-4-8a5 5 0 0 0-.45-8.3"/></svg>
              <span class="flex-1 ml-3 text-left whitespace-nowrap dark:group-hover:text-white dark:text-gray-450"
                >Pengajuan Proposal</span
              >
            </a>
          </li>
           <li>
            <button
              type="button"
              class="flex items-center p-2 w-full text-base font-medium text-gray-800 rounded-lg transition duration-75   group hover:bg-gray-600 dark:text-gray-600 dark:hover:bg-[#8c52ff]"
              aria-controls="dropdown-pages"
              data-collapse-toggle="dropdown-pages"
            >
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-users-round-icon lucide-users-round dark:text-gray-450 group-hover:text-gray-300 dark:group-hover:text-white   "><path d="M18 21a8 8 0 0 0-16 0"/><circle cx="10" cy="8" r="5"/><path d="M22 20c0-3.37-2-6.5-4-8a5 5 0 0 0-.45-8.3"/></svg>
              <span class="flex-1 ml-3 text-left whitespace-nowrap dark:group-hover:text-white dark:text-gray-450"
                >User Managemen</span
              >
              <svg
                aria-hidden="true"
                class="w-6 h-6 dark:group-hover:text-white dark:text-gray-450"
                fill="currentColor"
                viewBox="0 0 20 20"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  fill-rule="evenodd"
                  d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                  clip-rule="evenodd"
                ></path>
              </svg>
            </button>
            <ul id="dropdown-pages" class="hidden py-2 space-y-2 bg-[#f4f9ff] rounded-b-lg ">
              <li>
                <a
                  href="{{ route('dosen-view') }}"
                  class="flex items-center p-2 pl-11 w-full text-base font-medium rounded-lg transition duration-75 text-gray-600  dark:hover:bg-blue-400 dark:hover:text-white"
                  >Data Dosen</a
                >
              </li>
              <li>
                <a
                  href="{{ route('users-view') }}"
                  class="flex items-center p-2 pl-11 w-full text-base font-medium rounded-lg transition duration-75 text-gray-600  dark:hover:bg-blue-400 dark:hover:text-white"
                  >Data Admin/Opt</a
                >
              </li>
              <li>
                <a
                  href=""
                  class="flex items-center p-2 pl-11 w-full text-base font-medium rounded-lg transition duration-75 text-gray-600  dark:hover:bg-blue-400 dark:hover:text-white"
                  >Data Role</a
                >
              </li>
            </ul>
          </li>
          <li>
            <button
              type="button"
              class="flex items-center p-2 w-full text-base font-medium text-gray-800 rounded-lg transition duration-75   group hover:bg-gray-600 dark:text-gray-600 dark:hover:bg-[#8c52ff]"
              aria-controls="dropdown-sales"
              data-collapse-toggle="dropdown-sales"
            >
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-layout-dashboard-icon lucide-layout-dashboard dark:text-gray-450 group-hover:text-gray-300 dark:group-hover:text-white   "><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
              <span class="flex-1 ml-3 text-left whitespace-nowrap text-left whitespace-nowrap dark:group-hover:text-white dark:text-gray-450"
                >Master Data</span
              >
              <svg
                aria-hidden="true"
                class="w-6 h-6 dark:text-gray-450 group-hover:text-gray-300 dark:group-hover:text-white  "
                fill="currentColor"
                viewBox="0 0 20 20"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  fill-rule="evenodd"
                  d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                  clip-rule="evenodd"
                ></path>
              </svg>
            </button>
            <ul id="dropdown-sales" class="hidden py-2 space-y-2 bg-[#f4f9ff] rounded-b-lg ">
              <li>
                <a
                  href="{{ route('view-fakultas') }}"
                  class="flex items-center p-2 pl-11 w-full text-base font-medium rounded-lg transition duration-75 text-gray-600  dark:hover:bg-blue-400 dark:hover:text-white"
                  >Fakultas</a>
                
              </li>
              <li>
                <a
                  href="{{ route('view-prodi') }}"
                  class="flex items-center p-2 pl-11 w-full text-base font-medium rounded-lg transition duration-75 text-gray-600  dark:hover:bg-blue-400 dark:hover:text-white"
                  >Prodi</a
                >
              </li>
              <li>
                <a
                  href="{{ route('view-pengajuan') }}"
                  class="flex items-center p-2 pl-11 w-full text-base font-medium rounded-lg transition duration-75 text-gray-600  dark:hover:bg-blue-400 dark:hover:text-white"
                  >Jenis Pengajuan</a
                >
              </li>
              <li>
                <a
                  href="{{ route('view-luaran') }}"
                  class="flex items-center p-2 pl-11 w-full text-base font-medium rounded-lg transition duration-75 text-gray-600  dark:hover:bg-blue-400 dark:hover:text-white"
                  >Jenis Luaran</a
                >
              </li>
              <li>
                <a
                  href="{{ route('view-artikel') }}"
                  class="flex items-center p-2 pl-11 w-full text-base font-medium rounded-lg transition duration-75 text-gray-600  dark:hover:bg-blue-400 dark:hover:text-white"
                  >Data Scopus dan Sinta</a
                >
              </li>
              <li>
                <a
                  href="{{ route('view-mitra') }}"
                  class="flex items-center p-2 pl-11 w-full text-base font-medium rounded-lg transition duration-75 text-gray-600  dark:hover:bg-blue-400 dark:hover:text-white"
                  >Jenis Mitra</a
                >
              </li>
              <li>
                <a
                  href="{{ route('view-biayakel') }}"
                  class="flex items-center p-2 pl-11 w-full text-base font-medium rounded-lg transition duration-75 text-gray-600  dark:hover:bg-blue-400 dark:hover:text-white"
                  >Biaya Kelompok</a
                >
              </li>
              <li>
                <a
                  href="{{ route('view-biayakom') }}"
                  class="flex items-center p-2 pl-11 w-full text-base font-medium rounded-lg transition duration-75 text-gray-600  dark:hover:bg-blue-400 dark:hover:text-white"
                  >Biaya Komponen</a
                >
              </li>
            </ul>
          </li>
          <li>
            <a
              href="#"
              class="flex items-center p-2 text-base font-medium text-gray-800 rounded-lg dark:text-gray-700 hover:bg-gray-300 dark:hover:bg-gray-300 group"
            >
              <svg
                aria-hidden="true"
                class="flex-shrink-0 w-6 h-6 text-gray-500 transition duration-75 dark:text-gray-700 group-hover:text-gray-900 dark:group-hover:text-white"
                fill="currentColor"
                viewBox="0 0 20 20"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  d="M8.707 7.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l2-2a1 1 0 00-1.414-1.414L11 7.586V3a1 1 0 10-2 0v4.586l-.293-.293z"
                ></path>
                <path
                  d="M3 5a2 2 0 012-2h1a1 1 0 010 2H5v7h2l1 2h4l1-2h2V5h-1a1 1 0 110-2h1a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V5z"
                ></path>
              </svg>
              <span class="flex-1 ml-3 whitespace-nowrap">Messages</span>
              <span
                class="inline-flex justify-center items-center w-5 h-5 text-xs font-semibold rounded-full text-primary-800 bg-primary-100 dark:bg-primary-200 dark:text-primary-800"
              >
                4
              </span>
            </a>
          </li>
          <li>
            <button
              type="button"
              class="flex items-center p-2 w-full text-base font-medium text-gray-800 rounded-lg transition duration-75 group hover:bg-gray-700 dark:text-gray-700 dark:hover:bg-gray-300"
              aria-controls="dropdown-authentication"
              data-collapse-toggle="dropdown-authentication"
            >
              <svg
                aria-hidden="true"
                class="flex-shrink-0 w-6 h-6 text-gray-500 transition duration-75 group-hover:text-gray-900 dark:text-gray-700 dark:group-hover:text-white"
                fill="currentColor"
                viewBox="0 0 20 20"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  fill-rule="evenodd"
                  d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z"
                  clip-rule="evenodd"
                ></path>
              </svg>
              <span class="flex-1 ml-3 text-left whitespace-nowrap"
                >Authentication</span
              >
              <svg
                aria-hidden="true"
                class="w-6 h-6"
                fill="currentColor"
                viewBox="0 0 20 20"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  fill-rule="evenodd"
                  d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                  clip-rule="evenodd"
                ></path>
              </svg>
            </button>
            <ul id="dropdown-authentication" class="hidden py-2 space-y-2">
              <li>
                <a
                  href="#"
                  class="flex items-center p-2 pl-11 w-full text-base font-medium text-gray-900 rounded-lg transition duration-75 group hover:bg-gray-100 dark:text-white dark:hover:bg-gray-700"
                  >Sign In</a
                >
              </li>
              <li>
                <a
                  href="#"
                  class="flex items-center p-2 pl-11 w-full text-base font-medium text-gray-900 rounded-lg transition duration-75 group hover:bg-gray-100 dark:text-white dark:hover:bg-gray-700"
                  >Sign Up</a
                >
              </li>
              <li>
                <a
                  href="#"
                  class="flex items-center p-2 pl-11 w-full text-base font-medium text-gray-900 rounded-lg transition duration-75 group hover:bg-gray-100 dark:text-white dark:hover:bg-gray-700"
                  >Forgot Password</a
                >
              </li>
            </ul>
          </li>
        </ul>
        @endif

        @if (Auth::user()->role === 'Dosen')
          <ul class="space-y-2">
              <li>
                  <div class="flex flex-col items-center text-center px-6 mb-10">
                    @if (auth()->user()->profile_photo_url)
                        <img src="{{ auth()->user()->profile_photo_url }}"
                            class="w-16 h-16 rounded-full border-4 border-cyan-200 object-cover">
                    @else
                        <div class="w-16 h-16 rounded-full border-4 border-cyan-200 flex items-center justify-center bg-gray-100">
                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#666666" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user-round-icon lucide-user-round"><circle cx="12" cy="6" r="5"/><path d="M20 21a8 8 0 0 0-16 0"/></svg>
                        </div>
                    @endif
                      <p class="mt-3 text-sm font-semibold">
                        {{ auth()->user()->dosen->nama_lengkap ?? 'User' }}
                      </p>

                      <p class="text-xs text-gray-500">
                        {{ auth()->user()->dosen->nidn ?? 'email@example.com' }}
                      </p>
                  </div>

               <a href="{{ route('biodata-view') }}"
                    class="flex items-center gap-2 px-5 py-2.5 rounded-lg text-gray-600  hover:bg-gray-400 hover:text-white  transition-all duration-200  ">
                    <!-- Ikon Save -->
                     <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#666666" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-id-card-icon lucide-id-card"><path d="M16 10h2"/><path d="M16 14h2"/><path d="M6.17 15a3 3 0 0 1 5.66 0"/><circle cx="9" cy="11" r="2"/><rect x="2" y="5" width="20" height="14" rx="2"/></svg>
                      <span>Biodata Dosen</span>
                  </a>
               <a href="{{ route('penelitian.step', 1) }}"
                    class="flex items-center gap-2 px-5 py-2.5 rounded-lg text-gray-600  hover:bg-gray-400 hover:text-white  transition-all duration-200  ">
                    <!-- Ikon Save -->
                     <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#666666" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-id-card-icon lucide-id-card"><path d="M16 10h2"/><path d="M16 14h2"/><path d="M6.17 15a3 3 0 0 1 5.66 0"/><circle cx="9" cy="11" r="2"/><rect x="2" y="5" width="20" height="14" rx="2"/></svg>
                      <span>Penelitian</span>
                </a>
            </li>
          </ul>
        @endif
        <ul class="space-y-2">
          <form action="{{ route('auth.logout') }}" method="POST">
            @csrf
            <button type="submit" class="flex items-center gap-2 px-5 py-2.5 rounded-lg text-gray-600  hover:bg-gray-400 hover:text-white  transition-all duration-200">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#666666" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-logout-icon lucide-logout"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/>s
                <span>Logout</span>
              </svg>
            </button>
          </form>
        </ul>
      </div>
</aside>