<?php

namespace App\Livewire;

use App\Models\Category;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Kategori — Kaslo')]
class Categories extends Component
{
    public ?int $editingId = null;

    public string $name = '';

    public string $icon = '🍜';

    public string $type = 'expense';

    public string $color = 'orange';

    public function save(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:100'],
            'icon' => ['required', 'string', 'max:16'],
            'type' => ['required', Rule::in(['expense', 'income'])],
            'color' => ['required', Rule::in(['orange', 'blue', 'violet', 'amber', 'rose', 'teal', 'emerald', 'slate'])],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
        ]);

        if ($this->editingId) {
            $category = auth()->user()->categories()->findOrFail($this->editingId);
            $category->update($validated);
            $message = 'Kategori diperbarui';
        } else {
            $nextSort = ((int) auth()->user()->categories()->where('type', $validated['type'])->max('sort_order')) + 1;
            Category::create([
                'user_id' => auth()->id(),
                ...$validated,
                'sort_order' => $nextSort,
            ]);
            $message = 'Kategori ditambahkan';
        }

        $this->resetForm();
        $this->dispatch('notify', message: $message);
    }

    public function edit(int $categoryId): void
    {
        $category = auth()->user()->categories()->findOrFail($categoryId);
        $this->editingId = $category->id;
        $this->name = $category->name;
        $this->icon = $category->icon;
        $this->type = $category->type;
        $this->color = $category->color;
    }

    public function delete(int $categoryId): void
    {
        auth()->user()->categories()->where('id', $categoryId)->delete();
        if ($this->editingId === $categoryId) {
            $this->resetForm();
        }
        $this->dispatch('notify', message: 'Kategori dihapus');
    }

    public function resetForm(): void
    {
        $this->editingId = null;
        $this->name = '';
        $this->icon = '🍜';
        $this->type = 'expense';
        $this->color = 'orange';
        $this->resetErrorBag();
    }

    #[Computed]
    public function categories(): Collection
    {
        return auth()->user()
            ->categories()
            ->orderBy('type')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    public function render()
    {
        return view('livewire.categories');
    }
}
