
@extends('layouts.app')

@section('title', 'Galeri Kenangan Kartika')

@section('content')

<section class="memory-section">

    <div class="memory-heading">
        <p class="memory-eyebrow">OUR BEAUTIFUL STORY</p>

        <h1>Galeri Kenangan 📸</h1>

        <p>Setiap foto memiliki cerita tersendiri.</p>
    </div>

    @php
        $memories = [
            [
                'image' => 'memory-1.jpg',
                'title' => 'The Birthday Girl',
                'description' => 'Hari spesial seseorang yang istimewa.'
            ],
            [
                'image' => 'memory-2.jpg',
                'title' => 'Beautiful Moments',
                'description' => 'Semoga selalu ada cerita indah.'
            ],
            [
                'image' => 'memory-3.jpg',
                'title' => 'Sweet Memories',
                'description' => 'Kenangan kecil yang berharga.'
            ],
            [
                'image' => 'memory-4.jpg',
                'title' => 'Lovely Days',
                'description' => 'Hari-hari penuh kebahagiaan.'
            ],
            [
                'image' => 'memory-5.jpg',
                'title' => 'Precious Moments',
                'description' => 'Momen yang selalu terkenang.'
            ],
            [
                'image' => 'memory-6.jpg',
                'title' => 'Forever Memories',
                'description' => 'Semoga kenangan ini selalu indah.'
            ],
        ];
    @endphp

    <div class="memory-grid">

        @foreach($memories as $memory)

            <div class="memory-card">

                <div class="memory-image">
                    <img
                        src="{{ asset('images/' . $memory['image']) }}"
                        alt="{{ $memory['title'] }}"
                        loading="lazy"
                    >
                </div>

                <div class="memory-info">
                    <h3>{{ $memory['title'] }}</h3>

                    <p>{{ $memory['description'] }}</p>
                </div>

            </div>

        @endforeach

    </div>

    <div class="memory-footer">
        <p>♡ Every picture tells a story. ♡</p>
    </div>

</section>

<style>
    .memory-section {
        width: 100%;
        min-height: 100vh;
        padding: 45px 5% 70px;
        background: linear-gradient(
            135deg,
            #fff5fa,
            #fdf7fc,
            #fffafd
        );
        box-sizing: border-box;
    }

    .memory-heading {
        text-align: center;
        margin-bottom: 45px;
    }

    .memory-eyebrow {
        color: #c47c9d;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 4px;
        margin-bottom: 10px;
    }

    .memory-heading h1 {
        color: #bd7d9e;
        font-family: Georgia, serif;
        font-size: 43px;
        margin: 0 0 18px;
    }

    .memory-heading > p:last-child {
        color: #99909a;
        font-size: 15px;
    }

    .memory-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 25px;
        max-width: 1250px;
        margin: 0 auto;
    }

    .memory-card {
        background: #fff;
        border: 1px solid #f1e8ed;
        border-radius: 25px;
        padding: 18px;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .memory-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 15px 35px rgba(190, 120, 155, 0.15);
    }

    .memory-image {
        width: 100%;
        height: 250px;
        overflow: hidden;
        border-radius: 16px;
        background: #f8eaf1;
    }

    .memory-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.5s ease;
    }

    .memory-card:hover .memory-image img {
        transform: scale(1.06);
    }

    .memory-info {
        padding: 17px 5px 12px;
    }

    .memory-info h3 {
        color: #514454;
        font-family: Georgia, serif;
        font-size: 22px;
        margin: 8px 0 12px;
    }

    .memory-info p {
        color: #99909a;
        font-size: 14px;
        margin: 0;
        line-height: 1.6;
    }

    .memory-footer {
        text-align: center;
        margin-top: 50px;
        color: #c47c9d;
        font-family: Georgia, serif;
        font-size: 17px;
    }

    @media (max-width: 900px) {
        .memory-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .memory-section {
            padding: 35px 18px 50px;
        }

        .memory-heading h1 {
            font-size: 32px;
        }

        .memory-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .memory-image {
            height: 240px;
        }
    }
</style>

@endsection
