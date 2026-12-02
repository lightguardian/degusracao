<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePetRequest;
use App\Http\Requests\UpdatePetRequest;
use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Species;
use App\Models\Breed;
use Illuminate\Validation\Rule;

class PetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return view('pets.index', [
            'pets' => $request->user()->pets,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $request->validate([
            'species' => ['nullable', 'integer', 'exists:species,id'],
        ]);

        $selectedSpecies = $request->integer('species');
        $selectedBreeds = Breed::orderBy('name')->where('species_id', $selectedSpecies)->orderBy('name')->get();

        if ($selectedBreeds->isEmpty() && $request->species) {
            back()->with('error', 'Não há raças cadastradas para esta espécie');
        }

        return view('pets.create', [
            'species' => Species::orderBy('name')->get(),
            'breeds' => $selectedBreeds,
            'selectedSpecies' => $selectedSpecies,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePetRequest $request)
    {
        $data = $request->validated();

        // Pega o arquivo que vem por form conforme aula 12
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');

            $file->storeAs('pets', $file->hashName(), 'public');
            $data['photo_path'] = $file->hashName();
        }
        
        $request->user()->pets()->create($data);

        return redirect()->route('pets.index')->with('success', 'Pet cadastrado.');
    }


    
    /**
     * Display the specified resource.
     */
    public function show(Pet $pet)
    {
        //]\
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Pet $pet)
    {
        if ($request->user()->cannot('update', $pet)) {
            abort(403, 'Você só pode editar pets que cadastrou.');
        }

        $selectedSpecies = $request->integer('species', $pet->species_id);

        return view('pets.edit', [
            'pet' => $pet,
            'species' => Species::orderBy('name')->get(),
            'breeds' => Breed::where('species_id', $selectedSpecies)->orderBy('name')->get(),
            'selectedSpecies' => $selectedSpecies,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePetRequest $request, Pet $pet)
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $file->storeAs('pets', $file->hashName(), 'public');
            $data['photo_path'] = $file->hashName();
        }

        $pet->update($data);

        return redirect()->route('pets.index')->with('success', 'Pet atualizado com sucesso.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request,Pet $pet)
    {
        if ($request->user()->cannot('delete', $pet)) {
            abort(403, 'Você só pode deletar pets que cadastrou.');
        }

        $pet->delete();

        return redirect()->route('pets.index')->with('success', 'Pet excluído.');
    }
}
