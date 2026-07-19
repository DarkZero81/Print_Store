<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use App\Models\Product;
use App\Models\Promo;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.admin.dashboard', [
            'productsCount' => Product::count(),
            'categoriesCount' => Category::count(),
            'promosCount' => Promo::count(),
            'featuredCount' => Product::featured()->count(),
        ])->layout('layouts.admin')->title(__('app.admin.dashboard'));
    }
}
