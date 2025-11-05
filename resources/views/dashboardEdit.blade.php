<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden shadow-xs sm:rounded-lg">
                <!-- Create modal -->
                <div id="createProductModal" tabindex="-1" aria-hidden="true" class="overflow-y-auto overflow-x-hidden items-center justify-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full mx-auto">
                    <div class="relative p-4 w-full max-w-2xl max-h-full">
                        <!-- Modal content -->
                        <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                            <!-- Modal header -->
                            <div class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5 dark:border-gray-600">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Edit Employe</h3>
                                <a href="/dashboard" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-target="createProductModal" data-modal-toggle="createProductModal">
                                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                    <span class="sr-only">Close modal</span>
                                </a>
                            </div>
                            <!-- Modal body -->
                            <form action="/dashboard/{{ $karywan['slug'] }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PATCH')
                                <div class="grid gap-4 mb-4 sm:grid-cols-2">
                                    <div>
                                        <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama</label>
                                        <input type="text" name="nama" value="{{ old('nama') ?? $karywan['nama'] }}" id="name" class="@error('nama') bg-red-300 @enderror bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="Nama pegawai">
                                        @error('nama')
                                            <div class="my-1.5 text-red-500 text-xs">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div>
                                        <label for="email" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Email</label>
                                        <input type="email" name="email" value="{{ old('email') ?? $karywan['email'] }}" id="email" class="@error('email') bg-red-300 @enderror bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="Email pegawai">
                                        @error('email')
                                            <div class="my-1.5 text-red-500 text-xs">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div>
                                        <label for="usia" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Usia</label>
                                        <input type="number" name="usia" value="{{ old('usia') ?? $karywan['usia']}}" id="usia" class="@error('usia') bg-red-300 @enderror bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="Usia pegawai">
                                        @error('usia')
                                            <div class="my-1.5 text-red-500 text-xs">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div>
                                        <label for="alamat" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Alamat</label>
                                        <input type="text" name="alamat" value="{{ old('alamat') ?? $karywan['alamat'] }}" id="alamat" class="@error('alamat') bg-red-300 @enderror bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="Alamat pegawai">
                                        @error('alamat')
                                            <div class="my-1.5 text-red-500 text-xs">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div>
                                        <label for="jabatan" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Jabatan</label>
                                        <select id="jabatan" name="jabatan" class="@error('jabatan') bg-red-300 @enderror bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                            <option value="" selected="">Pilih jabatan</option>
                                            @foreach (App\Models\Jabatan::get() as $jabatan)
                                                <option value="{{ $jabatan['id'] }}" @selected((old('jabatan') ?? $karywan->jabatan->id) == $jabatan['id'])>{{ $jabatan['jabatan'] }}</option>
                                            @endforeach
                                        </select>
                                        @error('jabatan')
                                            <div class="my-1.5 text-red-500 text-xs">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div>
                                        <label for="status" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Status kepegawaian</label>
                                        <select id="status" name="status" class="@error('status') bg-red-300 @enderror bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                            <option value="" selected="">Pilih status kepegawaian</option>
                                            @foreach (App\Models\Status::get() as $status)
                                                <option value="{{ $status['id'] }}" @selected((old('status') ?? $karywan->status->id )== $status['id'])>{{ $status['status'] }}</option>
                                            @endforeach
                                        </select>
                                        @error('status')
                                            <div class="my-1.5 text-red-500 text-xs">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label for="profile" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Profile</label>
                                        <textarea id="profile" name="profile" rows="4" class="@error('profile') bg-red-300 @enderror block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="Tulis tentang karyawan">{{ old('profile') ?? $karywan['profile'] }}</textarea>
                                        @error('profile')
                                            <div class="my-1.5 text-red-500 text-xs">{{ $message }}</div>
                                        @enderror
                                    </div>                         
                                </div>
                                <div class="flex items-center justify-center w-full mb-4">
                                    <label for="dropzone-file" class="flex flex-col items-center justify-center w-full h-64 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 dark:hover:bg-gray-800 dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500 dark:hover:bg-gray-600">
                                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                            <svg class="w-8 h-8 mb-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2"/>
                                            </svg>
                                            <p class="mb-2 text-sm text-gray-500 dark:text-gray-400"><span class="font-semibold">Click to upload</span> or drag and drop</p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">SVG, PNG, JPG or GIF (MAX. 800x400px)</p>
                                        </div>
                                        <input name="avatar" id="dropzone-file" type="file" />
                                    </label>
                                </div>
                                @error('avatar')
                                        <div class="my-1.5 text-red-500 text-xs">{{ $message }}</div>
                                    @enderror
                                <button type="submit" class="text-white inline-flex items-center bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                                    <svg class="mr-1 -ml-1 w-6 h-6" fill="currentColor" viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
                                    </svg>
                                    Add new employe
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

