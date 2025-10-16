<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Tipe Kamar Baru') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{-- PERUBAHAN UTAMA ADA DI SINI --}}

                    {{-- 1. Action route diubah ke .store --}}
                    <form action="{{ route('admin.room-types.store') }}" method="POST">
                        @csrf
                        {{-- 2. @method('PUT') dihapus karena ini untuk membuat baru (POST) --}}
                        
                        <div>
                            <label for="name" class="block font-medium text-sm text-gray-700">Nama Tipe Kamar</label>
                            {{-- 3. Atribut value="" dihapus agar input kosong --}}
                            <input type="text" name="name" id="name" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" required autofocus>
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-md">
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>