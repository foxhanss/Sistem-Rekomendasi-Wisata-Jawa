<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Konsultasi</title>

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

        .navbar h2 {
            color: white;
        }

        .container {
            max-width: 900px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .card {
            background: white;
            border-radius: 0.75rem;
            padding: 2rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            margin-bottom: 1.5rem;
        }

        h1 {
            color: #1f2937;
            margin-bottom: 1.5rem;
            font-size: 1.75rem;
        }

        h2 {
            color: #1f2937;
            margin-bottom: 1rem;
            font-size: 1.25rem;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 0.5rem;
        }

        .info-group {
            margin-bottom: 1.5rem;
        }

        .info-label {
            color: #6b7280;
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 0.25rem;
        }

        .info-value {
            color: #1f2937;
            font-size: 1rem;
        }

        .badge {
            display: inline-block;
            padding: 0.5rem 1rem;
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

        .progress-bar {
            width: 100%;
            height: 30px;
            background-color: #e5e7eb;
            border-radius: 0.375rem;
            overflow: hidden;
            margin-top: 0.5rem;
        }

        .progress-fill {
            height: 100%;
            background: #3b82f6;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 0.875rem;
        }

        .gejala-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-top: 1rem;
        }

        .gejala-tag {
            background-color: #f3f4f6;
            color: #1f2937;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            font-size: 0.875rem;
            border: 1px solid #d1d5db;
        }

        .destinasi-info {
            background: #667eea;
            color: white;
            border-radius: 0.75rem;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .destinasi-info h2 {
            color: white;
            border-bottom-color: rgba(255, 255, 255, 0.3);
        }

        .destinasi-info .info-label {
            color: rgba(255, 255, 255, 0.8);
        }

        .destinasi-info .info-value {
            color: white;
        }

        .button-group {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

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

        .btn-secondary {
            background-color: #e5e7eb;
            color: #374151;
        }

        .btn-secondary:hover {
            background-color: #d1d5db;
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

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }
    </style>
</head>

<body>

    <div class="navbar">
        <h2>Detail Konsultasi</h2>
    </div>


    <div class="container">

        {{--INFO PENGGUNA DAN KONSULTASI--}}
        <div class="card">

            <h1>
                Ringkasan Konsultasi
            </h1>

            <div class="detail-grid">

                {{-- Pengguna --}}
                <div class="info-group">
                    <div class="info-label">
                        Pengguna
                    </div>

                    <div class="info-value">
                        <strong>
                            {{ $konsultasi->pengguna->name ?? 'Pengguna Terhapus' }}
                        </strong>

                        <br>

                        <small>
                            {{ $konsultasi->pengguna->email ?? '-' }}
                        </small>
                    </div>
                </div>


                {{-- Tanggal Konsultasi --}}
                <div class="info-group">

                    <div class="info-label">
                        Tanggal Konsultasi
                    </div>

                    <div class="info-value">
                        {{ $konsultasi->created_at->format('d MMMM Y H:i') }}
                    </div>

                </div>


                {{-- Metode Inferensi --}}
                <div class="info-group">

                    <div class="info-label">
                        Metode Inferensi
                    </div>

                    <div class="info-value">

                        @if($konsultasi->metode_inferensi === 'forward-chaining')

                        <span class="badge badge-success">
                            Forward Chaining
                        </span>

                        @elseif($konsultasi->metode_inferensi === 'backward-chaining')

                        <span class="badge badge-info">
                            Backward Chaining
                        </span>

                        @else

                        <span class="badge badge-primary">
                            {{ $konsultasi->metode_inferensi ?? 'Tidak diketahui' }}
                        </span>

                        @endif

                    </div>

                </div>

            </div>

        </div>



        {{--INFO DESTINASI--}}
        <div class="destinasi-info">

            <h2>
                Destinasi Rekomendasi
            </h2>

            <div class="detail-grid">

                {{-- Nama Destinasi --}}
                <div class="info-group">

                    <div class="info-label">
                        Nama Destinasi
                    </div>

                    <div class="info-value">
                        {{ $konsultasi->destinasi->nama }}
                    </div>

                </div>


                {{-- Lokasi --}}
                <div class="info-group">

                    <div class="info-label">
                        Lokasi
                    </div>

                    <div class="info-value">
                        {{ $konsultasi->destinasi->lokasi }}
                    </div>

                </div>


                {{-- Kategori --}}
                <div class="info-group">

                    <div class="info-label">
                        Kategori
                    </div>

                    <div class="info-value">
                        {{ $konsultasi->destinasi->kategori->nama }}
                    </div>

                </div>

            </div>


            {{-- Deskripsi --}}
            <div
                class="info-group"
                style="margin-top: 1.5rem;">

                <div class="info-label">
                    Deskripsi
                </div>

                <div class="info-value">
                    {{ $konsultasi->destinasi->deskripsi }}
                </div>

            </div>


            {{-- Budget Perjalanan --}}
            <div
                class="info-group"
                style="margin-top: 1rem;">

                <div class="info-label">
                    Budget Perjalanan
                </div>

                <div class="info-value">

                    Rp
                    {{ number_format($konsultasi->destinasi->budget_min, 0, ',', '.') }}

                    -

                    Rp
                    {{ number_format($konsultasi->destinasi->budget_max, 0, ',', '.') }}

                </div>

            </div>


            {{-- Musim Terbaik --}}
            <div
                class="info-group"
                style="margin-top: 1rem;">

                <div class="info-label">
                    Musim Terbaik
                </div>

                <div class="info-value">
                    {{ $konsultasi->destinasi->musim_terbaik }}
                </div>

            </div>

        </div>



        {{--FAKTOR KEPASTIAN--}}
        <div class="card">

            <h2>
                Tingkat Kepercayaan Rekomendasi
            </h2>

            <div class="info-group">

                <div class="info-label">
                    Faktor Kepastian
                </div>

                <div class="progress-bar">

                    <div
                        class="progress-fill"
                        style="width: {{ $konsultasi->faktor_kepastian * 100 }}%;">

                        {{ round($konsultasi->faktor_kepastian * 100) }}%

                    </div>

                </div>

            </div>


            <p
                style="
                    margin-top: 1rem;
                    color: #6b7280;
                    font-size: 0.875rem;
                ">

                Semakin tinggi persentase, semakin yakin sistem dengan rekomendasi ini.

                @if($konsultasi->faktor_kepastian >= 0.8)

                Rekomendasi sangat baik

                @elseif($konsultasi->faktor_kepastian >= 0.5)

                Rekomendasi cukup baik

                @else

                Rekomendasi lemah

                @endif

            </p>

        </div>



        {{-- GEJALA / PREFERENSI--}}
        <div class="card">

            <h2>
                Gejala/Preferensi yang Cocok
            </h2>

            @if($konsultasi->gejala->count() > 0)

            <div class="gejala-tags">

                @foreach($konsultasi->gejala as $gejala)

                <div class="gejala-tag">

                    <strong>
                        {{ $gejala->nama }}
                    </strong>

                    <br>

                    <small>
                        {{ $gejala->kode }}
                    </small>

                </div>

                @endforeach

            </div>

            @else

            <p style="color: #9ca3af;">
                Tidak ada gejala tercatat
            </p>

            @endif

        </div>



        {{-- TOMBOL KEMBALI --}}
        <div class="button-group">

            <a
                href="{{ route('admin.konsultasi.index') }}"
                class="btn btn-secondary">

                Kembali ke Daftar Konsultasi

            </a>

        </div>

    </div>

</body>

</html>