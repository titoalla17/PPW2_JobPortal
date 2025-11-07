@extends('layouts.app')

@section('content')

<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
    <h2 class="text-2xl font-semibold text-gray-900 dark:text-gray-100 mb-6">Tambah Lowongan</h2>

    <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg">
        <div class="p-6 lg:p-8">
            <form action="{{ route('jobs.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
               @csrf

                @if($errors->any())
                    <div class="rounded-md bg-red-50 p-4">
                        <ul class="text-sm text-red-700">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Judul Lowongan</label>
                    <input id="title" name="title" type="text" placeholder="Judul Lowongan" value="{{ old('title') }}" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2">
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Deskripsi</label>
                    <textarea id="description" name="description" rows="6" placeholder="Deskripsi" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2">{{ old('description') }}</textarea>
                </div>

                <div>
                    <label for="location" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Lokasi</label>
                    <input id="location" name="location" type="text" placeholder="Lokasi" value="{{ old('location') }}" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2">
                </div>

                <div>
                    <label for="company" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Nama Perusahaan</label>
                    <input id="company" name="company" type="text" placeholder="Nama Perusahaan" value="{{ old('company') }}" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2">
                </div>

                <div>
                    <label for="salary" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Gaji</label>
                    <input id="salary" name="salary" type="number" placeholder="Gaji" value="{{ old('salary') }}" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2">
                </div>

                <div>
                    <label for="logo" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Logo (opsional)</label>
                    <input id="logo" name="logo" type="file" class="mt-1 block w-full text-sm text-gray-500 dark:text-gray-300">
                </div>

                <div class="pt-4 flex items-center gap-3">
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-900 hover:bg-gray-800 text-white text-sm font-medium rounded-md">SIMPAN</button>
                    <a href="{{ route('jobs.index') }}" class="text-sm text-gray-600 hover:underline">Batal</a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection