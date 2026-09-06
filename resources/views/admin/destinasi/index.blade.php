<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Destinasi</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f3f4f6;
            color: #333;
        }

        /* Navbar */
        .navbar {
            background: #667eea;
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar a {
            color: white;
            text-decoration: none;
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
            max-width: 1200px;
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
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 0.5rem;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s, box-shadow 0.3s;
            white-space: nowrap;
        }

        .btn-create:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .alert {
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .alert-success {
            background-color: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        /* Search */
        .search-wrapper {
            margin-bottom: 2rem;
        }

        .search-label {
            display: block;
            color: #374151;
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .search-form {
            display: flex;
            gap: 0.75rem;
            align-items: center;
        }

        .search-input {
            flex: 1;
            width: 100%;
            height: 48px;
            padding: 0 1rem;
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            background-color: white;
            color: #1f2937;
            font-size: 0.95rem;
            outline: none;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .search-input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }

        .search-actions {
            display: flex;
            gap: 0.5rem;
        }

        .btn-search {
            height: 48px;
            padding: 0 1.5rem;
            border: none;
            border-radius: 0.375rem;
            background-color: #3b82f6;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-search:hover {
            background-color: #2563eb;
            transform: translateY(-1px);
        }

        .btn-reset {
            height: 48px;
            padding: 0 1.5rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #e5e7eb;
            border-radius: 0.375rem;
            background-color: white;
            color: #1f2937;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
        }

        .btn-reset:hover {
            background-color: #f3f4f6;
        }

        .search-result {
            margin-top: 0.75rem;
            color: #6b7280;
            font-size: 0.875rem;
        }

        .search-result span {
            font-weight: 600;
            color: #1f2937;
        }

        .search-result a {
            color: #3b82f6;
            text-decoration: none;
        }

        .search-result a:hover {
            text-decoration: underline;
        }

        /* Table */
        .table-wrapper {
            background: white;
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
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
            font-weight: 600;
            color: #1f2937;
            border-bottom: 2px solid #e5e7eb;
        }

        td {
            padding: 1rem;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: middle;
        }

        tbody tr:hover {
            background-color: #f9fafb;
        }

        /* Image */
        .thumbnail {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 0.375rem;
            background-color: #e5e7eb;
            display: block;
        }

        .no-image {
            width: 80px;
            height: 80px;
            border-radius: 0.375rem;
            background-color: #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #9ca3af;
            font-size: 0.75rem;
            text-align: center;
        }

        /* Badge */
        .badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .badge-primary {
            background-color: #dbeafe;
            color: #1e40af;
        }

        /* Actions */
        .action-buttons {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }

        .btn-edit,
        .btn-delete {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 0.375rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 0.875rem;
            transition: all 0.3s;
        }

        .btn-edit {
            background-color: #3b82f6;
            color: white;
        }

        .btn-edit:hover {
            background-color: #2563eb;
            transform: translateY(-1px);
        }

        .btn-delete {
            background-color: #ef4444;
            color: white;
        }

        .btn-delete:hover {
            background-color: #dc2626;
            transform: translateY(-1px);
        }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 2rem;
            color: #9ca3af;
        }

        .empty-state a {
            color: #3b82f6;
            text-decoration: none;
        }

        .empty-state a:hover {
            text-decoration: underline;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 2rem;
        }

        .pagination a,
        .pagination span {
            padding: 0.5rem 1rem;
            border: 1px solid #e5e7eb;
            border-radius: 0.375rem;
            text-decoration: none;
            color: #1f2937;
        }

        .pagination a:hover {
            background-color: #f3f4f6;
        }

        .pagination .active {
            background-color: #3b82f6;
            color: white;
            border-color: #3b82f6;
        }

        .back-link {
            color: #3b82f6;
            text-decoration: none;
            margin-top: 2rem;
            display: inline-block;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 640px) {

            .header-actions {
                flex-direction: column;
                align-items: flex-start;
            }

            .search-form {
                flex-direction: column;
                align-items: stretch;
            }

            .search-actions {
                width: 100%;
            }

            .btn-search,
            .btn-reset {
                flex: 1;
            }

            .action-buttons {
                flex-direction: column;
                align-items: stretch;
            }
        }
    </style>
</head>

<body>

    {{-- Navbar --}}
    <div class="navbar">
        <h2>Kelola Destinasi Wisata</h2>

        <a
            href="{{ route('admin.dashboard') }}"
            class="navbar-link">
            Kembali ke Dashboard
        </a>
    </div>


    <div class="container">

        {{-- Alert --}}
        @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

        @endif


        {{-- Header --}}
        <div class="header-actions">

            <h1>
                Daftar Destinasi
            </h1>

            <a
                href="{{ route('admin.destinasi.create') }}"
                class="btn-create">

                + Tambah Destinasi Baru

            </a>

        </div>


        {{-- Search --}}
        <div class="search-wrapper">

            <label class="search-label">
                Pencarian
            </label>

            <form
                method="GET"
                action="{{ route('admin.destinasi.index') }}"
                class="search-form">

                <input
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari destinasi..."
                    class="search-input">

                <div class="search-actions">

                    <button
                        type="submit"
                        class="btn-search">
                        Cari
                    </button>

                    <a
                        href="{{ route('admin.destinasi.index') }}"
                        class="btn-reset">
                        Reset
                    </a>

                </div>

            </form>


            @if(request()->filled('q'))

            <div class="search-result">

                Menampilkan hasil untuk:

                <span>
                    "{{ request('q') }}"
                </span>

                <a
                    href="{{ route('admin.destinasi.index') }}"
                    style="margin-left: 0.25rem;">
                    Reset pencarian
                </a>

            </div>

            @endif

        </div>


        {{-- Table --}}
        <div class="table-wrapper">

            <table>

                <thead>

                    <tr>

                        <th style="width: 110px;">
                            Gambar
                        </th>

                        <th style="width: 220px;">
                            Nama
                        </th>

                        <th style="width: 180px;">
                            Kategori
                        </th>

                        <th>
                            Lokasi
                        </th>

                        <th style="width: 220px;">
                            Budget
                        </th>

                        <th style="width: 180px;">
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($destinasi as $item)

                    <tr>

                        {{-- Gambar --}}
                        <td>

                            @if($item->gambar)

                            <img
                                src="{{ $item->gambar_url }}"
                                alt="{{ $item->nama }}"
                                class="thumbnail">

                            @else

                            <div class="no-image">
                                No Image
                            </div>

                            @endif

                        </td>


                        {{-- Nama --}}
                        <td>

                            <strong>
                                {{ $item->nama }}
                            </strong>

                        </td>


                        {{-- Kategori --}}
                        <td>

                            <span class="badge badge-primary">
                                {{ $item->kategori->nama ?? '-' }}
                            </span>

                        </td>


                        {{-- Lokasi --}}
                        <td>
                            {{ $item->lokasi }}
                        </td>


                        {{-- Budget --}}
                        <td>

                            Rp
                            {{ number_format($item->budget_min, 0, ',', '.') }}

                            -

                            Rp
                            {{ number_format($item->budget_max, 0, ',', '.') }}

                        </td>


                        {{-- Aksi --}}
                        <td>

                            <div class="action-buttons">

                                <a
                                    href="{{ route('admin.destinasi.edit', $item->id) }}"
                                    class="btn-edit">
                                    Edit
                                </a>


                                <form
                                    action="{{ route('admin.destinasi.destroy', $item->id) }}"
                                    method="POST"
                                    style="display: inline;"
                                    onsubmit="return confirm('Yakin ingin menghapus?')">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn-delete">
                                        Hapus
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td
                            colspan="6"
                            class="empty-state">

                            @if(request()->filled('q'))

                            Data destinasi tidak ditemukan untuk pencarian

                            <strong>
                                "{{ request('q') }}"
                            </strong>.

                            <a href="{{ route('admin.destinasi.index') }}">
                                Reset pencarian
                            </a>

                            @else

                            Data destinasi belum ada.

                            <a href="{{ route('admin.destinasi.create') }}">
                                Tambah sekarang
                            </a>

                            @endif

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- Pagination --}}
        <div class="pagination">

            @if(method_exists($destinasi, 'links'))

                {{ $destinasi->withQueryString()->onEachSide(1)->links('vendor.pagination.admin') }}

            @endif

        </div>

    </div>

</body>

</html>