<div class="mb-3">
    <label class="form-label">Kategori</label>
    <select name="category_id" class="form-select" required>
        @foreach($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $item->category_id) == $category->id)>{{ $category->name }} ({{ $category->type }})</option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label class="form-label">Nama barang / layanan</label>
    <input name="name" class="form-control" value="{{ old('name', $item->name) }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Harga <span class="text-secondary fw-normal">(unit mengikuti tipe kategori)</span></label>
    <input name="price" type="number" min="0.01" step="0.01" class="form-control" value="{{ old('price', $item->price) }}" required>
</div>
<div class="form-check mb-3">
    <input type="checkbox" name="is_active" value="1" class="form-check-input" id="active" @checked(old('is_active', $item->exists ? $item->is_active : true))>
    <label class="form-check-label" for="active">Aktif</label>
</div>
<div class="form-actions">
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('items.index') }}" class="btn btn-light">Batal</a>
</div>
