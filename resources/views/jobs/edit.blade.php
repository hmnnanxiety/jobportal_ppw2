<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Lowongan Kerja
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('jobs.update', $job->id) }}" 
                          method="POST" 
                          class="space-y-4">
                        @csrf
                        @method('PUT')
                        
                        <div>
                            <label class="block font-semibold mb-2">Title</label>
                            <input type="text" 
                                   name="title" 
                                   value="{{ old('title', $job->title) }}" 
                                   class="border w-full p-2 rounded @error('title') border-red-500 @enderror" 
                                   required>
                            @error('title')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block font-semibold mb-2">Description</label>
                            <textarea name="description" 
                                      class="border w-full p-2 rounded @error('description') border-red-500 @enderror" 
                                      rows="5" 
                                      required>{{ old('description', $job->description) }}</textarea>
                            @error('description')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block font-semibold mb-2">Company</label>
                            <input type="text" 
                                   name="company" 
                                   value="{{ old('company', $job->company) }}" 
                                   class="border w-full p-2 rounded @error('company') border-red-500 @enderror" 
                                   required>
                            @error('company')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block font-semibold mb-2">Location</label>
                            <input type="text" 
                                   name="location" 
                                   value="{{ old('location', $job->location) }}" 
                                   class="border w-full p-2 rounded @error('location') border-red-500 @enderror" 
                                   required>
                            @error('location')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block font-semibold mb-2">Salary (Optional)</label>
                            <input type="number" 
                                   name="salary" 
                                   value="{{ old('salary', $job->salary) }}" 
                                   class="border w-full p-2 rounded @error('salary') border-red-500 @enderror">
                            @error('salary')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="flex gap-2">
                            <button type="submit" 
                                    class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                                Update Lowongan
                            </button>
                            <a href="{{ route('jobs.index') }}" 
                               class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>