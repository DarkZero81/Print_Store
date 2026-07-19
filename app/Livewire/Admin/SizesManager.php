<?php

namespace App\Livewire\Admin;

use App\Models\Size;
use Livewire\Component;
use Livewire\WithPagination;

class SizesManager extends Component
{
    use WithPagination;

    public bool $showForm = false;

    public ?int $editingId = null;

    public string $label = '';

    public ?string $width_cm = null;

    public ?string $height_cm = null;

    public ?string $price_modifier = null;

    public bool $is_default = false;

    public function create(): void
    {
        $this->reset(['editingId', 'label', 'width_cm', 'height_cm', 'price_modifier', 'is_default']);
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $size = Size::findOrFail($id);
        $this->editingId = $size->id;
        $this->label = $size->label;
        $this->width_cm = $size->width_cm;
        $this->height_cm = $size->height_cm;
        $this->price_modifier = $size->price_modifier;
        $this->is_default = $size->is_default;
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate([
            'label' => 'required|unique:sizes,label,'.$this->editingId,
            'width_cm' => 'nullable|numeric|min:0',
            'height_cm' => 'nullable|numeric|min:0',
            'price_modifier' => 'nullable|numeric|min:0',
        ]);

        $data = [
            'label' => $this->label,
            'width_cm' => $this->width_cm === '' ? null : $this->width_cm,
            'height_cm' => $this->height_cm === '' ? null : $this->height_cm,
            'price_modifier' => $this->price_modifier === '' ? null : $this->price_modifier,
            'is_default' => $this->is_default,
        ];

        if ($this->editingId) {
            Size::findOrFail($this->editingId)->update($data);
        } else {
            Size::create($data);
        }

        $this->showForm = false;
        $this->reset(['editingId', 'label', 'width_cm', 'height_cm', 'price_modifier', 'is_default']);
    }

    public function delete(int $id): void
    {
        Size::findOrFail($id)->delete();
    }

    public function render()
    {
        return view('livewire.admin.sizes-manager', [
            'sizes' => Size::ordered()->paginate(10),
        ])->layout('layouts.admin')->title(__('app.admin.sizes'));
    }
}
