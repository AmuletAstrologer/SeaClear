<?php

namespace App\Http\Controllers;

use App\Http\Requests\QuestionRequest;
use App\Models\Question;
use Illuminate\Http\Request;

class SupportController extends Controller
{
    public function index(Request $request)
    {
        $role = ucfirst($request->user()->role);

        $questions = Question::query()
            ->with('user:id,name,email')
            ->latest()
            ->orderByDesc('id')
            ->paginate(15);

        return view('dashboard.questions', compact(
            'role',
            'questions'
        ));
    }

    public function store(QuestionRequest $request)
    {
        $received = $this->receiveData($request);

        $question = $request->user()
            ->questions()
            ->create($received['data']);

        return redirect()
            ->route('inquire')
            ->with('success', 'Created successfully');
    }

    private function receiveData(QuestionRequest $request): array
    {
        $validated = $request->validated();

        $data = collect($validated)->all();

        return [
            'data' => $data,
        ];
    }
}