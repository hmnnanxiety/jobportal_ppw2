<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Daftar Pelamar
        </h2>
    </x-slot>

    <div class="mb-4">
        <a href="{{ route('applications.export') }}" class="bg-green-500 text-black px-4 py-2 rounded">
            Export ke Excel
        </a>
    </div>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <table class="w-full border">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border px-4 py-2">Nama</th>
                                <th class="border px-4 py-2">Email</th>
                                <th class="border px-4 py-2">Posisi</th>
                                <th class="border px-4 py-2">CV</th>
                                <th class="border px-4 py-2">Status</th>
                                <th class="border px-4 py-2">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($applications as $app)
                            <tr>
                                <td class="px-4 py-2 border">{{ $app->id }}</td>
                                <td class="px-4 py-2 border">{{ $app->user->name }}</td>
                                <td class="px-4 py-2 border">{{ $app->job->title }}</td>
                                <td class="px-4 py-2 border">
                                    <a href="{{ asset('storage/cv/' . $app->cv) }}" 
                                        class="text-blue-500" target="_blank">
                                        Lihat CV
                                    </a>
                                </td>
                                <!-- Tambahkan kolom status dengan form -->
                                <td class="px-4 py-2 border">
                                    <form action="{{ route('applications.updateStatus', $app->id) }}" 
                                        method="POST" class="inline">
                                        @csrf
                                        @method('PUT')
                                        <select name="status" 
                                            class="border p-1 rounded"
                                            onchange="this.form.submit()">
                                        <option value="Pending" {{ $app->status == 'Pending' ? 'selected' : '' }}>
                                            Pending
                                        </option>
                                        <option value="Accepted" {{ $app->status == 'Accepted' ? 'selected' : '' }}>
                                            Accepted
                                        </option>
                                        <option value="Rejected" {{ $app->status == 'Rejected' ? 'selected' : '' }}>
                                            Rejected
                                        </option>
                                        </select>
                                    </form>
                                </td>
                                <td class="px-4 py-2 border">
                                <!-- Aksi lainnya -->
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>