<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Daftar Lowongan Kerja
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-black px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(auth()->check() && auth()->user()->role === 'admin')
                <div class="mb-4 flex gap-2">

                    {{-- Tambah Lowongan --}}
                    <a href="{{ route('jobs.create') }}" 
                    class="bg-blue-500 text-white px-4 py-2 rounded">
                        Tambah Lowongan
                    </a>

                    {{-- Download Template Excel --}}
                    <a href="{{ route('jobs.template') }}" 
                    class="bg-gray-500 text-white px-4 py-2 rounded">
                        Download Template Import
                    </a>
                </div>

                {{-- FORM IMPORT EXCEL --}}
                <div class="mb-4 bg-gray-50 p-4 rounded">
                    <h3 class="font-semibold mb-2">Import Lowongan dari Excel</h3>

                    <form action="{{ route('jobs.import') }}" 
                        method="POST" enctype="multipart/form-data" 
                        class="flex gap-2 items-center">
                        @csrf

                        <input type="file" name="file" 
                            accept=".xlsx,.xls" required 
                            class="border p-2 rounded">

                        <button type="submit" 
                                class="bg-purple-500 text-white px-4 py-2 rounded hover:bg-purple-600">
                            Import Excel
                        </button>
                    </form>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @foreach($jobs as $job)
                        <div class="border-b pb-4 mb-4">
                            <h3 class="text-lg font-bold">
                                <a href="{{ route('jobs.show', $job->id) }}" 
                                class="text-blue-600 hover:text-blue-800">
                                    {{ $job->title }}
                                </a>
                            </h3>
                            <p class="text-gray-600">{{ $job->company }} - {{ $job->location }}</p>
                            <p class="text-gray-800 mt-2">{{ $job->description }}</p>

                            @if($job->salary)
                                <p class="text-green-600 font-semibold">Gaji: Rp {{ number_format($job->salary) }}</p>
                            @endif

                            {{-- TOMBOL EDIT & DELETE HANYA ADMIN --}}
                            @if(Auth::user()->role === 'admin')
                                <div class="flex gap-2 mt-3">

                                    {{-- EDIT --}}
                                    <a href="{{ route('jobs.edit', $job->id) }}" 
                                    class="bg-yellow-500 text-black px-3 py-1 rounded hover:bg-yellow-600">
                                        Edit
                                    </a>

                                    {{-- EXPORT PELAMAR PER-LOWONGAN (No. 7) --}}
                                    <a href="{{ route('applications.export', $job->id) }}" 
                                    class="bg-green-500 text-black px-3 py-1 rounded hover:bg-green-600">
                                        Export Pelamar
                                    </a>

                                    {{-- DELETE --}}
                                    <form action="{{ route('jobs.destroy', $job->id) }}" 
                                        method="POST" 
                                        onsubmit="return confirm('Yakin hapus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="bg-red-500 text-black px-3 py-1 rounded hover:bg-red-600">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            @endif


                            {{-- FORM APPLY HANYA USER BIASA --}}
                            @if(Auth::user()->role !== 'admin')
                                <form action="{{ route('apply.store', $job) }}" method="POST" enctype="multipart/form-data" class="mt-3">
                                    @csrf
                                    <input type="file" name="cv" accept=".pdf" required class="mb-2">
                                    <button type="submit" class="bg-green-500 text-black px-4 py-2 rounded">
                                        Lamar Sekarang
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>