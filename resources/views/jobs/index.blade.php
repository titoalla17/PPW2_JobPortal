@extends ('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-gray-100">Daftar Lowongan</h2>
        <a href="{{ route('jobs.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-md">Tambah Lowongan</a>
    </div>

    @if($jobs->isEmpty())
        <div class="rounded-md bg-blue-50 p-4">
            <p class="text-sm text-blue-700">Belum ada lowongan.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($jobs as $job)
                <div class="bg-white dark:bg-gray-800 shadow rounded-lg overflow-hidden flex flex-col">
                    @if($job->logo)
                        <div class="h-24 w-full bg-gray-100 overflow-hidden flex items-center justify-center p-2">
                            <img src="{{ asset('storage/' . $job->logo) }}" alt="{{ $job->company }} logo" class="max-h-12 w-auto object-contain">
                        </div>
                    @endif

                    <div class="p-6 flex-1 flex flex-col">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ \Illuminate\Support\Str::limit($job->title, 60) }}</h3>
                        <p class="text-sm text-gray-500 mt-1">{{ $job->company }} &middot; {{ $job->location }}</p>

                        <div class="mt-3">
                            @if(isset($job->jenis_pekerjaan))
                                <span class="inline-block bg-indigo-100 text-indigo-800 text-xs font-medium mr-2 px-2.5 py-0.5 rounded">{{ $job->jenis_pekerjaan }}</span>
                            @endif
                        </div>

                        @if($job->salary)
                            <p class="mt-4 text-sm text-gray-700 dark:text-gray-300"><strong>Gaji:</strong> {{ number_format($job->salary, 0, ',', '.') }}</p>
                        @endif

                        <div class="mt-6 flex items-center gap-2">
                            <a href="{{ route('jobs.show', $job->id) }}" class="text-sm text-indigo-600 hover:underline">Lihat</a>
                            <a href="{{ route('jobs.edit', $job->id) }}" class="text-sm text-gray-600 hover:underline">Edit</a>
                            <form action="{{ route('jobs.destroy', $job->id) }}" method="POST" onsubmit="return confirm('Hapus lowongan ini?')" class="ml-auto">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm text-red-600 hover:underline">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $jobs->links() }}
        </div>
    @endif
</div>
@endsection