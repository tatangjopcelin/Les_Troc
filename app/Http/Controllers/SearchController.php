<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $request->validate([
            'competence' => 'required|string',
            'type' => 'in:proposee,recherchee'
        ]);

        $competence = $request->competence;
        $type = $request->input('type', 'proposee');

        $users = User::whereHas('competences', function ($query) use ($competence, $type) {
            $query->where('name', 'like', "%$competence%")
                  ->where('type', $type);
        })->get();

        return response()->json($users);
    }
}
