<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('View') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <section class="bg-white dark:bg-gray-900">
                <div class="py-8 px-4 mx-auto max-w-2xl lg:py-16">
                    <h2 class="mb-2 text-xl font-semibold leading-none text-gray-900 md:text-2xl dark:text-white">{{ $karywan->jabatan->jabatan }}</h2>
                    <p class="mb-4 text-xl font-extrabold leading-none text-gray-900 md:text-2xl dark:text-white">{{ $karywan->status->status }}</p>
                    <dl>
                        <dt class="mb-2 font-semibold leading-none text-gray-900 dark:text-white">{{ $karywan['nama'] }} - <span class="text-slate-600 italic">{{ $karywan['email'] }}</span></dt>
                        <dd class="mb-4 font-light text-gray-500 sm:mb-5 dark:text-gray-400">{{ $karywan['profile'] }}</dd>
                        <br>
                        <dd class="mb-4 font-light text-gray-500 sm:mb-5 dark:text-gray-400">{{ $karywan['alamat'] }}</dd>
                        <dd class="mb-4 font-light text-gray-500 sm:mb-5 dark:text-gray-400">{{ $karywan['usia'] }} Tahun</dd>
                    </dl>
                    <dl class="flex items-center space-x-6 gap-3">
                        <div>
                            <dt class="mb-2 font-semibold leading-none text-gray-900 dark:text-white">Masa kontrak</dt>
                            <dd class="mb-4 font-light text-gray-500 sm:mb-5 dark:text-gray-400">{{ $karywan->status->kontrak }}</dd>
                        </div>
                        <div>
                            <dt class="mb-2 font-semibold leading-none text-gray-900 dark:text-white">Gaji</dt>
                            <dd class="mb-4 font-light text-gray-500 sm:mb-5 dark:text-gray-400">Rp. {{ $karywan->jabatan->gaji }}</dd>
                        </div>
                    </dl>
                    <div class="flex items-center space-x-4">
                        <a href="/dashboard" class="text-white inline-flex items-center bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                            <svg class="ml-2 w-4 h-4" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                            Back
                        </a>
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>

