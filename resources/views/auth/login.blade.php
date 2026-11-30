
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Petshop</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f5f3eb;
            padding: 20px;
        }

        .wadah-login {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 38px;
            border-radius: 18px;
            box-shadow: 0 8px 30px rgba(0,0,0,.07);
        }

        .judul {
            text-align: center;
            margin-bottom: 28px;
        }

        .judul h2 {
            color: #50634b;
            margin-bottom: 9px;
        }

        .judul p {
            color: #888;
            font-size: 14px;
        }

        .grup-input {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #444;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #ddd;
            border-radius: 9px;
            outline: none;
        }

        input:focus {
            border-color: #8da582;
        }

        .tombol {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 9px;
            background: #718767;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .tombol:hover {
            background: #596f50;
        }

        .pesan {
            color: #d33;
            font-size: 13px;
            margin-top: 6px;
        }

        .tautan {
            text-align: center;
            margin-top: 22px;
            font-size: 14px;
            color: #777;
        }

        a {
            color: #607b55;
            text-decoration: none;
            font-weight: bold;
        }

        .error-umum {
            background: #fff0f0;
            color: #c33;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
        }
    </style>
</head>
<body>

<div class="wadah-login">

    <div class="judul">
        <h2>Petshop</h2>
        <p>Selamat datang kembali!</p>
    </div>

    @if ($errors->any())
        <div class="error-umum">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if (session('success'))
        <p class="pesan">{{ session('success') }}</p>
    @endif

    <form action="{{ route('login.process') }}" method="POST">
        @csrf

        <div class="grup-input">
            <label>Email</label>
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Masukkan email"
                required
            >
        </div>

        <div class="grup-input">
            <label>Password</label>
            <input
                type="password"
                name="password"
                placeholder="Masukkan password"
                required
            >
        </div>

        <button type="submit" class="tombol">
            Masuk
        </button>
    </form>

    <div class="tautan">
        Belum mempunyai akun?
        <a href="{{ route('register') }}">Daftar sekarang</a>
    </div>

</div>

</body>
</html>
