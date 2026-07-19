<?php

namespace App\Livewire;

use App\Models\Favorite;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class FavoritesList extends Component
{
    use WithPagination;

    public function remove(int $productId): void
    {
        Favorite::where('user_id', auth()->id())
            ->where('product_id', $productId)
            ->delete();
    }

    #[Layout('layouts.app')]
    public function render()
    {
        $favorites = Favorite::with('product.category')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(12);

        return view('livewire.favorites-list', [
            'favorites' => $favorites,
        ])->title(__('app.favorites.title'));
    }
}
