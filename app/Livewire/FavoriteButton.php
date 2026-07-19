<?php

namespace App\Livewire;

use App\Models\Favorite;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class FavoriteButton extends Component
{
    public Product $product;

    public ?string $customSize = null;

    public bool $showCustom = false;

    public bool $isFavorite = false;

    public function mount(): void
    {
        $this->isFavorite = Auth::check()
            ? Favorite::where('user_id', Auth::id())->where('product_id', $this->product->id)->exists()
            : false;
    }

    public function toggle(): void
    {
        if (! Auth::check()) {
            $this->redirect(route('login'), navigate: true);

            return;
        }

        if ($this->isFavorite) {
            Favorite::where('user_id', Auth::id())
                ->where('product_id', $this->product->id)
                ->delete();
            $this->isFavorite = false;
            session()->flash('message', __('app.product.remove_favorite'));

            return;
        }

        if ($this->showCustom) {
            $this->validate([
                'customSize' => ['required', 'string', 'max:50'],
            ]);
        } else {
            $this->customSize = null;
        }

        Favorite::firstOrCreate(
            ['user_id' => Auth::id(), 'product_id' => $this->product->id],
            ['custom_size' => $this->customSize]
        );

        $this->isFavorite = true;
        session()->flash('message', __('app.product.add_favorite'));
    }

    public function render()
    {
        return view('livewire.favorite-button');
    }
}
