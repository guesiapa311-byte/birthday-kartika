<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Special Login | Kartika</title>

    <link rel="stylesheet"
          href="{{ asset('css/birthday.css') }}">

</head>

<body class="login-page">

    <div class="ambient ambient-one"></div>
    <div class="ambient ambient-two"></div>

    <div class="login-card">

        <div class="login-icon">🎂</div>

        <p class="eyebrow">A LITTLE SURPRISE FOR YOU</p>

        <h1>
            Hello, Kartika!
            <br>
            <span>Welcome to your day</span>
        </h1>

        <p class="login-description">
            Ada sesuatu yang sudah disiapkan khusus untukmu.
            Masukkan nama lengkap untuk membuka kejutan ini.
        </p>

        <form action="{{ route('login.submit') }}"
              method="POST">

            @csrf

            <label>Nama Lengkap</label>

            <input
                type="text"
                name="name"
                placeholder="Kartika Ambarwati"
                value="{{ old('name') }}"
                autocomplete="name"
                required
            >

            @error('name')
                <p class="error">{{ $message }}</p>
            @enderror

            <button type="submit" class="btn-primary full">
                Masuk ke Kejutan ♡
            </button>

        </form>

        <small>Made with love by irhas ♡</small>

    </div>

</body>
</html>
