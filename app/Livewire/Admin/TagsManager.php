<?php

namespace App\Livewire\Admin;

use App\Models\Tag;
use Livewire\Component;
use Livewire\WithPagination;

class TagsManager extends Component
{
    use WithPagination;

    public bool $showForm = false;

    public ?int $editingId = null;

    public string $name_ar = '';

    public string $name_en = '';

    public string $slug = '';

    public function create(): void
    {
        $this->reset(['editingId', 'name_ar', 'name_en', 'slug']);
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $tag = Tag::findOrFail($id);
        $this->editingId = $tag->id;
        $this->name_ar = $tag->name_ar;
        $this->name_en = $tag->name_en;
        $this->slug = $tag->slug;
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate([
            'name_ar' => 'required',
            'name_en' => 'required',
            'slug' => 'required|unique:tags,slug,'.$this->editingId,
        ]);

        if ($this->editingId) {
            Tag::findOrFail($this->editingId)->update([
                'name_ar' => $this->name_ar,
                'name_en' => $this->name_en,
                'slug' => $this->slug,
            ]);
        } else {
            Tag::create([
                'name_ar' => $this->name_ar,
                'name_en' => $this->name_en,
                'slug' => $this->slug,
            ]);
        }

        $this->showForm = false;
        $this->reset(['editingId', 'name_ar', 'name_en', 'slug']);
    }

    public function delete(int $id): void
    {
        Tag::findOrFail($id)->delete();
    }

    public function render()
    {
        return view('livewire.admin.tags-manager', [
            'tags' => Tag::ordered()->paginate(10),
        ])->layout('layouts.admin')->title(__('app.admin.tags'));
    }
}
