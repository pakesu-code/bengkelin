<?php

namespace App\Livewire\Store;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Category;
use Livewire\Attributes\Title;
use Flux\Flux;

#[Title('Master Kategori Onderdil')]
class CategoryIndex extends Component
{
    use WithPagination;

    // State Modal
    public $isEditMode = false;
    public $categoryIdToEdit = null;

    // Form Fields
    public $name;
    public $slug; // Auto-generated di backend, tapi bisa ditampilkan read-only
    public $description;
    public $is_active = true;

    // Search
    public $search = '';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function resetForm()
    {
        $this->reset(['name', 'slug', 'description', 'is_active', 'isEditMode', 'categoryIdToEdit']);
        $this->is_active = true; // Default true saat create
    }

    public function create()
    {
        $this->resetForm();
        Flux::modal('category-modal')->show();
    }

    public function edit($id)
    {
        $this->resetForm();
        $this->isEditMode = true;
        $this->categoryIdToEdit = $id;

        $category = Category::findOrFail($id);

        $this->name = $category->name;
        $this->slug = $category->slug;
        $this->description = $category->description;
        $this->is_active = $category->is_active;

        Flux::modal('category-modal')->show();
    }

    public function save()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'is_active' => 'boolean',
        ];

        // Validasi unik untuk name (karena slug digenerate dari name)
        if ($this->isEditMode) {
            $rules['name'] = 'required|string|max:255|unique:categories,name,' . $this->categoryIdToEdit;
        } else {
            $rules['name'] = 'required|string|max:255|unique:categories,name';
        }

        $this->validate($rules);

        // Logic Save (Slug otomatis dihandle oleh Model Event 'saving')
        if ($this->isEditMode) {
            $category = Category::findOrFail($this->categoryIdToEdit);
            $category->update([
                'name' => $this->name,
                'description' => $this->description,
                'is_active' => $this->is_active,
            ]);
        } else {
            Category::create([
                'name' => $this->name,
                'description' => $this->description,
                'is_active' => $this->is_active,
            ]);
        }

        Flux::modal('category-modal')->close();
        Flux::toast($this->isEditMode ? 'Kategori diperbarui!' : 'Kategori berhasil dibuat!', variant: 'success');
        $this->dispatch('notify', message: $this->isEditMode ? 'Kategori diperbarui!' : 'Kategori berhasil dibuat!');
    }

    // Fitur Delete dengan pengecekan relasi (opsional, jika sudah ada produk)
    public function delete($id)
    {
        // Contoh proteksi: $category->products()->exists()
        // Untuk sekarang kita soft delete atau force delete biasa
        Category::findOrFail($id)->delete();
        $this->dispatch('notify', message: 'Kategori dihapus.');
    }

    public function render()
    {
        $categories = Category::where('name', 'like', '%' . $this->search . '%')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.store.category-index', [
            'categories' => $categories
        ]);
    }
}