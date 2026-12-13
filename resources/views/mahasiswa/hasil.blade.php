
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Data Mahasiswa</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            background: white;
            width: 420px;
            max-width: 92%;
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 8px 25px rgba(0,0,0,.08);
        }

        h2 {
            color: #1e293b;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .data {
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
        }

        .label {
            font-size: 13px;
            color: #64748b;
        }

        .value {
            font-size: 17px;
            color: #1e293b;
            font-weight: bold;
            margin-top: 7px;
            word-break: break-word;
        }

        .back {
            display: block;
            text-align: center;
            text-decoration: none;
            background: #2563eb;
            color: white;
            padding: 12px;
            border-radius: 7px;
            margin-top: 20px;
        }

        .reset {
            width: 100%;
            background: #dc2626;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 7px;
            margin-top: 10px;
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Data Berhasil Disimpan</h2>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <p>Berikut merupakan data mahasiswa yang tersimpan dalam session.</p>

    <div class="data">
        <div class="label">Nama Lengkap</div>

        <div class="value">
            {{ $mahasiswa['nama'] }}
        </div>
    </div>

    <div class="data">
        <div class="label">Nomor Induk Mahasiswa</div>

        <div class="value">
            {{ $mahasiswa['nim'] }}
        </div>
    </div>

    <a href="{{ route('mahasiswa.form') }}" class="back">
        Kembali ke Form
    </a>

    <form action="{{ route('mahasiswa.reset') }}" method="POST">
        @csrf

        <button type="submit" class="reset">
            Hapus Data Session
        </button>
    </form>

</div>

</body>
</html>
