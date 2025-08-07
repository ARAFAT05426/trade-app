<?php

namespace App\Livewire\Pages\Guest\Store;

use App\Models\Product;
use App\Models\ProductCategory;
use Livewire\WithPagination;
use Livewire\Component;

class Index extends Component
{
    use WithPagination;

    public array $categories = [];
    public ?int $category = null;
    public string $search = '';
    public ?float $min = null;
    public ?float $max = null;
    public int $perPage = 6;
    public bool $loaded = false;
    public int $count = 0;

    protected $queryString = [
        'category' => ['except' => null],
        'search' => ['except' => ''],
        'min' => ['except' => null],
        'max' => ['except' => null],
    ];

    public function mount(): void
    {
        $this->categories = ProductCategory::activeWithProducts()
            ->orderBy('name')
            ->get(['id', 'name'])
            ->toArray();
    }

    public function load(): void
    {
        $this->loaded = true;
    }

    public function updated($property): void
    {
        if (in_array($property, ['category', 'search', 'min', 'max'])) {
            $this->resetPage();
        }
    }

    public function resetFilters(): void
    {
        $this->reset(['category', 'search', 'min', 'max']);
    }

    public function getProductsProperty()
    {
        return $this->loaded
            ? Product::active()
            ->when($this->category, fn($q) => $q->where('product_category_id', $this->category))
            ->when($this->search, fn($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->when(is_numeric($this->min), fn($q) => $q->where('price', '>=', $this->min))
            ->when(is_numeric($this->max), fn($q) => $q->where('price', '<=', $this->max))
            ->latest()
            ->paginate($this->perPage)
            : collect();
    }

    public function getCountProperty(): int
    {
        return Product::active()->count();
    }

    public function render()
    {
        return view('livewire.pages.guest.store.index');
    }
}
