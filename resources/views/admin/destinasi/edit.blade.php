<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Destinasi</title>

    @vite(['resources/css/app.css', 'resources/js/app.js']) {{-- Vite directive [web:3857] --}}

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

        .hint {
            margin-top: 0.5rem;
            color: #6b7280;
            font-size: 0.875rem;
        }

        .file-row {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .btn-file {
            background-color: #111827;
            color: #fff;
            padding: 0.6rem 1rem;
            border-radius: 0.5rem;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            user-select: none;
            transition: background-color .2s ease;
        }

        .btn-file:hover {
            background-color: #0b1220;
        }

        .file-name {
            color: #374151;
            font-size: 0.95rem;
        }

        .file-preview {
            margin-top: 1rem;
            max-width: 320px;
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
            display: block;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Edit Destinasi Wisata</h1>

        <form action="{{ route('admin.destinasi.update', $destinasi->id) }}"
            method="POST"
            enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nama">Nama Destinasi *</label>
                <input type="text" id="nama" name="nama" required value="{{ old('nama', $destinasi->nama) }}">
                @error('nama')<span class="error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="kategori_id">Kategori *</label>
                <select id="kategori_id" name="kategori_id" required>
                    @foreach($kategori as $kat)
                    <option value="{{ $kat->id }}"
                        {{ (int) old('kategori_id', $destinasi->kategori_id) === (int) $kat->id ? 'selected' : '' }}>
                        {{ $kat->nama }}
                    </option>
                    @endforeach
                </select>
                @error('kategori_id')<span class="error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="lokasi">Lokasi *</label>
                <input type="text" id="lokasi" name="lokasi" required value="{{ old('lokasi', $destinasi->lokasi) }}">
                @error('lokasi')<span class="error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi *</label>
                <textarea id="deskripsi" name="deskripsi" required>{{ old('deskripsi', $destinasi->deskripsi) }}</textarea>
                @error('deskripsi')<span class="error">{{ $message }}</span>@enderror
            </div>

            {{-- Upload Gambar (custom button) --}}
            <div class="form-group">
                <label>Upload Gambar Baru</label>

                {{-- input asli disembunyikan, label jadi tombol (lebih rapi & tidak transparan) --}}
                <input
                    type="file"
                    id="gambar"
                    name="gambar"
                    accept="image/png,image/jpeg,image/jpg,image/gif"
                    style="display:none"
                    onchange="onPickImage(event)">

                <div class="file-row">
                    <label for="gambar" class="btn-file">
                        Pilih File
                    </label>

                    <span id="fileName" class="file-name">
                        Belum ada file dipilih
                    </span>
                </div>

                <div class="hint">Format: JPG, PNG, GIF | Ukuran maksimal: 2MB</div>

                @if($destinasi->gambar)
                <div class="file-preview">
                    <p><strong>Gambar Saat Ini:</strong></p>
                    <img src="{{ $destinasi->gambar_url }}" alt="{{ $destinasi->nama }}">
                </div>
                @endif

                <div class="file-preview" id="preview" style="display:none;">
                    <p><strong>Pratinjau Gambar Baru:</strong></p>
                    <img id="previewImage" src="" alt="Preview">
                </div>

                @error('gambar')<span class="error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="budget_min">Budget Minimum (Rp) *</label>
                <input type="number" id="budget_min" name="budget_min" required value="{{ old('budget_min', $destinasi->budget_min) }}">
                @error('budget_min')<span class="error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="budget_max">Budget Maksimum (Rp) *</label>
                <input type="number" id="budget_max" name="budget_max" required value="{{ old('budget_max', $destinasi->budget_max) }}">
                @error('budget_max')<span class="error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="musim_terbaik">Musim Terbaik *</label>
                <input type="text" id="musim_terbaik" name="musim_terbaik" required value="{{ old('musim_terbaik', $destinasi->musim_terbaik) }}">
                @error('musim_terbaik')<span class="error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="fasilitas">Fasilitas</label>
                <textarea id="fasilitas" name="fasilitas">{{ old('fasilitas', $destinasi->fasilitas) }}</textarea>
                @error('fasilitas')<span class="error">{{ $message }}</span>@enderror
            </div>

            <div class="button-group">
                <button type="submit" class="btn btn-primary">Update Destinasi</button>
                <a href="{{ route('admin.destinasi.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>

    <script>
        function onPickImage(event) {
            const file = event.target.files && event.target.files[0] ? event.target.files[0] : null;

            const fileNameEl = document.getElementById('fileName');
            const previewWrap = document.getElementById('preview');
            const previewImg = document.getElementById('previewImage');

            if (!file) {
                fileNameEl.textContent = 'Belum ada file dipilih';
                previewWrap.style.display = 'none';
                previewImg.src = '';
                return;
            }

            // tampilkan nama file
            fileNameEl.textContent = file.name;

            // validasi client sederhana (server tetap wajib validasi juga)
            const maxBytes = 2 * 1024 * 1024; // 2MB
            const allowed = ['image/png', 'image/jpeg', 'image/jpg', 'image/gif'];

            if (!allowed.includes(file.type)) {
                alert('Format file harus JPG/JPEG/PNG/GIF');
                event.target.value = '';
                fileNameEl.textContent = 'Belum ada file dipilih';
                previewWrap.style.display = 'none';
                return;
            }

            if (file.size > maxBytes) {
                alert('Ukuran file maksimal 2MB');
                event.target.value = '';
                fileNameEl.textContent = 'Belum ada file dipilih';
                previewWrap.style.display = 'none';
                return;
            }

            // preview
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                previewWrap.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    </script>
</body>

</html>