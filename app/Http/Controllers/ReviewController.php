<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Http\Requests\UpdateReviewRequest;
use App\Models\Food;
use App\Models\Review;
use Illuminate\Http\Request;
use App\Models\Species;
use App\Models\Breed;
use App\Enums\FoodType;
use Illuminate\Validation\Rule;

class ReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $petIds = $request->user()->pets()->pluck('id');

        return view('reviews.index', [
            'reviews' => Review::with(['pet', 'food'])->whereIn('pet_id', $petIds)->latest()->get(),
        ]);
    }

    public function foodReviews(Request $request, ?int $food = null)
    {
        $request->validate([
            'filter_food' => ['nullable', 'string', 'max:100'],
            'filter_species' => ['nullable', 'string', 'max:100'],
        ]);


        $query = Review::select(
                'reviews.*',
                'pets.name as pet_name',
                'pets.photo_path as pet_photo',
                'pets.user_id as pet_user_id',
                'pets.weight_g as pet_weight_g',
                'pets.neutered as pet_neutered',
                'users.name as tutor_name',
                'foods.name as food_name',
                'foods.photo_path as food_photo', 
                'breeds.name as breed_name'
            )
            ->selectRaw('COALESCE(species.name, pets.custom_species) as species_name')
            ->join('pets', 'pets.id', '=', 'reviews.pet_id')
            ->join('users', 'users.id', '=', 'pets.user_id')
            ->join('foods', 'foods.id', '=', 'reviews.food_id')
            ->leftJoin('species', 'species.id', '=', 'pets.species_id')
            ->leftJoin('breeds', 'breeds.id', '=', 'pets.breed_id');

        // Filtros
        if ($request->filter_food) {
            $query->where('food_name', 'like', '%' . $request->filter_food . '%');
        }

        if ($request->filter_species) {
            $specie = '%' . $request->filter_species . '%';

            $query->whereRaw(
                '(species.name LIKE ? OR pets.custom_species LIKE ?)',
                [$specie, $specie ]
            );
        }

        $reviews = $query->orderBy('reviews.created_at', 'desc')->get();
        
        return view('reviews.food-reviews', [
            'reviews' => $reviews,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $selectedFood = $request->integer('food');
        $reviewedPetIds = Review::where('food_id', $selectedFood)->pluck('pet_id');

        return view('reviews.create', [
            'foods' => Food::orderBy('name')->get(),
            'pets' => $request->user()->pets()->whereNotIn('id', $reviewedPetIds)->orderBy('name')->get(),
            'selectedFood' => $selectedFood,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreReviewRequest $request)
    {
        $data = $request->validated();

        foreach ($data['pet_ids'] as $petId) {
            Review::create([
                'pet_id' => $petId,
                'food_id' => $data['food_id'],
                'stars' => $data['stars'],
                'price' => $this->normalizePrice($data['price'] ?? null),
                'note' => $data['note'] ?? null,
            ]);
        }

        return redirect()->route('reviews.index')->with('success', 'Avaliação cadastrada.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Review $review)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Review $review)
    {
        if ($request->user()->cannot('update', $review)) {
            abort(403, 'Você só pode editar avaliações que cadastrou.');
        }

        return view('reviews.edit', [
            'review' => $review,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateReviewRequest $request, Review $review)
    {
        $data = $request->validated();
        $data['price'] = $this->normalizePrice($data['price'] ?? null);

        $review->update($data);

        return redirect()->route('reviews.index')->with('success', 'Avaliação atualizada.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Review $review)
    {
        if ($request->user()->cannot('delete', $review)) {
            abort(403, 'Você só pode deletar avaliações que cadastrou.');
        }

        $review->delete();

        return redirect()->route('reviews.index')->with('success', 'Avaliação excluída.');
    }

    /**
     * Transforma em centavos
     */
    private function normalizePrice(?string $price): ?int
    {
        if (is_null($price)) {
            return null;
        }

        return (int) round($price * 100);
    }
}
