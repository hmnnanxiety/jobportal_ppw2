<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Lowongan Kerja
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('jobs.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-gray-700">Judul Pekerjaan</label>
                            <input type="text" name="title" required class="w-full border px-3 py-2 rounded">
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700">Perusahaan</label>
                            <input type="text" name="company" required class="w-full border px-3 py-2 rounded">
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700">Lokasi</label>
                            <input type="text" name="location" required class="w-full border px-3 py-2 rounded">
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700">Deskripsi</label>
                            <textarea name="description" required class="w-full border px-3 py-2 rounded" rows="4"></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700">Gaji (Opsional)</label>
                            <input type="number" name="salary" class="w-full border px-3 py-2 rounded">
                        </div>

                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">
                            Simpan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>