<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>500 - Server Error</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
            color: white;
        }

        .container {
            text-align: center;
        }

        .error-code {
            font-size: 6rem;
            font-weight: bold;
        }

        h1 {
            font-size: 2rem;
            margin: 1rem 0;
        }

        p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .btn {
            display: inline-block;
            background: white;
            color: #667eea;
            padding: 1rem 2rem;
            border-radius: 0.5rem;
            text-decoration: none;
            font-weight: 600;
            margin-top: 1.5rem;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="error-code">❌ 500</div>
        <h1>Terjadi Kesalahan Server</h1>
        <p>Maaf, terjadi kesalahan pada server kami. Tim kami sedang memperbaikinya.</p>
        <a href="{{ route('beranda') }}" class="btn">← Kembali ke Beranda</a>
    </div>
</body>

</html>