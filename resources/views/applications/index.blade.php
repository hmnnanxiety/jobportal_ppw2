<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Daftar Pelamar
        </h2>
    </x-slot>

    <div class="mb-4">
        <a href="{{ route('applications.export') }}" 
           class="bg-green-500 text-black px-4 py-2 rounded">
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
                                <th class="border px-4 py-2">Tanggal Lamar</th>
                                <th class="border px-4 py-2">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($applications as $app)
                            <tr>
                                <!-- Nama -->
                                <td class="px-4 py-2 border">
                                    {{ $app->user->name }}
                                </td>

                                <!-- Email -->
                                <td class="px-4 py-2 border">
                                    {{ $app->user->email }}
                                </td>

                                <!-- Posisi -->
                                <td class="px-4 py-2 border">
                                    {{ $app->job->title }}
                                </td>

                                <!-- CV -->
                                <td class="px-4 py-2 border">
                                    <a href="{{ asset('storage/cv/' . $app->cv) }}" 
                                    class="bg-purple-500 text-black px-3 py-1 rounded hover:bg-purple-600 inline-block" 
                                    download>
                                        Download CV
                                    </a>
                                </td>

                                <!-- Status (Auto update on change) -->
                                <td class="px-4 py-2 border">
                                    <form action="{{ route('applications.updateStatus', $app->id) }}" 
                                          method="POST">
                                        @csrf
                                        @method('PUT')

                                        <select name="status"
                                                class="border p-1 rounded"
                                                onchange="this.form.submit()">
                                            <option value="Pending"  {{ $app->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="Accepted" {{ $app->status == 'Accepted' ? 'selected' : '' }}>Accepted</option>
                                            <option value="Rejected" {{ $app->status == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                                        </select>
                                    </form>
                                </td>

                                <!-- Tanggal -->
                                <td class="px-4 py-2 border">
                                    {{ $app->created_at->format('d M Y') }}
                                </td>

                                <!-- Aksi tombol cepat Accept / Reject -->
                                <td class="px-4 py-2 border">
                                    <div class="flex gap-2">

                                        <!-- Accept -->
                                        <form action="{{ route('applications.updateStatus', $app->id) }}" 
                                              method="POST"
                                              onsubmit="return confirm('Terima pelamar ini?')">
                                            @csrf
                                            @method('PUT')
                                            <button name="status" value="Accepted"
                                                class="bg-green-500 text-black px-3 py-1 rounded hover:bg-green-600">
                                                Accept
                                            </button>
                                        </form>

                                        <!-- Reject -->
                                        <form action="{{ route('applications.updateStatus', $app->id) }}" 
                                              method="POST"
                                              onsubmit="return confirm('Tolak pelamar ini?')">
                                            @csrf
                                            @method('PUT')
                                            <button name="status" value="Rejected"
                                                class="bg-red-500 text-black px-3 py-1 rounded hover:bg-red-600">
                                                Reject
                                            </button>
                                        </form>

                                    </div>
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
