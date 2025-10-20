<?php

namespace App\Http\Controllers;

use App\Models\LetterTemplate;
use Illuminate\Http\Request;

class LetterTemplateController extends Controller
{
    public function index()
    {
        return LetterTemplate::all();
    }

    public function show($id)
    {
        return LetterTemplate::findOrFail($id);
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|string',
            'title' => 'required|string',
            'content' => 'required|string',
        ]);

        return LetterTemplate::create($request->all());
    }

    public function update(Request $request, $id)
    {
        $template = LetterTemplate::findOrFail($id);
        $template->update($request->all());
        return $template;
    }

    public function destroy($id)
    {
        LetterTemplate::destroy($id);
        return response()->noContent();
    }
}
