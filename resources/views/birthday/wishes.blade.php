
@extends('layouts.app')

@section('title', '18 Ucapan untuk Kartika')

@section('content')

<section class="section-title">

    <p class="eyebrow">18 WORDS FROM THE HEART</p>

    <h1>Untuk Kamu, Kartika ♡</h1>

    <p>Klik setiap kartu untuk membaca pesan spesial.</p>

</section>

<div class="wish-grid">

    @foreach($wishes as $index => $wish)

        <button
            class="wish-card"
            type="button"
            onclick="openWish(this)"
            data-title="{{ $index == 17 ? 'Dari Irhas' : $wish['title'] }}"
            data-message="{{ $wish['message'] }}"
        >

            <span class="wish-number">
                {{ sprintf('%02d', $index + 1) }}
            </span>

            <div class="wish-icon">
                {{ ['💗','🌷','✨','🦋'][$index % 4] }}
            </div>

            <small>{{ $wish['category'] }}</small>

            <h3>{{ $index == 17 ? 'Dari Irhas' : $wish['title'] }}</h3>

            <p>Klik untuk membaca →</p>

        </button>

    @endforeach

</div>

<div class="modal" id="wishModal">

    <div class="modal-content">

        <button
            onclick="closeWish()"
            class="close-modal"
            type="button">
            ×
        </button>

        <div class="wish-icon">💌</div>

        <p class="eyebrow">A LITTLE MESSAGE FOR YOU</p>

        <h2 id="modalTitle"></h2>

        <p id="modalMessage"></p>

        <button
            onclick="closeWish()"
            class="btn-primary"
            type="button">
            Terima kasih ♡
        </button>

    </div>

</div>

@endsection
