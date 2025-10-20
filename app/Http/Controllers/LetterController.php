<?php

namespace App\Http\Controllers;

use App\Models\Letter;
use App\Models\LetterTemplate;
use Illuminate\Http\Request;

class LetterController extends Controller
{
    public function index()
{
    return Letter::where('user_id', auth()->id())
                 ->orderBy('created_at', 'desc') // les plus récentes en premier
                 ->get();
}

    public function show($id)
    {
        $letter = Letter::where('user_id', auth()->id())->findOrFail($id);
        return $letter;
    }

    public function store(Request $request)
{
    $request->validate([
        'template_id' => 'nullable|exists:letter_templates,id',
        'type' => 'required|string',
        'fields' => 'nullable|array',
        'content' => 'nullable|string'
    ]);

    $content = $request->content;

    if ($request->template_id) {
        $template = LetterTemplate::find($request->template_id);
        $content = $template->content;

        if ($request->fields) {
            foreach ($request->fields as $key => $value) {
                $content = str_replace("{{{$key}}}", $value, $content);
            }
        }
    }

    $letter = Letter::create([
        'user_id' => auth()->id(),
        'template_id' => $request->template_id,
        'type' => $request->type,
        'content' => $content,
    ]);

    return response()->json($letter, 201);
}


    public function update(Request $request, $id)
    {
        $letter = Letter::where('user_id', auth()->id())->findOrFail($id);
        $letter->update($request->only('content', 'type'));
        return $letter;
    }

    public function destroy($id)
    {
        $letter = Letter::where('user_id', auth()->id())->findOrFail($id);
        $letter->delete();
        return response()->noContent();
    }
}
