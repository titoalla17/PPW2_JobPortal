@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg overflow-hidden">
        @if($job->logo && file_exists(public_path('storage/' . $job->logo)))
            <div class="w-full bg-gray-100 overflow-hidden flex items-center justify-center p-4">
                <img src="{{ asset('storage/' . $job->logo) }}" alt="logo" class="max-h-24 w-auto object-contain">
            </div>
        @else
            <div class="w-full bg-gray-100 overflow-hidden flex items-center justify-center p-2">
                <img src="{{ asset('images/f1Logo.png') }}" alt="default logo" class="max-h-12 w-auto object-contain">
            </div>
        @endif

        <div class="p-6">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $job->title }}</h1>
            <p class="text-sm text-gray-500 mt-1">{{ $job->company }} &middot; {{ $job->location }}</p>

            @if($job->jenis_pekerjaan)
                <div class="mt-3">
                    <span class="inline-block bg-indigo-100 text-indigo-800 text-xs font-medium mr-2 px-2.5 py-0.5 rounded">{{ $job->jenis_pekerjaan }}</span>
                </div>
            @endif

            @if($job->salary)
                <p class="mt-4 text-sm text-gray-700 dark:text-gray-300"><strong>Gaji:</strong> {{ number_format($job->salary, 0, ',', '.') }}</p>
            @endif

            <div class="mt-6 prose dark:prose-invert">
                {!! nl2br(e($job->description)) !!}
            </div>

            <div class="mt-6 flex gap-2">
                <a href="{{ route('jobs.edit', $job->id) }}" class="text-sm text-indigo-600 hover:underline">Edit</a>

                <form action="{{ route('jobs.destroy', $job->id) }}" method="POST" onsubmit="return confirm('Hapus lowongan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-sm text-red-600 hover:underline">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection