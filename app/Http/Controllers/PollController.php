<?php
namespace App\Http\Controllers;

use App\Models\Poll;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PollController extends Controller
{
    public function index()
    {
        $polls = Poll::with(['questions.answers'])->latest()->get();
        return view('polls.index', compact('polls'));
    }

    public function create()
    {
        return view('polls.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255|unique:polls,title',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
            'questions' => 'required|array|min:1',
            'questions.*.text' => 'required|string',
            'questions.*.answers' => 'required|array|min:2',
            'questions.*.answers.*.text' => 'required|string',
        ]);

        DB::transaction(function () use ($validated) {
            $poll = Poll::create([
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'status' => $validated['status'],
            ]);

            foreach ($validated['questions'] as $qIndex => $q) {
                $question = $poll->questions()->create([
                    'text' => $q['text'],
                    'order' => $qIndex,
                ]);

                foreach ($q['answers'] as $aIndex => $a) {
                    $question->answers()->create([
                        'text' => $a['text'],
                        'order' => $aIndex,
                    ]);
                }
            }
        });

        return redirect()->route('polls.index')->with('success', 'Polling berhasil dibuat!');
    }

    public function show(Poll $poll)
    {
        $poll->load('questions.answers');
        return view('polls.show', compact('poll'));
    }

    public function edit(Poll $poll)
    {
        $poll->load('questions.answers');
        return view('polls.edit', compact('poll'));
    }

    public function update(Request $request, Poll $poll)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255|unique:polls,title,' . $poll->id,
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
            'questions' => 'required|array|min:1',
            'questions.*.text' => 'required|string',
            'questions.*.answers' => 'required|array|min:2',
            'questions.*.answers.*.text' => 'required|string',
        ]);
    
        DB::transaction(function () use ($validated, $poll) {
            $poll->update([
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'status' => $validated['status'],
            ]);
        
            $poll->questions()->each(fn($q) => $q->answers()->delete() || $q->delete());
        
            foreach ($validated['questions'] as $qIndex => $q) {
                $question = $poll->questions()->create([
                    'text' => $q['text'],
                    'order' => $qIndex,
                ]);
                foreach ($q['answers'] as $aIndex => $a) {
                    $question->answers()->create([
                        'text' => $a['text'],
                        'order' => $aIndex,
                    ]);
                }
            }
        });
    
        return redirect()->route('polls.index')->with('success', 'Polling berhasil diperbarui!');
    }
    public function destroy(Poll $poll)
    {
        $poll->delete();
        return redirect()->route('polls.index')
            ->with('success', 'Polling berhasil dihapus permanen!');
    }
}