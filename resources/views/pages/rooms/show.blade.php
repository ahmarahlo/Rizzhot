<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="grid grid-cols-1 md:grid-cols-2">
                    <!-- Bagian Gambar Kamar -->
                    <div class="bg-cover bg-center h-64 md:h-full" style="background-image: url('{{ $room->image ? asset('storage/' . $room->image) : 'https://placehold.co/600x400/e2e8f0/e2e8f0/png?text=Gambar' }}');">
                        {{-- Gambar diatur sebagai background untuk layout yang lebih baik --}}
                    </div>

                    <!-- Bagian Detail dan Booking -->
                    <div class="p-8 flex flex-col">
                        <h2 class="text-3xl font-bold text-gray-800">{{ $room->name }}</h2>
                        <p class="text-lg text-gray-600 mt-1">{{ $room->roomType->name }}</p>

                        <p class="text-2xl font-semibold text-indigo-600 my-4">
                            Rp {{ number_format($room->price_per_night, 0, ',', '.') }}<span class="text-base font-normal text-gray-500">/malam</span>
                        </p>

                        <div class="mt-4">
                            <h4 class="font-semibold text-gray-700">Deskripsi</h4>
                            <p class="text-gray-600 mt-2 text-sm leading-relaxed">{{ $room->description ?? 'Tidak ada deskripsi.' }}</p>
                        </div>

                        <div class="mt-6">
                            <h4 class="font-semibold text-gray-700">Fasilitas</h4>
                            <div class="flex flex-wrap gap-2 mt-2">
                                @forelse($room->facilities as $facility)
                                    <span class="text-sm bg-gray-200 text-gray-800 px-3 py-1 rounded-full">{{ $facility->name }}</span>
                                @empty
                                    <p class="text-sm text-gray-500">Tidak ada fasilitas khusus.</p>
                                @endforelse
                            </div>
                        </div>

                        <!-- Form Booking -->
                        <div class="mt-auto pt-6">
                            
                            {{-- =============================================================== --}}
                            {{-- BAGIAN KUNCI UNTUK MENAMPILKAN SEMUA PERINGATAN/ERROR --}}
                            {{-- =============================================================== --}}
                            @if ($errors->any())
                                <div class="mb-4 bg-red-50 border-l-4 border-red-400 p-4">
                                    <div class="flex">
                                        <div class="flex-shrink-0">
                                            <svg class="h-5 w-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" /></svg>
                                        </div>
                                        <div class="ml-3">
                                            <h3 class="text-sm font-medium text-red-800">Terdapat {{ $errors->count() }} kesalahan:</h3>
                                            <div class="mt-2 text-sm text-red-700">
                                                <ul role="list" class="list-disc pl-5 space-y-1">
                                                    @foreach ($errors->all() as $error)
                                                        <li>{{ $error }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            {{-- =============================================================== --}}
                            {{-- AKHIR DARI BAGIAN PERINGATAN/ERROR --}}
                            {{-- =============================================================== --}}

                            <h3 class="text-xl font-bold mb-4">Pesan Kamar Ini</h3>
                             @auth
                                <form action="{{ route('bookings.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="room_id" value="{{ $room->id }}">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label for="check_in_date" class="block text-sm font-medium text-gray-700">Check-in</label>
                                            <input type="date" name="check_in_date" id="check_in_date" value="{{ old('check_in_date') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                        </div>
                                        <div>
                                            <label for="check_out_date" class="block text-sm font-medium text-gray-700">Check-out</label>
                                            <input type="date" name="check_out_date" id="check_out_date" value="{{ old('check_out_date') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                        </div>
                                    </div>
                                    <button type="submit" class="mt-4 w-full bg-indigo-600 hover:bg-indigo-800 text-white font-bold py-3 px-4 rounded-md transition duration-300">
                                        Booking Sekarang
                                    </button>
                                </form>
                            @else
                                <div class="border-l-4 border-yellow-400 bg-yellow-50 p-4">
                                    <p class="text-sm text-yellow-700">
                                        <a href="{{ route('login') }}" class="font-medium underline hover:text-yellow-600">Login</a> atau <a href="{{ route('register') }}" class="font-medium underline hover:text-yellow-600">Register</a> untuk melakukan pemesanan.
                                    </p>
                                </div>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
