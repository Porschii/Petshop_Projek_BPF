
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi | Petshop</title>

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

        .wadah {
            width: 100%;
            max-width: 440px;
            background: white;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 8px 30px rgba(0,0,0,.07);
        }

        h2 {
            color: #50634b;
            text-align: center;
            margin-bottom: 10px;
        }

        .deskripsi {
            color: #888;
            text-align: center;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .grup {
            margin-bottom: 16px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            color: #444;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 9px;
            outline: none;
        }

        input:focus {
            border-color: #8da582;
        }

        button {
            width: 100%;
            padding: 14px;
            background: #718767;
            border: none;
            border-radius: 9px;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .pesan-error {
            color: #d33;
            font-size: 13px;
            margin-top: 5px;
        }

        .error-umum {
            background: #fff0f0;
            color: #c33;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 13px;
        }

        .tautan {
            text-align: center;
            margin-top: 20px;
            color: #777;
            font-size: 14px;
        }

        a {
            color: #607b55;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="wadah">

    <h2>Buat Akun Petshop</h2>
    <p class="deskripsi">Daftar untuk mulai berbelanja kebutuhan anabul.</p>

    @if ($errors->any())
        <div class="error-umum">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('register.process') }}" method="POST">
        @csrf

        <div class="grup">
            <label>Nama Lengkap</label>
            <input type="text" name="name"
                value="{{ old('name') }}"
                placeholder="Masukkan nama lengkap" required>
        </div>

        <div class="grup">
            <label>Email</label>
            <input type="email" name="email"
                value="{{ old('email') }}"
                placeholder="Masukkan email" required>
        </div>

        <div class="grup">
            <label>Password</label>
            <input type="password" name="password"
                placeholder="Minimal 8 karakter" required>
        </div>

        <div class="grup">
            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation"
                placeholder="Ulangi password" required>
        </div>

        <button type="submit">Daftar Sekarang</button>
    </form>

    <div class="tautan">
        Sudah memiliki akun?
        <a href="{{ route('login') }}">Login</a>
    </div>

</div>

</body>
</html>
