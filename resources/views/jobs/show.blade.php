<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Lowongan
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    <!-- Judul Lowongan -->
                    <h1 class="text-3xl font-bold mb-4 text-gray-800">
                        {{ $job->title }}
                    </h1>

                    <!-- Info Perusahaan -->
                    <div class="bg-gray-50 p-4 rounded-lg mb-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-gray-600 font-semibold">Perusahaan:</p>
                                <p class="text-gray-800">{{ $job->company }}</p>
                            </div>

                            <div>
                                <p class="text-gray-600 font-semibold">Lokasi:</p>
                                <p class="text-gray-800">{{ $job->location }}</p>
                            </div>

                            @if($job->salary)
                            <div>
                                <p class="text-gray-600 font-semibold">Gaji:</p>
                                <p class="text-gray-800">
                                    Rp {{ number_format($job->salary, 0, ',', '.') }}
                                </p>
                            </div>
                            @endif

                            <div>
                                <p class="text-gray-600 font-semibold">Diposting:</p>
                                <p class="text-gray-800">
                                    {{ $job->created_at->format('d M Y') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    <div class="mb-6">
                        <h2 class="text-xl font-semibold mb-3 text-gray-800">Deskripsi Pekerjaan</h2>
                        <p class="text-gray-700 leading-relaxed whitespace-pre-line">
                            {{ $job->description }}
                        </p>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="flex gap-3">

                        {{-- USER BIASA BISA MELAMAR --}}
                        @auth
                            @if(Auth::user()->role !== 'admin')
                                <form action="{{ route('apply.store', $job) }}" method="POST" 
                                      enctype="multipart/form-data">
                                    @csrf

                                    <label class="block mb-2 font-semibold">Upload CV (PDF)</label>
                                    <input type="file" name="cv" accept=".pdf" required class="mb-2">

                                    <button type="submit" 
                                            class="bg-green-500 text-black px-6 py-3 rounded-lg hover:bg-green-600 font-semibold">
                                        Lamar Sekarang
                                    </button>
                                </form>
                            @endif

                            {{-- ADMIN TIDAK MELAMAR --}}
                        @else
                            <a href="{{ route('login') }}" 
                               class="bg-blue-500 text-black px-6 py-3 rounded-lg hover:bg-blue-600 font-semibold">
                                Login untuk Melamar
                            </a>
                        @endauth

                        <a href="{{ route('jobs.index') }}" 
                           class="bg-gray-500 text-black px-6 py-3 rounded-lg hover:bg-gray-600 font-semibold">
                            Kembali
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>