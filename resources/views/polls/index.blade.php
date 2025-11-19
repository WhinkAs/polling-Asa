{{-- resources/views/polls/index.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Daftar Polling</h1>
        <a href="{{ route('polls.create') }}" 
           class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition">
            + Buat Polling Baru
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @forelse($polls as $poll)
            <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition p-6 border {{ $poll->status == 'active' ? 'border-green-400' : 'border-gray-200' }}">
                <div class="flex justify-between items-start mb-3">
                    <h2 class="text-xl font-bold text-gray-800">{{ $poll->title }}</h2>
                    <span class="px-3 py-1 text-xs rounded-full {{ $poll->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                        {{ ucfirst($poll->status) }}
                    </span>
                </div>

                @if($poll->description)
                    <p class="text-gray-600 text-sm mb-4">{{ Str::limit($poll->description, 120) }}</p>
                @endif

                <div class="text-sm text-gray-500 mb-4">
                    {{ $poll->questions->count() }} pertanyaan
                </div>

                <div class="flex flex-wrap gap-3 text-sm">
                    <a href="{{ route('polls.show', $poll) }}" class="text-blue-600 hover:underline">Lihat</a>
                    <a href="{{ route('polls.edit', $poll) }}" class="text-yellow-600 hover:underline">Edit</a>
                    
                    <form method="POST" action="{{ route('polls.destroy', $poll) }}" class="inline">
                        @csrf @method('DELETE')
                        <button type="submit" 
                                onclick="return confirm('Yakin hapus polling ini?')"
                                class="text-red-600 hover:underline">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-16">
                <p class="text-gray-500 text-lg">Belum ada polling dibuat.</p>
                <a href="{{ route('polls.create') }}" class="text-indigo-600 hover:underline mt-4 inline-block">
                    Buat polling pertama →
                </a>
            </div>
        @endforelse
    </div>
</div>
@endsection