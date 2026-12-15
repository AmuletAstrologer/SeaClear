<?php

namespace App\Http\Controllers;

use App\Http\Requests\QuestionRequest;
use App\Models\Question;
use Illuminate\Http\Request;

class SupportController extends Controller
{

    public function store(QuestionRequest $request)
    {

        $received = $this->receiveData($request);

        $question = $request->user()->questions()->create($received['data']);

        return redirect()
            ->route('inquire')
            ->with('success', 'Created successfully');
    }

    private function receiveData(QuestionRequest $request): array
    {
        $validated = $request->validated();

        $data = collect($validated)
            ->all();


        return [
            'data' => $data,
        ];
    }
}
