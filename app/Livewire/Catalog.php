<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use App\Models\Tag;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class Catalog extends Component
{
    use WithPagination;

    public string $search = '';

    public ?int $categoryId = null;

    public ?int $tagId = null;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->reset(['search', 'categoryId', 'tagId']);
        $this->resetPage();
    }

    #[Layout('layouts.app')]
    public function render()
    {
        $query = Product::query()->with('category');

        if ($this->search !== '') {
            $locale = app()->getLocale();
            $query->where("name_{$locale}", 'like', '%'.$this->search.'%');
        }

        if ($this->categoryId) {
            $query->where('category_id', $this->categoryId);
        }

        if ($this->tagId) {
            $query->whereHas('tags', fn ($q) => $q->where('tag_id', $this->tagId));
        }

        return view('livewire.catalog', [
            'products' => $query->latest()->paginate(12),
            'categories' => Category::ordered()->get(),
            'tags' => Tag::ordered()->get(),
        ])->title(__('app.catalog.title'));
    }
}
