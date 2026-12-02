<?php

namespace App\Enums;

enum FoodType: string
{
    case DryFood = 'dry_food';
    case WetFood = 'wet_food';
    case Treat = 'treat';
    case Biscuit = 'biscuit';
    case Bone = 'bone';
    case Sauce = 'sauce';
    case NaturalFood = 'natural_food';
    case Supplement = 'supplement';
    case Hay = 'hay';
    case Seeds = 'seeds';
    case Other = 'other';
}