
<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="theme-color" content="#fff5f9">

    <title>@yield('title', 'Birthday Surprise Kartika')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap"
          rel="stylesheet">

    <!-- CSS UTAMA -->
    <link rel="stylesheet"
          href="{{ asset('css/birthday.css') }}">

    <!-- CSS Tambahan Setiap Halaman -->
    @stack('styles')

</head>

<body>

    <!-- BACKGROUND DECORATION -->
    <div class="ambient ambient-one"></div>

    <div class="ambient ambient-two"></div>


    <!-- NAVBAR -->
    <header class="navbar">

        <!-- LOGO -->
        <a href="{{ route('home') }}" class="logo">
            ♡ For Kartika
        </a>


        <!-- MENU NAVIGASI -->
        <nav>

            <a href="{{ route('home') }}">
                Home
            </a>

            <a href="{{ route('wishes') }}">
                Ucapan
            </a>

            <a href="{{ route('memories') }}">
                Kenangan
            </a>

            <a href="{{ route('letter') }}">
                Surat
            </a>

            <a href="{{ route('surprise') }}">
                Hadiah
            </a>

            <a href="{{ route('wish') }}">
                Make a Wish
            </a>

        </nav>


        <!-- LOGOUT -->
        <form action="{{ route('logout') }}" method="POST">

            @csrf

            <button class="logout-button" type="submit">
                Keluar
            </button>

        </form>

    </header>


    <!-- MAIN CONTENT -->
    <main class="container">

        @yield('content')

    </main>


    <!-- ================================= -->
    <!-- MUSIC PLAYER -->
    <!-- ================================= -->

    <div class="music-player">

        <audio
            id="birthdayMusic"
            loop
            preload="auto">

            <source
                src="{{ asset('music/birthday-music.mp3') }}"
                type="audio/mpeg">

            Browser kamu tidak mendukung pemutar audio.

        </audio>

        <button
            onclick="toggleMusic()"
            id="musicButton"
            type="button">

            🎵 Putar Musik

        </button>

    </div>


    <!-- FOOTER -->
    <footer>

        Made with ♡ for Kartika Ambarwati

        <br>

        From Kakek · Sweet 18 · 2026

    </footer>


    <!-- JAVASCRIPT UTAMA -->
    <script src="{{ asset('js/birthday.js') }}"></script>

    <!-- JAVASCRIPT TAMBAHAN -->
    @stack('scripts')

</body>

</html>
