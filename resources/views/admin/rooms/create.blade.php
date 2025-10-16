<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Kamar Baru') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('admin.rooms.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div>
                            <label for="name" class="block font-medium text-sm text-gray-700">Nama Kamar (Contoh: Kamar 101, Kamar Mawar)</label>
                            <input type="text" name="name" id="name" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" required>
                        </div>

                        <div>
                            <label for="room_type_id" class="block font-medium text-sm text-gray-700">Tipe Kamar</label>
                            <select name="room_type_id" id="room_type_id" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" required>
                                <option value="">Pilih Tipe Kamar</option>
                                @foreach ($roomTypes as $type)
                                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="price_per_night" class="block font-medium text-sm text-gray-700">Harga per Malam</label>
                            <input type="number" name="price_per_night" id="price_per_night" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" required>
                        </div>

                        <div>
                            <label for="description" class="block font-medium text-sm text-gray-700">Deskripsi</label>
                            <textarea name="description" id="description" rows="4" class="block mt-1 w-full rounded-md shadow-sm border-gray-300"></textarea>
                        </div>

                        <div>
                            <label for="image" class="block font-medium text-sm text-gray-700">Gambar Kamar</label>
                            <input type="file" name="image" id="image" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div>
                            <label class="block font-medium text-sm text-gray-700">Fasilitas</label>
                            <div class="mt-2 space-y-2">
                                @foreach ($facilities as $facility)
                                    <label class="inline-flex items-center mr-4">
                                        <input type="checkbox" name="facilities[]" value="{{ $facility->id }}" class="rounded border-gray-300 text-indigo-600 shadow-sm">
                                        <span class="ml-2 text-sm text-gray-600">{{ $facility->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-md">
                                Simpan Kamar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>