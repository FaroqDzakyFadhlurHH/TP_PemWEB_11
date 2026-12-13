
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Data Mahasiswa</title>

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
            margin-bottom: 8px;
        }

        p {
            color: #64748b;
            font-size: 14px;
        }

        label {
            display: block;
            margin-top: 20px;
            margin-bottom: 8px;
            font-weight: bold;
            color: #334155;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
        }

        button {
            width: 100%;
            padding: 13px;
            margin-top: 25px;
            background: #2563eb;
            border: none;
            color: white;
            border-radius: 7px;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
        }

        .message {
            padding: 10px;
            background: #fef2f2;
            color: #b91c1c;
            border-radius: 6px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Data Mahasiswa</h2>
    <p>Silakan masukkan identitas mahasiswa Anda.</p>

    @if(session('error'))
        <div class="message">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('mahasiswa.simpan') }}" method="POST">

        @csrf

        <label for="nama">Nama Lengkap</label>

        <input
            type="text"
            id="nama"
            name="nama"
            placeholder="Masukkan nama lengkap"
            value="{{ old('nama') }}"
            required
        >

        @error('nama')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="nim">Nomor Induk Mahasiswa (NIM)</label>

        <input
            type="text"
            id="nim"
            name="nim"
            placeholder="Masukkan NIM"
            value="{{ old('nim') }}"
            required
        >

        @error('nim')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit">
            Simpan Data
        </button>

    </form>

</div>

</body>
</html>
