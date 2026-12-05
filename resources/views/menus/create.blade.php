<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Menu</title>
</head>
<body>
    <h1>Tambah Menu</h1>

    @if ($errors->any())
        <div style="color: red; margin-bottom: 12px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('menus.store') }}" method="POST">
        @csrf

        <div style="margin-bottom: 8px;">
            <label for="name">Nama Menu</label><br>
            <input type="text" id="name" name="name" value="{{ old('name') }}">
            @error('name') <div style="color: red;">{{ $message }}</div> @enderror
        </div>

        <div style="margin-bottom: 8px;">
            <label for="category_id">Kategori</label><br>
            <select id="category_id" name="category_id">
                <option value="">-- Pilih Kategori --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id') <div style="color: red;">{{ $message }}</div> @enderror
        </div>

        <div style="margin-bottom: 8px;">
            <label for="price">Harga (Rp)</label><br>
            <input type="number" id="price" name="price" min="0" step="1" value="{{ old('price', 0) }}">
            @error('price') <div style="color: red;">{{ $message }}</div> @enderror
        </div>

        <div style="margin-bottom: 8px;">
            <label for="stock">Stok Awal</label><br>
            <input type="number" id="stock" name="stock" min="0" step="1" value="{{ old('stock', 0) }}">
            @error('stock') <div style="color: red;">{{ $message }}</div> @enderror
        </div>

        <div style="margin-bottom: 8px;">
            <label for="min_stock">Batas Stok Menipis</label><br>
            <input type="number" id="min_stock" name="min_stock" min="0" step="1" value="{{ old('min_stock', 10) }}">
            @error('min_stock') <div style="color: red;">{{ $message }}</div> @enderror
        </div>

        <div style="margin-bottom: 12px;">
            <label>
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }}>
                Menu Aktif / Dijual
            </label>
        </div>

        <button type="submit">Simpan</button>
        <a href="{{ route('menus.index') }}">Kembali</a>
    </form>
</body>
</html>