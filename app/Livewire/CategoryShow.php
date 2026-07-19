<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use App\Models\Tag;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class CategoryShow extends Component
{
    use WithPagination;

    public string $slug = '';

    public string $search = '';

    public ?int $tagId = null;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->reset(['search', 'tagId']);
        $this->resetPage();
    }

    #[Layout('layouts.app')]
    public function render()
    {
        $category = Category::where('slug', $this->slug)->firstOrFail();

        $query = $category->products()->with('category');

        if ($this->search !== '') {
            $locale = app()->getLocale();
            $query->where("name_{$locale}", 'like', '%'.$this->search.'%');
        }

        if ($this->tagId) {
            $query->whereHas('tags', fn ($q) => $q->where('tag_id', $this->tagId));
        }

        return view('livewire.category-show', [
            'category' => $category,
            'products' => $query->latest()->paginate(12),
            'tags' => Tag::ordered()->get(),
            'categories' => Category::ordered()->get(),
        ])->title($category->name);
    }
}
