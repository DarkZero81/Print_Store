<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use Livewire\Component;
use Livewire\WithPagination;

class CategoriesManager extends Component
{
    use WithPagination;

    public bool $showForm = false;

    public ?int $editingId = null;

    public string $name_ar = '';

    public string $name_en = '';

    public string $slug = '';

    public int $sort_order = 0;

    public function create(): void
    {
        $this->reset(['editingId', 'name_ar', 'name_en', 'slug', 'sort_order']);
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $category = Category::findOrFail($id);
        $this->editingId = $category->id;
        $this->name_ar = $category->name_ar;
        $this->name_en = $category->name_en;
        $this->slug = $category->slug;
        $this->sort_order = $category->sort_order;
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate([
            'name_ar' => 'required',
            'name_en' => 'required',
            'slug' => 'required|unique:categories,slug,'.$this->editingId,
        ]);

        if ($this->editingId) {
            Category::findOrFail($this->editingId)->update([
                'name_ar' => $this->name_ar,
                'name_en' => $this->name_en,
                'slug' => $this->slug,
                'sort_order' => $this->sort_order,
            ]);
        } else {
            Category::create([
                'name_ar' => $this->name_ar,
                'name_en' => $this->name_en,
                'slug' => $this->slug,
                'sort_order' => $this->sort_order,
            ]);
        }

        $this->showForm = false;
        $this->reset(['editingId', 'name_ar', 'name_en', 'slug', 'sort_order']);
    }

    public function delete(int $id): void
    {
        Category::findOrFail($id)->delete();
    }

    public function render()
    {
        return view('livewire.admin.categories-manager', [
            'categories' => Category::ordered()->paginate(10),
        ])->layout('layouts.admin')->title(__('app.admin.categories'));
    }
}
