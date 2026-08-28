<?php

namespace App\Livewire\Accounting;

use App\Models\ExpenseCategory;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;

#[Title('Master Kategori Pengeluaran')]
class ExpenseCategoryIndex extends Component
{
    use WithPagination;

    // State Modal & Form
    public $showModal = false;
    public $isEditMode = false;
    public $categoryId;

    // Input Fields
    public $name;
    public $description;
    public $is_active = true;

    // Filter
    public $search = '';

    /**
     * Membuka modal untuk pembuatan kategori baru
     */
    public function create()
    {
        $this->reset(['name', 'description', 'is_active', 'isEditMode', 'categoryId']);
        $this->is_active = true;
        $this->showModal = true;
    }

    /**
     * Membuka modal untuk mengedit kategori
     */
    public function edit($id)
    {
        $this->reset(['name', 'description', 'is_active']);
        $this->isEditMode = true;
        $this->categoryId = $id;

        $category = ExpenseCategory::findOrFail($id);
        $this->name = $category->name;
        $this->description = $category->description;
        $this->is_active = $category->is_active;

        $this->showModal = true;
    }

    /**
     * Menyimpan data kategori (Create/Update)
     */
    public function save()
    {
        $rules = [
            'name' => 'required|string|max:255|unique:expense_categories,name,' . ($this->categoryId ?? 'NULL'),
            'description' => 'nullable|string|max:500',
            'is_active' => 'boolean',
        ];

        $this->validate($rules);

        if ($this->isEditMode) {
            ExpenseCategory::find($this->categoryId)->update([
                'name' => $this->name,
                'description' => $this->description,
                'is_active' => $this->is_active,
            ]);
        } else {
            ExpenseCategory::create([
                'name' => $this->name,
                'description' => $this->description,
                'is_active' => $this->is_active,
            ]);
        }

        $this->showModal = false;
        $this->dispatch('notify', message: 'Kategori pengeluaran berhasil disimpan.');
    }

    public function render()
    {
        $categories = ExpenseCategory::where('name', 'like', '%' . $this->search . '%')
            ->latest()
            ->paginate(10);

        return view('livewire.accounting.expense-category-index', [
            'categories' => $categories
        ]);
    }
}