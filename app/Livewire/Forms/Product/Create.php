<?php

namespace App\Livewire\Forms\Product;

use App\Models\Product;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;


use Livewire\Component;

class Create extends Component
{

    use WithFileUploads;

    public int $product_category_id;
    public string $name = '';
    public string $slug = '';
    public ?string $sku = null;
    public ?string $short_description = null;
    public ?string $description = null;
    public float $price = 0;
    public float $discount = 0;
    public string $discount_type = 'flat';
    public int $stock = 0;
    public $image;
    public $gallery_images = [];
    public string $status = 'draft';
    public string $highlight = 'new';
    public ?float $weight = null;
    public ?float $length = null;
    public ?float $width = null;
    public ?float $height = null;
    public ?array $product_attributes = null; // Renamed from $attributes
    public ?array $options = null;
    public ?array $variations = null;
    public ?string $meta_title = null;
    public ?string $meta_description = null;
    public ?string $meta_keywords = null;

    protected function rules(): array
    {
        return [
            'product_category_id' => ['required', 'exists:product_categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:products,slug'],
            'sku' => ['nullable', 'string', 'max:255', 'unique:products,sku'],
            'short_description' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'discount' => ['required', 'numeric', 'min:0'],
            'discount_type' => ['required', Rule::in(['flat', 'percent'])],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:2048'],
            'gallery_images.*' => ['nullable', 'image', 'max:2048'],
            'status' => ['required', Rule::in(['active', 'draft', 'out_of_stock'])],
            'highlight' => ['required', Rule::in(['featured', 'new', 'bestseller'])],
            'weight' => ['nullable', 'numeric', 'min:0'],
            'length' => ['nullable', 'numeric', 'min:0'],
            'width' => ['nullable', 'numeric', 'min:0'],
            'height' => ['nullable', 'numeric', 'min:0'],
            'product_attributes' => ['nullable', 'array'], // Updated from 'attributes'
            'options' => ['nullable', 'array'],
            'variations' => ['nullable', 'array'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'meta_keywords' => ['nullable', 'string'],
        ];
    }

    public function save()
    {
        $validated = $this->validate();

        try {
            // Handle main image upload
            if ($this->image) {
                $validated['image'] = $this->image->store('products', 'public');
            }

            // Handle gallery images upload
            if ($this->gallery_images) {
                $galleryPaths = [];
                foreach ($this->gallery_images as $image) {
                    $galleryPaths[] = $image->store('products/gallery', 'public');
                }
                $validated['gallery_images'] = json_encode($galleryPaths);
            }

            // Convert arrays to JSON for database storage
            $validated['attributes'] = $this->product_attributes ? json_encode($this->product_attributes) : null;
            $validated['options'] = $this->options ? json_encode($this->options) : null;
            $validated['variations'] = $this->variations ? json_encode($this->variations) : null;

            Product::create($validated);

            session()->flash('success', 'Product created successfully!');
            return redirect()->route('admin.products.index');
        } catch (\Throwable $e) {
            // Clean up uploaded files if something went wrong
            if (isset($validated['image'])) {
                Storage::disk('public')->delete($validated['image']);
            }
            if (isset($galleryPaths)) {
                foreach ($galleryPaths as $path) {
                    Storage::disk('public')->delete($path);
                }
            }

            // \Log::error('Product creation failed', [
            //     'message' => $e->getMessage(),
            //     'trace' => $e->getTraceAsString(),
            // ]);
            session()->flash('error', 'Something went wrong while creating the product. Please try again.');
        }
    }

    public function render()
    {
        return view('livewire.forms.product.create');
    }
}
