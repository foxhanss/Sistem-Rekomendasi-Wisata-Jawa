<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>History Konsultasi</title>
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

        .navbar {
            background: #667eea;
            color: white;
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
        }

        tbody tr:hover {
            background-color: #f9fafb;
        }

        .badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .badge-primary {
            background-color: #dbeafe;
            color: #1e40af;
        }

        .badge-success {
            background-color: #d1fae5;
            color: #047857;
        }

        .badge-info {
            background-color: #cffafe;
            color: #0369a1;
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .btn-view,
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

        .btn-view {
            background-color: #3b82f6;
            color: white;
        }

        .btn-view:hover {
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

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 0.75rem;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .stat-label {
            color: #6b7280;
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: bold;
            color: #3b82f6;
        }
    </style>
</head>

<body>
    <div class="navbar">
        <h2>History Konsultasi Pengguna</h2>
        <a href="{{ route('admin.dashboard') }}" class="navbar-link">Kembali ke Dashboard</a>
    </div>

    <div class="container">
        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        <h1>Daftar Konsultasi</h1>

        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-label">Total Konsultasi</div>
                <div class="stat-value">{{ \App\Models\Konsultasi::count() }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Metode Forward Chaining</div>
                <div class="stat-value">{{ \App\Models\Konsultasi::where('metode_inferensi', 'forward-chaining')->count() }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Metode Backward Chaining</div>
                <div class="stat-value">{{ \App\Models\Konsultasi::where('metode_inferensi', 'backward-chaining')->count() }}</div>
            </div>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th style="width: 100px;">No</th>
                        <th style="width: 150px;">Pengguna</th>
                        <th style="width: 200px;">Destinasi Rekomendasi</th>
                        <th style="width: 120px;">Metode</th>
                        <th style="width: 120px;">Faktor Kepastian</th>
                        <th style="width: 150px;">Tanggal Konsultasi</th>
                        <th style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($konsultasi as $index => $item)
                    <tr>
                        <td>
                            <span class="badge badge-primary">{{ ($konsultasi->currentPage() - 1) * $konsultasi->perPage() + $index + 1 }}</span>
                        </td>
                        <td>
                            <strong>{{ $item->pengguna->name ?? 'Pengguna Terhapus' }}</strong>
                            <br>
                            <small style="color: #6b7280;">{{ $item->pengguna->email ?? '-' }}</small>
                        </td>
                        <td>
                            <strong>{{ $item->destinasi->nama ?? 'Destinasi terhapus' }}</strong>
                            <br>
                            <small style="color:#6b7280;">{{ $item->destinasi->lokasi ?? '-' }}</small>

                        </td>
                        <td>
                            @if($item->metode_inferensi === 'forward-chaining')
                            <span class="badge badge-success">Forward</span>
                            @elseif($item->metode_inferensi === 'backward-chaining')
                            <span class="badge badge-info">Backward</span>
                            @else
                            <span class="badge badge-primary">{{ $item->metode_inferensi }}</span>
                            @endif

                        </td>
                        <td>
                            <strong>{{ round($item->faktor_kepastian * 100) }}%</strong>
                        </td>
                        <td>
                            <small>{{ $item->created_at->format('d M Y H:i') }}</small>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('admin.konsultasi.show', $item->id) }}" class="btn-view">Lihat Detail</a>
                                <form action="{{ route('admin.konsultasi.destroy', $item->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 2rem; color: #9ca3af;">
                            Belum ada data konsultasi
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $konsultasi->links() }}
        </div>

    </div>
</body>

</html>