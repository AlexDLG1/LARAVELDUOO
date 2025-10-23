<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function index()
    {
        $questions = Question::with('user')->latest()->paginate(10);
        return view('questions.index', compact('questions'));
    }

    public function show(Question $question)
    {
        $question->load('user');
        return view('questions.show', compact('question'));
    }

    public function create()
    {
        return view('questions.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required','string','max:255'],
            'body'  => ['required','string'],
        ]);

        $question = $request->user()->questions()->create($data);

        return redirect()
            ->route('questions.show', $question)
            ->with('success', 'Pregunta creada correctamente.');
    }

    public function edit(Question $question)
    {
        $this->authorize('update', $question);
        return view('questions.edit', compact('question'));
    }

    public function update(Request $request, Question $question)
    {
        $this->authorize('update', $question);

        $data = $request->validate([
            'title' => ['required','string','max:255'],
            'body'  => ['required','string'],
        ]);

        $question->update($data);

        return redirect()
            ->route('questions.show', $question)
            ->with('success', 'Pregunta actualizada.');
    }

    public function destroy(Question $question)
    {
        $this->authorize('delete', $question);
        $question->delete();

        return redirect()
            ->route('questions.index')
            ->with('success', 'Pregunta eliminada.');
    }
}
