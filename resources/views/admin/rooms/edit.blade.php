<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Kamar: ') . $room->name }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('admin.rooms.update', $room) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <div>
                            <label for="name" class="block font-medium text-sm text-gray-700">Nama Kamar</label>
                            <input type="text" name="name" id="name" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" value="{{ $room->name }}" required>
                        </div>

                        <div>
                            <label for="room_type_id" class="block font-medium text-sm text-gray-700">Tipe Kamar</label>
                            <select name="room_type_id" id="room_type_id" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" required>
                                @foreach ($roomTypes as $type)
                                    <option value="{{ $type->id }}" @selected($room->room_type_id == $type->id)>{{ $type->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="price_per_night" class="block font-medium text-sm text-gray-700">Harga per Malam</label>
                            <input type="number" name="price_per_night" id="price_per_night" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" value="{{ $room->price_per_night }}" required>
                        </div>

                        <div>
                            <label for="description" class="block font-medium text-sm text-gray-700">Deskripsi</label>
                            <textarea name="description" id="description" rows="4" class="block mt-1 w-full rounded-md shadow-sm border-gray-300">{{ $room->description }}</textarea>
                        </div>

                        <div>
                            <label for="image" class="block font-medium text-sm text-gray-700">Gambar Kamar (Kosongkan jika tidak ingin diubah)</label>
                            <input type="file" name="image" id="image" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                            @if($room->image)
                                <div class="mt-2">
                                    <p class="text-sm text-gray-600">Gambar saat ini:</p>
                                    <img src="{{ asset('storage/' . $room->image) }}" alt="{{ $room->name }}" class="w-40 h-auto rounded">
                                </div>
                            @endif
                        </div>

                        <div>
                            <label class="block font-medium text-sm text-gray-700">Fasilitas</label>
                            <div class="mt-2 space-y-2">
                                @foreach ($facilities as $facility)
                                    <label class="inline-flex items-center mr-4">
                                        <input type="checkbox" name="facilities[]" value="{{ $facility->id }}" class="rounded border-gray-300 text-indigo-600 shadow-sm"
                                            @checked(in_array($facility->id, $roomFacilityIds))>
                                        <span class="ml-2 text-sm text-gray-600">{{ $facility->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-md">
                                Update Kamar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>