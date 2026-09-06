<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori</title>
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
        textarea {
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
        <h1>Edit Kategori Wisata</h1>

        <form action="{{ route('admin.kategori.update', $kategori->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nama">Nama Kategori *</label>
                <input type="text" id="nama" name="nama" required value="{{ $kategori->nama }}">
                @error('nama')<span class="error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi *</label>
                <textarea id="deskripsi" name="deskripsi" required>{{ $kategori->deskripsi }}</textarea>
                @error('deskripsi')<span class="error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="gambar">Upload Gambar Baru</label>
                <input type="file" id="gambar" name="gambar" accept="image/*" onchange="previewImage(event)">
                <small style="color: #6b7280;">Format: JPG, PNG, GIF | Ukuran maksimal: 2MB</small>

                @if($kategori->gambar)
                <div class="file-preview">
                    <p><strong>Gambar Saat Ini:</strong></p>
                    <img src="{{ $kategori->gambar_url }}" alt="{{ $kategori->nama }}">
                </div>
                @endif

                <div class="file-preview" id="preview" style="display: none;">
                    <p><strong>Pratinjau Gambar Baru:</strong></p>
                    <img id="previewImage" src="" alt="Preview">
                </div>
                @error('gambar')<span class="error">{{ $message }}</span>@enderror
            </div>

            <div class="button-group">
                <button type="submit" class="btn btn-primary">Update Kategori</button>
                <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">Batal</a>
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