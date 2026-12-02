<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFoodRequest;
use App\Http\Requests\UpdateFoodRequest;
use App\Models\Food;
use Illuminate\Http\Request;
use App\Enums\FoodType;
use Illuminate\Validation\Rule;

class FoodController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $request->validate([
            'name' => ['nullable', 'string', 'max:100'],
            'type' => ['nullable', Rule::enum(FoodType::class)],
        ]);

        $query =  Food::withAvg('reviews', 'stars');

        if ($request->name) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->type) {
            $query->where('type', 'like', '%' . $request->type . '%');
        }

        return view('foods.index', [
            'foods' => $query->orderBy('name')->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('foods.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreFoodRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $file->storeAs('foods', $file->hashName(), 'public');
            $data['photo_path'] = $file->hashName();
        }

        $request->user()->foods()->create($data);

        return redirect()->route('foods.index')->with('success', 'Comida cadastrada.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Food $food)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Food $food)
    {
        $translatedFoods = __('food_type'); 

        if ($request->user()->cannot('update', $food)) {
            abort(403, 'Você só pode editar comidas que cadastrou.');
        }
        
        return view('foods.edit', [
            'food' => $food,
            'foodTypes' => FoodType::cases(),
            'translatedFood' => $translatedFoods,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateFoodRequest $request, Food $food)
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $file->storeAs('foods', $file->hashName(), 'public');
            $data['photo_path'] = $file->hashName();
        }

        $food->update($data);

        return redirect()->route('foods.index')->with('success', 'Comida atualizada.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Food $food)
    {
        if ($request->user()->cannot('delete', $food)) {
            abort(403, 'Você só pode deletar comidas suas.');
        }

        if ($food->reviews()->exists()) {
            return back()->with('error', 'Esta comida já tem avaliações e não pode ser excluída.');
        }

        $food->delete();

        return redirect()->route('foods.index')->with('success', 'Comida excluída.');
    }
}
