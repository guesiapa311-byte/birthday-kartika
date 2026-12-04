@extends('layouts.app')

@section('title', 'Happy 18th Birthday Kartika')

@section('content')

<section class="hero">

    <div class="hero-text">

        <p class="eyebrow">
            05 DECEMBER 2026 · YOUR SPECIAL DAY
        </p>

        <h1>
            Happy 18th Birthday,
            <span>Kartika Ambarwati</span>
        </h1>

        <p>
            Untuk seseorang yang sering kupanggil
            <b>Kakek</b>.

            Hari ini adalah hari spesialmu.
            Semoga dipenuhi kebahagiaan,
            senyuman, dan kejutan indah.
        </p>

        <div class="hero-buttons">

            <a href="{{ route('wishes') }}"
               class="btn-primary">
                Buka Ucapan ♡
            </a>

            <a href="{{ route('surprise') }}"
               class="btn-secondary">
                Lihat Kejutan
            </a>

        </div>

        <div class="countdown-box">

            <p>COUNTDOWN TO YOUR 18TH BIRTHDAY</p>

            <h2 id="countdown">
                Menghitung waktu...
            </h2>

            <small>5 Desember 2026 · Sabtu</small>

        </div>

    </div>

    <div class="hero-photo">

        <img
            src="{{ asset('images/kartika.jpg') }}"
            alt="Foto Kartika Ambarwati"
            onerror="this.style.display='none'; document.getElementById('photoPlaceholder').style.display='flex';"
        >

        <div id="photoPlaceholder" class="photo-placeholder">

            <span>📸</span>

            <b>Birthday Girl</b>

            <small>Foto Kartika</small>

        </div>

    </div>

</section>

<section class="section-title">

    <p class="eyebrow">YOUR LITTLE UNIVERSE</p>

    <h2>Pilih Kejutanmu ♡</h2>

    <p>
        Ada banyak hal spesial yang menunggumu.
        Coba buka satu per satu!
    </p>

</section>

<div class="feature-grid">

    <a href="{{ route('wishes') }}" class="feature pink">

        <span>💌</span>

        <h3>18 Ucapan</h3>

        <p>18 pesan spesial untuk usia 18 tahunmu.</p>

        <b>Buka sekarang →</b>

    </a>

    <a href="{{ route('memories') }}" class="feature purple">

        <span>📸</span>

        <h3>Galeri Kenangan</h3>

        <p>Kumpulan foto dan cerita berharga.</p>

        <b>Lihat kenangan →</b>

    </a>

    <a href="{{ route('letter') }}" class="feature peach">

        <span>✉️</span>

        <h3>Surat Spesial</h3>

        <p>Ada pesan panjang dari irhas.</p>

        <b>Baca surat →</b>

    </a>

    <a href="{{ route('surprise') }}" class="feature mint">

        <span>🎁</span>

        <h3>Kotak Hadiah</h3>

        <p>Coba buka hadiah digital.</p>

        <b>Buka hadiah →</b>

    </a>

    <a href="{{ route('wish') }}" class="feature yellow">

        <span>🎂</span>

        <h3>Make a Wish</h3>

        <p>Buat harapan ulang tahunmu.</p>

        <b>Buat harapan →</b>

    </a>

</div>

@endsection

@push('scripts')

<script>

const birthdayDate = new Date('2026-12-05T00:00:00+07:00');

function updateCountdown() {

    const now = new Date();

    const diff = birthdayDate.getTime() - now.getTime();

    const element = document.getElementById('countdown');

    if (!element) return;

    if (diff <= 0) {

        element.textContent = '🎉 HAPPY 18TH BIRTHDAY!';

        return;

    }

    const days = Math.floor(diff / 86400000);

    const hours = Math.floor(
        (diff % 86400000) / 3600000
    );

    const minutes = Math.floor(
        (diff % 3600000) / 60000
    );

    const seconds = Math.floor(
        (diff % 60000) / 1000
    );

    element.textContent =
        `${days} hari ${hours} jam ${minutes} menit ${seconds} detik`;

}

updateCountdown();

setInterval(updateCountdown, 1000);

</script>

@endpush
