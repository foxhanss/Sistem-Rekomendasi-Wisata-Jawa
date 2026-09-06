<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Aturan Sistem Pakar</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f3f4f6;
            color: #111827;
        }

        .navbar {
            background: #667eea;
            color: #fff;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar-link {
            color: white;
            text-decoration: none;
            padding: 0.6rem 1rem;
            border: 1px solid rgba(255, 255, 255, 0.45);
            border-radius: 0.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .navbar-link:hover {
            background-color: white;
            color: #667eea;
            border-color: white;
        }

        .container {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        h1 {
            color: #1f2937;
            margin-bottom: 1.5rem;
            font-size: 2rem;
        }

        .header-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            gap: 1rem;
        }

        .btn-create {
            background: #10b981;
            color: #fff;
            padding: .75rem 1.5rem;
            border: none;
            border-radius: .5rem;
            text-decoration: none;
            display: inline-block;
            font-weight: 700;
            cursor: pointer;
            transition: transform .3s, box-shadow .3s;
            white-space: nowrap;
        }

        .btn-create:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, .15);
        }

        .alert {
            padding: 1rem;
            border-radius: .5rem;
            margin-bottom: 1.5rem;
        }

        .alert-success {
            background-color: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .table-wrapper {
            background: #fff;
            border-radius: .75rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .1);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background-color: #f3f4f6;
        }

        th {
            padding: 1rem;
            text-align: left;
            font-weight: 700;
            color: #1f2937;
            border-bottom: 2px solid #e5e7eb;
            white-space: nowrap;
        }

        td {
            padding: 1rem;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: top;
        }

        tbody tr:hover {
            background-color: #f9fafb;
        }

        .badge {
            display: inline-block;
            padding: .25rem .75rem;
            border-radius: 9999px;
            font-size: .75rem;
            font-weight: 800;
            line-height: 1.2;
            white-space: nowrap;
        }

        .badge-success {
            background: #d1fae5;
            color: #047857;
        }

        .rule-sub {
            color: #6b7280;
            font-size: .875rem;
        }

        .action-buttons {
            display: flex;
            gap: .5rem;
            flex-wrap: wrap;
        }

        .btn-edit,
        .btn-delete {
            padding: .5rem 1rem;
            border: none;
            border-radius: .375rem;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: .875rem;
            transition: all .3s;
            white-space: nowrap;
        }

        .btn-edit {
            background: #3b82f6;
            color: #fff;
        }

        .btn-edit:hover {
            background: #2563eb;
            transform: translateY(-1px);
        }

        .btn-delete {
            background: #ef4444;
            color: #fff;
        }

        .btn-delete:hover {
            background: #dc2626;
            transform: translateY(-1px);
        }

        .pagination {
            display: flex;
            justify-content: center;
            gap: .5rem;
            margin-top: 2rem;
        }

        /* === UI gejala: 1 blok tags hijau (gabungan) seperti edit.blade.php === */
        .gejala-cell {
            min-width: 520px;
        }

        .gejala-tags {
            display: flex;
            flex-wrap: wrap;
            gap: .5rem;
            padding: .75rem;
            background: #f0fdf4;
            border: 1px solid #dcfce7;
            border-radius: .5rem;
        }

        .gejala-tag {
            background: #dcfce7;
            color: #15803d;
            padding: .45rem .9rem;
            border-radius: 9999px;
            font-size: .85rem;
            font-weight: 600;
        }

        .empty-text {
            color: #9ca3af;
            font-size: .9rem;
            padding: .25rem 0;
        }
    </style>
</head>

<body>
    <div class="navbar">
        <h2>Kelola Aturan Sistem Pakar</h2>
        <a href="{{ route('admin.dashboard') }}" class="navbar-link">
            Kembali ke Dashboard
        </a>
    </div>

    <div class="container">
        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        <div class="header-actions">
            <h1>Daftar Aturan</h1>
            <a href="{{ route('admin.aturan.create') }}" class="btn-create">+ Tambah Aturan</a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th style="width: 300px;">Destinasi Wisata</th>
                        <th style="width: 170px;">Faktor Kepastian</th>
                        <th class="gejala-cell">Gejala/Kondisi</th>
                        <th style="width: 160px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($aturan as $item)
                    @php
                    // Ambil semua gejala dari semua grup -> items -> gejala
                    $tags = collect();

                    foreach (($item->grup ?? collect()) as $grup) {
                    foreach (($grup->items ?? collect()) as $it) {
                    $nama = data_get($it, 'gejala.nama');
                    if ($nama) $tags->push($nama);
                    }
                    }

                    // rapihin: hilangkan duplikat + urutkan
                    $tags = $tags->unique()->sort()->values();
                    @endphp

                    <tr>
                        <td>
                            <div style="font-weight:800;">
                                {{ $item->destinasi->nama ?? '-' }}
                            </div>
                            <div class="rule-sub">
                                {{ $item->destinasi->lokasi ?? '-' }}
                            </div>
                        </td>

                        <td>
                            <span class="badge badge-success">
                                {{ round(((float)($item->faktor_kepastian ?? 0)) * 100) }}%
                            </span>
                        </td>

                        <td class="gejala-cell">
                            <div class="gejala-tags">
                                @forelse($tags as $t)
                                <span class="gejala-tag">{{ $t }}</span>
                                @empty
                                <span class="empty-text">-</span>
                                @endforelse
                            </div>
                        </td>

                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('admin.aturan.edit', $item->id) }}" class="btn-edit">Edit</a>

                                <form action="{{ route('admin.aturan.destroy', $item->id) }}"
                                    method="POST"
                                    style="display:inline;"
                                    onsubmit="return confirm('Yakin ingin menghapus aturan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align:center; padding:2rem; color:#9ca3af;">
                            Belum ada aturan.
                            <a href="{{ route('admin.aturan.create') }}" style="color:#3b82f6; text-decoration:none;">Tambah sekarang</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            @if(method_exists($aturan, 'links'))
            {{ $aturan->onEachSide(1)->links('vendor.pagination.admin') }}
            @endif
        </div>
    </div>
</body>

</html>