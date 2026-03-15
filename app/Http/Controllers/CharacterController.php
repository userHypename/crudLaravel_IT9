<?php

namespace App\Http\Controllers;

use App\Models\Character;
use Illuminate\Http\Request;

class CharacterController extends Controller
{
    public function index()
    {
        $allCharacters = Character::all();

        return view('final', ['characters' => $allCharacters]);
    }

    public function create()
    {
        return view('characters.create');
    }

    public function store(Request $request)
    {
        $name = $request->name;
        $power = $request->power;
        $universe = $request->universe;

        if ($name == "" || $power == "" || $universe == "") {
            return back()->with('error', 'Please fill all fields!');
        }

        $newCharacter = new Character();
        $newCharacter->name = $name;
        $newCharacter->power = $power;
        $newCharacter->universe = $universe;
        $newCharacter->save();

        return redirect('/')->with('success', 'Character created successfully!');
    }

    public function edit($id)
    {
        $character = Character::find($id);

        return view('characters.edit', ['character' => $character]);
    }

    public function update(Request $request, $id)
    {
        $character = Character::find($id);

        $character->name = $request->name;
        $character->power = $request->power;
        $character->universe = $request->universe;

        $character->save();   
        
        return redirect('/')->with('success', 'Character updated successfully!');
    }

    public function destroy($id)
    {
        $character = Character::find($id);
        $character->delete();

        return redirect('/')->with('success', 'Character deleted successfully!');
    }
}