<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\Food;
use App\Models\Review;
use Illuminate\View\View;
use App\Enums\FoodType;

class DashboardController extends Controller
{
    public function index(): View
    {
        /* 
            Listar 8 pets aleatorios que tenham foto (join com species pra pegar nome)
            Listar comidas melhores avaliadas (reviews com join foods e media AVG? de stars)
            Listas comidas mais avaliadas (count de reviews pelo id food)
        */
        $data['pets'] = Pet::with('species')
            ->whereNotNull('photo_path')
            ->inRandomOrder() // Pega animais aleatorios
            ->limit(8)
            ->get();

        $foods = Food::with('reviews')->get();

        // calcula a média e o total de cada comida
        foreach ($foods as $food) {
            $food->average = $food->reviews->avg('stars');
            $food->total = $food->reviews->count();
        }

        $data['bestFoods'] = $foods->sortByDesc('average')->take(5);
        $data['mostReviewedFoods'] = $foods->sortByDesc('total')->take(5);

        $translatedFoods = __('food_type'); 

        return view('dashboard.index', [
            'data' => $data,
            'translatedFood' => $translatedFoods,
        ]);
    }
}
