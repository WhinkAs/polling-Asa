{{-- resources/views/polls/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Edit Polling')

@section('content')
<div class="max-w-4xl mx-auto bg-white rounded-xl shadow-lg p-8">
    <h1 class="text-3xl font-bold mb-8 text-gray-800">Edit Polling</h1>

    <form method="POST" action="{{ route('polls.update', $poll) }}" x-data="pollForm()" x-init="init()">
        @csrf @method('PUT')

        <!-- Title & Status -->
        <div class="grid md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Judul Polling</label>
                <input type="text" name="title" x-model="title" required
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500"
                       value="{{ old('title', $poll->title) }}">
                @error('title') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select name="status" x-model="status" required class="w-full px-4 py-2 border rounded-lg">
                    <option value="active" {{ old('status', $poll->status) == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $poll->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi (opsional)</label>
                <textarea name="description" x-model="description" rows="3" class="w-full px-4 py-2 border rounded-lg"
                          placeholder="Jelaskan tujuan polling...">{{ old('description', $poll->description) }}</textarea>
        </div>

        <!-- QUESTIONS -->
        <div x-data="questionsData()">
            <template x-for="(q, qIndex) in questions" :key="qIndex">
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 bg-gray-50 mb-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="font-semibold text-lg">Pertanyaan <span x-text="qIndex + 1"></span></h3>
                        <button type="button" @click="questions.splice(qIndex, 1)" 
                                class="text-red-600 hover:text-red-700 text-sm">Hapus</button>
                    </div>

                    <input type="text" 
                           :name="`questions[${qIndex}][text]`" 
                           x-model="q.text" 
                           required 
                           placeholder="Tuliskan pertanyaan..." 
                           class="w-full px-4 py-2 border rounded-lg mb-4">

                    <!-- Answers -->
                    <div class="space-y-3 ml-6">
                        <template x-for="(a, aIndex) in q.answers" :key="aIndex">
                            <div class="flex items-center gap-3">
                                <input type="text" 
                                       :name="`questions[${qIndex}][answers][${aIndex}][text]`"
                                       x-model="a.text" 
                                       required 
                                       placeholder="Jawaban..."
                                       class="flex-1 px-3 py-2 border rounded-lg">
                                <button type="button" 
                                        @click="q.answers.splice(aIndex, 1)" 
                                        class="text-red-500 hover:text-red-700">X</button>
                            </div>
                        </template>

                        <button type="button" 
                                @click="q.answers.push({ text: '' })" 
                                class="text-sm text-indigo-600 hover:text-indigo-800">
                            + Tambah Jawaban
                        </button>
                    </div>
                </div>
            </template>

            <button type="button" 
                    @click="questions.push({ text: '', answers: [{text: ''}, {text: ''}] })"
                    class="text-indigo-600 hover:text-indigo-800 font-medium mb-6">
                + Tambah Pertanyaan Baru
            </button>
        </div>

        <div class="flex gap-4">
            <button type="submit"
                    class="bg-green-600 text-white px-8 py-3 rounded-lg hover:bg-green-700 font-medium">
                Update Polling
            </button>
            <a href="{{ route('polls.index') }}" 
               class="bg-gray-300 text-gray-700 px-8 py-3 rounded-lg hover:bg-gray-400">
                Batal
            </a>
        </div>
    </form>
</div>

<script>
    // Data dari Laravel → aman dari error JSON
    window.pollData = @json(
        $poll->questions->map(function($q) {
            return [
                'text' => $q->text,
                'answers' => $q->answers->map(fn($a) => ['text' => $a->text])->toArray()
            ];
        })->toArray()
    );

    function pollForm() {
        return {
            title: '{{ old('title', $poll->title) }}',
            description: '{{ old('description', $poll->description) }}',
            status: '{{ old('status', $poll->status) }}',
            init() {
                // Tidak perlu inisialisasi questions di sini
            }
        }
    }

    function questionsData() {
        return {
            questions: window.pollData.length > 0 ? window.pollData : [{ text: '', answers: [{text: ''}, {text: ''}] }],
        }
    }
</script>
@endsection