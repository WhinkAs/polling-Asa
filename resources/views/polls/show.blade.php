{{-- resources/views/polls/show.blade.php --}}
@extends('layouts.app')
@section('title', $poll->title)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white p-8">
            <h1 class="text-4xl font-bold mb-3">{{ $poll->title }}</h1>
            @if($poll->description)
                <p class="text-indigo-100 text-lg">{{ $poll->description }}</p>
            @endif
            <div class="mt-4 flex items-center gap-4">
                <span class="px-4 py-2 bg-white/20 rounded-full text-sm">
                    {{ $poll->questions->count() }} Pertanyaan
                </span>
                <span class="px-4 py-2 rounded-full text-sm {{ $poll->status == 'active' ? 'bg-green-500/30' : 'bg-red-500/30' }}">
                    {{ ucfirst($poll->status) }}
                </span>
            </div>
        </div>

        <!-- Form Isi Polling -->
        <form method="POST" action="#" class="p-8 space-y-10">
            @csrf

            @foreach($poll->questions as $qIndex => $question)
                <div class="bg-gray-50 rounded-xl p-6 border-2 border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-800 mb-6 flex items-start">
                        <span class="mr-3 text-indigo-600">{{ $loop->iteration }}.</span>
                        {{ $question->text }}
                    </h3>

                    <div class="space-y-4">
                        @foreach($question->answers as $answer)
                            <label class="flex items-center p-4 rounded-lg hover:bg-white transition cursor-pointer border-2 border-transparent hover:border-indigo-300 has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50">
                                <input type="radio"
                                       name="questions[{{ $qIndex }}]"
                                       value="{{ $answer->id }}"
                                       class="w-5 h-5 text-indigo-600 focus:ring-indigo-500"
                                       required>
                                <span class="ml-4 text-gray-700 font-medium">{{ $answer->text }}</span>
                            </label>
                        @endforeach
                    </div>

                    @error("questions.{$qIndex}")
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach

            <!-- Tombol -->
            <div class="flex gap-4 pt-6 border-t">
                <button type="submit"
                        class="bg-indigo-600 text-white px-8 py-4 rounded-xl font-bold text-lg hover:bg-indigo-700 transition shadow-lg">
                    Kirim Jawaban
                </button>

                <a href="{{ route('polls.index') }}"
                   class="bg-gray-300 text-gray-700 px-8 py-4 rounded-xl font-bold hover:bg-gray-400 transition">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection