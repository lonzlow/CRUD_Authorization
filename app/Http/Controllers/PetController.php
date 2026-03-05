<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        Gate::authorize('viewAny-pet');

        // Owners see only their pets, Doctors/Admins/Guests see all pets
        if (auth()->user()->isOwner()) {
            $pets = Pet::where('user_id', auth()->id())->with('owner')->get();
        } else {
            $pets = Pet::with('owner')->get();
        }

        return view('pets.index', compact('pets'));
    }

    // Create
    public function create()
    {
        Gate::authorize('create-pet');
        
        return view('pets.create');
    }

    // Store
    public function store(Request $request)
    {
        Gate::authorize('create-pet');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'species' => 'required|string|max:255',
            'breed' => 'nullable|string|max:255',
            'age' => 'nullable|integer|min:0',
            'medical_notes' => 'nullable|string',
        ]);

        $validated['user_id'] = auth()->id();

        Pet::create($validated);

        return redirect()->route('pets.index')->with('success', 'Pet registered successfully!');
    }

    //display
    public function show(Pet $pet)
    {
        Gate::authorize('view-pet', $pet);

        return view('pets.show', compact('pet'));
    }

    public function edit(Pet $pet)
    {
        Gate::authorize('update-pet', $pet);

        return view('pets.edit', compact('pet'));
    }

    //update
    public function update(Request $request, Pet $pet)
    {
        Gate::authorize('update-pet', $pet);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'species' => 'required|string|max:255',
            'breed' => 'nullable|string|max:255',
            'age' => 'nullable|integer|min:0',
            'medical_notes' => 'nullable|string',
        ]);

        $pet->update($validated);

        return redirect()->route('pets.index')->with('success', 'Pet updated successfully!');
    }

    public function destroy(Pet $pet)
    {
        Gate::authorize('delete-pet', $pet);

        $pet->delete();

        return redirect()->route('pets.index')->with('success', 'Pet deleted successfully!');
    }
}
