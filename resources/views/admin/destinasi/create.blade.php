<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Destinasi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f3f4f6;
            padding: 2rem;
        }

        .container {
            max-width: 56rem;
            margin: 0 auto;
            background: white;
            padding: 2rem;
            border-radius: 0.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        h1 {
            margin-bottom: 1.5rem;
            color: #1f2937;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #374151;
        }

        input[type="text"],
        input[type="number"],
        textarea,
        select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            font-size: 1rem;
        }

        textarea {
            resize: vertical;
            min-height: 6rem;
        }

        input[type="file"] {
            padding: 0.5rem;
        }

        .file-preview {
            margin-top: 1rem;
            max-width: 300px;
        }

        .file-preview img {
            width: 100%;
            border-radius: 0.375rem;
            border: 1px solid #e5e7eb;
        }

        .button-group {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        button,
        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 0.375rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.3s;
        }

        .btn-primary {
            background-color: #3b82f6;
            color: white;
        }

        .btn-primary:hover {
            background-color: #2563eb;
        }

        .btn-secondary {
            background-color: #6b7280;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #4b5563;
        }

        .error {
            color: #dc2626;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Tambah Destinasi Wisata Baru</h1>

        <form action="{{ route('admin.destinasi.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="nama">Nama Destinasi *</label>
                <input type="text" id="nama" name="nama" required value="{{ old('nama') }}">
                @error('nama')<span class="error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="kategori_id">Kategori *</label>
                <select id="kategori_id" name="kategori_id" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategori as $kat)
                    <option value="{{ $kat->id }}" {{ old('kategori_id') == $kat->id ? 'selected' : '' }}>
                        {{ $kat->nama }}
                    </option>
                    @endforeach
                </select>
                @error('kategori_id')<span class="error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="lokasi">Lokasi *</label>
                <input type="text" id="lokasi" name="lokasi" required value="{{ old('lokasi') }}">
                @error('lokasi')<span class="error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi *</label>
                <textarea id="deskripsi" name="deskripsi" required>{{ old('deskripsi') }}</textarea>
                @error('deskripsi')<span class="error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="gambar">Upload Gambar</label>
                <input type="file" id="gambar" name="gambar" accept="image/*" onchange="previewImage(event)">
                <small style="color: #6b7280;">Format: JPG, PNG, GIF | Ukuran maksimal: 2MB</small>
                <div class="file-preview" id="preview" style="display: none;">
                    <img id="previewImage" src="" alt="Preview">
                </div>
                @error('gambar')<span class="error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="budget_min">Budget Minimum (Rp) *</label>
                <input type="number" id="budget_min" name="budget_min" required value="{{ old('budget_min') }}">
                @error('budget_min')<span class="error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="budget_max">Budget Maksimum (Rp) *</label>
                <input type="number" id="budget_max" name="budget_max" required value="{{ old('budget_max') }}">
                @error('budget_max')<span class="error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="musim_terbaik">Musim Terbaik *</label>
                <input type="text" id="musim_terbaik" name="musim_terbaik" required value="{{ old('musim_terbaik') }}">
            </div>

            <div class="form-group">
                <label for="fasilitas">Fasilitas</label>
                <textarea id="fasilitas" name="fasilitas">{{ old('fasilitas') }}</textarea>
            </div>

            <div class="button-group">
                <button type="submit" class="btn btn-primary">Simpan Destinasi</button>
                <a href="{{ route('admin.destinasi.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>

    <script>
        function previewImage(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('previewImage').src = e.target.result;
                    document.getElementById('preview').style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        }
    </script>
</body>

</html>