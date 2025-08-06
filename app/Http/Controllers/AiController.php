<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use OpenAI;
use App\Models\Task;

class AiController extends Controller
{
    /**
     * Generate a study plan using OpenAI
     */
    public function generate(Request $request)
{
    // If no input yet, just show the form
    if (!$request->filled('subject')) {
        return view('ai.input');
    }

    $subject = $request->input('subject');
    $days = $request->input('days', 7); // default to 7 days
    $focus = $request->input('focus') ? ' Focus: ' . $request->input('focus') . '.' : '';

    $client = \OpenAI::client(env('OPENAI_API_KEY'));

    $response = $client->chat()->create([
        'model' => 'gpt-3.5-turbo',
        'messages' => [
            ['role' => 'system', 'content' => 'You are a helpful academic assistant.'],
            ['role' => 'user', 'content' => "Generate a personalized {$days}-day study plan for the subject: {$subject}.{$focus}"],
        ],
    ]);

    $rawContent = $response->choices[0]->message->content;
    $lines = preg_split('/\r\n|\r|\n/', $rawContent);

    return view('ai.plan', [
        'lines' => array_filter($lines),
    ]);
}


    /**
     * Import selected lines from AI into real tasks
     */
    public function import(Request $request)
    {
        $request->validate([
            'tasks' => 'required|array|min:1',
        ]);

        foreach ($request->tasks as $line) {
            Task::create([
                'user_id' => auth()->id(),
                'title' => substr($line, 0, 255), // limit title length
                'description' => null,
                'due_date' => now()->addDays(7), // default due date
                'status' => 'pending',
            ]);
        }

        return redirect()->route('tasks.index')->with('success', 'AI tasks imported!');
    }
}
