
@extends('layouts.app')

@section('title', 'Kejutan untuk Kartika')

@section('content')

<section class="section-title">

    <p class="eyebrow">A SPECIAL GIFT FOR YOU</p>

    <h1>Kotak Kejutan 🎁</h1>

    <p>Ada hadiah kecil yang menunggumu.</p>

</section>

<div class="gift-container">

    <button
        class="gift-button"
        id="giftButton"
        onclick="openGift()">

        <span>🎁</span>

        <small>KLIK UNTUK MEMBUKA</small>

    </button>

    <div id="giftMessage" class="gift-message">

        <div class="gift-heart">💝</div>

        <h2>Surprise, Kartika!</h2>

        <p>
            Selamat ulang tahun ke-18!

            Hadiah terbaik bukan selalu sesuatu
            yang bisa dibungkus.

            Semoga hidupmu selalu dipenuhi kebahagiaan,
            kasih sayang, kesempatan baik,
            dan orang-orang yang tulus menyayangimu.
        </p>

        <h3>YOU DESERVE ALL THE GOOD THINGS ♡</h3>

    </div>

</div>

@endsection
