<?php

namespace App\Livewire\Admin;

use App\Models\Promo;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class PromosManager extends Component
{
    use WithFileUploads, WithPagination;

    public bool $showForm = false;

    public ?int $editingId = null;

    public string $title_ar = '';

    public string $title_en = '';

    public string $body_ar = '';

    public string $body_en = '';

    public bool $active = true;

    public ?TemporaryUploadedFile $image = null;

    public function create(): void
    {
        $this->reset(['editingId', 'title_ar', 'title_en', 'body_ar', 'body_en', 'active', 'image']);
        $this->active = true;
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $promo = Promo::findOrFail($id);
        $this->editingId = $promo->id;
        $this->title_ar = $promo->title_ar;
        $this->title_en = $promo->title_en;
        $this->body_ar = $promo->body_ar ?? '';
        $this->body_en = $promo->body_en ?? '';
        $this->active = $promo->active;
        $this->image = null;
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate([
            'title_ar' => 'required',
            'title_en' => 'required',
        ]);

        $data = [
            'title_ar' => $this->title_ar,
            'title_en' => $this->title_en,
            'body_ar' => $this->body_ar,
            'body_en' => $this->body_en,
            'active' => $this->active,
            'published_at' => now(),
        ];

        if ($this->editingId) {
            $promo = Promo::findOrFail($this->editingId);
            $promo->update($data);
        } else {
            $promo = Promo::create($data);
        }

        if ($this->image) {
            $path = $this->image->store('promos', 'public');
            $promo->update(['image' => $path]);
        }

        $this->showForm = false;
        $this->reset(['editingId', 'title_ar', 'title_en', 'body_ar', 'body_en', 'active', 'image']);
    }

    public function delete(int $id): void
    {
        Promo::findOrFail($id)->delete();
    }

    public function render()
    {
        return view('livewire.admin.promos-manager', [
            'promos' => Promo::latest('published_at')->paginate(10),
        ])->layout('layouts.admin')->title(__('app.admin.promos'));
    }
}
