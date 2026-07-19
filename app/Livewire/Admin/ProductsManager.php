<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use App\Models\Product;
use App\Models\Size;
use App\Models\Tag;
use Illuminate\Support\Str;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class ProductsManager extends Component
{
    use WithFileUploads, WithPagination;

    public bool $showForm = false;

    public ?int $editingId = null;

    #[Validate('required', message: 'The Arabic name is required.')]
    public string $name_ar = '';

    #[Validate('required', message: 'The English name is required.')]
    public string $name_en = '';

    #[Validate('required')]
    public string $description_ar = '';

    #[Validate('required')]
    public string $description_en = '';

    #[Validate('required|numeric|min:0')]
    public string $price = '';

    #[Validate('required|exists:categories,id')]
    public int $category_id = 0;

    public bool $featured = false;

    /** @var array<int> */
    public array $sizeIds = [];

    /** @var array<int> */
    public array $tagIds = [];

    /** @var array<int, TemporaryUploadedFile> */
    public array $newImages = [];

    public function mount(): void
    {
        $this->category_id = Category::first()?->id ?? 0;
    }

    public function create(): void
    {
        $this->resetValidation();
        $this->reset(['editingId', 'name_ar', 'name_en', 'description_ar', 'description_en', 'price', 'featured', 'sizeIds', 'tagIds', 'newImages']);
        $this->category_id = Category::first()?->id ?? 0;
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $product = Product::with(['sizes', 'tags'])->findOrFail($id);

        $this->editingId = $product->id;
        $this->name_ar = $product->name_ar;
        $this->name_en = $product->name_en;
        $this->description_ar = $product->description_ar ?? '';
        $this->description_en = $product->description_en ?? '';
        $this->price = $product->price;
        $this->category_id = $product->category_id;
        $this->featured = $product->featured;
        $this->sizeIds = $product->sizes->pluck('id')->toArray();
        $this->tagIds = $product->tags->pluck('id')->toArray();
        $this->newImages = [];

        $this->showForm = true;
    }

    public function save(): void
    {
        $data = $this->validate();

        $data['slug'] = Str::slug($this->name_en.'-'.Str::random(4));
        $data['featured'] = $this->featured;

        if ($this->editingId) {
            $product = Product::findOrFail($this->editingId);
            $product->update($data);
        } else {
            $product = Product::create($data);
        }

        $product->sizes()->sync($this->sizeIds);
        $product->tags()->sync($this->tagIds);

        foreach ($this->newImages as $index => $image) {
            /** @var TemporaryUploadedFile $image */
            $path = $image->store('products', 'public');
            $product->images()->create([
                'path' => $path,
                'sort_order' => $index,
            ]);

            if ($index === 0 && ! $product->cover_image) {
                $product->update(['cover_image' => $path]);
            }
        }

        $this->showForm = false;
        $this->reset(['editingId', 'name_ar', 'name_en', 'description_ar', 'description_en', 'price', 'featured', 'sizeIds', 'tagIds', 'newImages']);
        session()->flash('message', __('app.admin.save').' ✓');
    }

    public function delete(int $id): void
    {
        Product::findOrFail($id)->delete();
    }

    public function render()
    {
        return view('livewire.admin.products-manager', [
            'products' => Product::with('category')->latest()->paginate(10),
            'categories' => Category::ordered()->get(),
            'sizes' => Size::ordered()->get(),
            'tags' => Tag::ordered()->get(),
        ])->layout('layouts.admin')->title(__('app.admin.products'));
    }
}
