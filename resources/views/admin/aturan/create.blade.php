<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Aturan</title>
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
            max-width: 900px;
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
        select:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .help-text {
            font-size: 0.875rem;
            color: #6b7280;
            margin-top: 0.25rem;
        }

        .checkbox-group {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            padding: 1rem;
            background-color: #f9fafb;
            border-radius: 0.375rem;
            border: 1px solid #e5e7eb;
        }

        .checkbox-item {
            display: flex;
            align-items: flex-start;
            gap: 0.5rem;
        }

        .checkbox-item input[type="checkbox"] {
            width: auto;
            margin-top: 0.25rem;
            cursor: pointer;
        }

        .checkbox-item label {
            margin: 0;
            font-weight: 400;
            cursor: pointer;
        }

        .checkbox-item small {
            display: block;
            color: #6b7280;
            font-size: 0.75rem;
            margin-top: 0.25rem;
        }

        .selected-gejala {
            background-color: #f0fdf4;
            border: 1px solid #dcfce7;
            border-radius: 0.375rem;
            padding: 1rem;
            margin-top: 1rem;
        }

        .selected-gejala h4 {
            color: #15803d;
            margin-bottom: 0.5rem;
        }

        .gejala-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .gejala-tag {
            background-color: #dcfce7;
            color: #15803d;
            padding: 0.5rem 1rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 500;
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

        .header-kategori {
            grid-column: 1 / -1;
            background-color: #e5e7eb;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            margin: 0.5rem 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .header-kategori select {
            width: auto;
            padding: 0.35rem 0.5rem;
        }
    </style>
</head>

<body>
    <div class="navbar">
        <h2>Tambah Aturan Sistem Pakar Baru</h2>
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

            <h1>Form Tambah Aturan</h1>

            <form action="{{ route('admin.aturan.store') }}" method="POST" id="formAturan">
                @csrf

                <div class="form-group">
                    <label for="destinasi_id">Destinasi Wisata Target *</label>
                    <select id="destinasi_id" name="destinasi_id" required>
                        <option value="">-- Pilih Destinasi --</option>
                        @foreach($destinasi as $d)
                        <option value="{{ $d->id }}" {{ old('destinasi_id') == $d->id ? 'selected' : '' }}>
                            {{ $d->nama }} ({{ $d->kategori->nama ?? '-' }})
                        </option>
                        @endforeach
                    </select>
                    <div class="help-text">Pilih destinasi wisata yang akan direkomendasikan jika aturan ini terpenuhi</div>
                    @error('destinasi_id')<span class="error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="faktor_kepastian">Faktor Kepastian (0.0 - 1.0) *</label>
                    <input type="number" id="faktor_kepastian" name="faktor_kepastian" required
                        value="{{ old('faktor_kepastian', 1.0) }}" min="0" max="1" step="0.1">
                    <div class="help-text">0.0 = Sangat Tidak Yakin | 0.5 = Ragu-ragu | 1.0 = Sangat Yakin</div>
                    @error('faktor_kepastian')<span class="error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label>Pilih Gejala/Kondisi Yang Harus Terpenuhi *</label>
                    <div class="help-text">Minimal pilih 1 gejala untuk aturan ini</div>

                    <div class="checkbox-group" id="gejalaList">
                        @php
                        $grouped = $gejala->groupBy('kriteria_kategori_id');
                        @endphp

                        @foreach($grouped as $katId => $items)
                        @php
                        $katNama = data_get($items->first(), 'kriteriaKategori.nama_tampil', 'Tanpa Kategori');
                        $terpilih = old("gejala_by_kategori.$katId", $gejalaTerpilihByKategori[$katId] ?? []);
                        $opGrup = old("grup_operator.$katId", $grupOperatorByKategori[$katId] ?? 'OR');
                        @endphp

                        <div class="header-kategori">
                            <strong>{{ $katNama }}</strong>

                            <span>
                                Operator:
                                <select name="grup_operator[{{ $katId }}]">
                                    <option value="OR" {{ $opGrup === 'OR' ? 'selected' : '' }}>OR</option>
                                    <option value="AND" {{ $opGrup === 'AND' ? 'selected' : '' }}>AND</option>
                                </select>
                            </span>
                        </div>

                        @foreach($items as $g)
                        <div class="checkbox-item">
                            <input type="checkbox"
                                id="gejala_{{ $g->id }}"
                                name="gejala_by_kategori[{{ $katId }}][]"
                                value="{{ $g->id }}"
                                class="gejala-checkbox"
                                {{ in_array($g->id, $terpilih) ? 'checked' : '' }}>
                            <label for="gejala_{{ $g->id }}">
                                <strong>{{ $g->nama }}</strong>
                                <small>{{ $g->kode }}</small>
                            </label>
                        </div>
                        @endforeach
                        @endforeach
                    </div>

                    @error('gejala_by_kategori')<span class="error">{{ $message }}</span>@enderror
                </div>

                <div class="selected-gejala" id="selectedGejala" style="display: none;">
                    <h4>✅ Gejala Yang Dipilih:</h4>
                    <div class="gejala-tags" id="selectedGejalaList"></div>
                </div>

                <div class="button-group">
                    <button type="submit" class="btn btn-primary">Simpan Aturan</button>
                    <a href="{{ route('admin.aturan.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        const gejalaNamesMap = @json($gejala->pluck('nama', 'id')->toArray());

        function updateSelectedGejala() {
            const checkboxes = document.querySelectorAll('.gejala-checkbox:checked');
            const selectedList = document.getElementById('selectedGejalaList');
            const container = document.getElementById('selectedGejala');

            selectedList.innerHTML = '';

            if (checkboxes.length > 0) {
                container.style.display = 'block';
                checkboxes.forEach(cb => {
                    const tag = document.createElement('span');
                    tag.className = 'gejala-tag';
                    tag.textContent = gejalaNamesMap[cb.value] ?? cb.value;
                    selectedList.appendChild(tag);
                });
            } else {
                container.style.display = 'none';
            }
        }

        document.querySelectorAll('.gejala-checkbox').forEach(cb => {
            cb.addEventListener('change', updateSelectedGejala);
        });

        updateSelectedGejala();

        document.getElementById('formAturan').addEventListener('submit', function(e) {
            const checked = document.querySelectorAll('.gejala-checkbox:checked');
            if (checked.length === 0) {
                e.preventDefault();
                alert('Minimal pilih 1 gejala untuk aturan ini!');
            }
        });
    </script>
</body>

</html>
