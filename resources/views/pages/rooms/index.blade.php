<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h2 class="text-2xl font-bold mb-6 text-center">Kamar Tersedia</h2>

                    @if($rooms->isEmpty())
                        <p class="text-center text-gray-500">Saat ini belum ada kamar yang tersedia.</p>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                            @foreach ($rooms as $room)
                                <div class="border rounded-lg overflow-hidden shadow-lg">
                                    
                                    @if($room->image)
                                        <img src="{{ asset('storage/' . $room->image) }}" alt="{{ $room->name }}" class="w-full h-48 object-cover">
                                    @else
                                        <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                                            <span class="text-gray-500">Gambar Tidak Tersedia</span>
                                        </div>
                                    @endif

                                    <div class="p-4">
                                        <h3 class="font-bold text-lg">{{ $room->name }}</h3>
                                        <p class="text-sm text-gray-600 mb-2">{{ $room->roomType->name }}</p>
                                        
                                        <div class="my-3">
                                            @foreach($room->facilities->take(3) as $facility)
                                                <span class="text-xs bg-gray-200 text-gray-800 px-2 py-1 rounded-full mr-1">{{ $facility->name }}</span>
                                            @endforeach
                                        </div>

                                        <div class="flex justify-between items-center mt-4">
                                            <span class="text-lg font-semibold text-indigo-600">
                                                Rp {{ number_format($room->price_per_night, 0, ',', '.') }}/malam
                                            </span>
                                            <a href="{{ route('rooms.show', $room) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-md text-sm">
                                                Lihat Detail
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>