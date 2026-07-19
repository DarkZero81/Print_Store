<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use App\Models\Promo;
use Livewire\Attributes\Layout;
use Livewire\Component;

class Home extends Component
{
    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.home', [
            'featured' => Product::featured()->with('category')->latest()->take(8)->get(),
            'promos' => Promo::active()->latest('published_at')->take(4)->get(),
            'latest' => Product::with('category')->latest()->take(8)->get(),
            'categories' => Category::ordered()->get(),
        ])->title(__('app.app_name'));
    }
}
