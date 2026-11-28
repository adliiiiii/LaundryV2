<?php

namespace App\Http\Requests;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Foundation\Http\FormRequest;

class ItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $category = Category::find($this->input('category_id'));

        if ($category) {
            $this->merge(['unit' => $category->type === 'kiloan' ? 'kg' : 'pcs']);
        }
    }

    public function rules(): array
    {
        return [
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:120',
            'price' => 'required|numeric|min:0.01|max:9999999999',
            'unit' => 'required|in:pcs,kg',
            'is_active' => 'nullable|boolean',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $category = Category::find($this->input('category_id'));

            if (! $category) {
                return;
            }

            $existing = Item::where('category_id', $category->id)
                ->where('name', $this->input('name'))
                ->when($this->route('item'), fn ($query, $item) => $query->where('id', '!=', $item->id))
                ->exists();

            if ($existing) {
                $validator->errors()->add('name', 'Nama item sudah terdaftar pada kategori ini.');
            }
        });
    }
}
