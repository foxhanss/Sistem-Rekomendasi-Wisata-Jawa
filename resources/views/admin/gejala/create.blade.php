<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Gejala</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f3f4f6;
        }

        .navbar {
            background: #667eea;
            color: white;
            padding: 1rem 2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .container {
            max-width: 700px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .form-card {
            background: white;
            border-radius: 0.75rem;
            padding: 2rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #1f2937;
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #1f2937;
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
            font-family: inherit;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .help-text {
            font-size: 0.875rem;
            color: #6b7280;
            margin-top: 0.25rem;
        }

        .button-group {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        button,
        .btn {
            flex: 1;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 0.375rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            transition: all 0.3s;
        }

        .btn-primary {
            background: #3b82f6;
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .btn-secondary {
            background-color: #e5e7eb;
            color: #374151;
        }

        .btn-secondary:hover {
            background-color: #d1d5db;
        }

        .error {
            color: #dc2626;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        .errors-alert {
            background-color: #fee2e2;
            border: 1px solid #fecaca;
            color: #991b1b;
            padding: 1rem;
            border-radius: 0.375rem;
            margin-bottom: 1.5rem;
        }

        .errors-alert ul {
            list-style: none;
            padding-left: 0;
        }

        .errors-alert li {
            padding: 0.25rem 0;
        }

        .errors-alert li:before {
            content: "⚠ ";
        }
    </style>
</head>

<body>
    <div class="navbar">
        <h2>Tambah Gejala/Preferensi Baru</h2>
    </div>

    <div class="container">
        <div class="form-card">
            @if ($errors->any())
            <div class="errors-alert">
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <h1>Form Tambah Gejala</h1>

            <form action="{{ route('admin.gejala.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="kode">Kode Gejala *</label>
                    <input type="text" id="kode" name="kode" required value="{{ old('kode') }}" placeholder="Contoh: K-P1, K-J1, dll">
                    <div class="help-text">Gunakan format unik untuk mengidentifikasi gejala</div>
                    @error('kode')<span class="error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="nama">Nama Gejala *</label>
                    <input type="text" id="nama" name="nama" required value="{{ old('nama') }}" placeholder="Contoh: Jawa Barat, Gunung, Outdoor, dst">
                    @error('nama')<span class="error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="pertanyaan">Pertanyaan *</label>
                    <textarea id="pertanyaan" name="pertanyaan" required placeholder="Contoh: Pilih provinsi tujuan wisata:">{{ old('pertanyaan') }}</textarea>
                    @error('pertanyaan')<span class="error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="kriteria_kategori_id">Kategori Gejala *</label>
                    <select id="kriteria_kategori_id" name="kriteria_kategori_id" required>
                        <option value="">-- Pilih Kategori --</option>

                        @foreach($kategoriList as $kat)
                        <option value="{{ $kat->id }}" {{ (string)old('kriteria_kategori_id') === (string)$kat->id ? 'selected' : '' }}>
                            {{ $kat->nama_tampil ?? $kat->nama ?? $kat->kode }}
                        </option>
                        @endforeach
                    </select>
                    @error('kriteria_kategori_id')<span class="error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="urutan">Urutan Pertanyaan *</label>
                    <input type="number" id="urutan" name="urutan" required value="{{ old('urutan') }}" min="1" max="100" placeholder="Contoh: 1, 2, 3, dst">
                    <div class="help-text">Urutan menentukan pertanyaan mana yang akan ditampilkan terlebih dahulu</div>
                    @error('urutan')<span class="error">{{ $message }}</span>@enderror
                </div>

                <div class="button-group">
                    <button type="submit" class="btn btn-primary">Simpan Gejala</button>
                    <a href="{{ route('admin.gejala.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
