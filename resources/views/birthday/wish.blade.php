
@extends('layouts.app')

@section('title', 'Make a Wish Kartika')

@section('content')

<section class="section-title">

    <p class="eyebrow">CLOSE YOUR EYES & MAKE A WISH</p>

    <h1>Make a Wish 🕯️</h1>

    <p>
        Buat satu harapan terbaik untuk perjalanan
        usia 18 tahunmu.
    </p>

</section>

<div class="cake-container">

    <div class="candle" id="candle">
        🕯️
    </div>

    <div class="cake">
        🎂
    </div>

    <button
        class="btn-primary"
        id="wishButton"
        onclick="makeWish()">

        Aku Sudah Punya Harapan ✨

    </button>

    <h3 id="wishResult">
        Semoga semua harapan baikmu terwujud.
    </h3>

</div>

@endsection
