@extends('layouts.app')

@section('title', 'Home | Movie')

@section('styles')

<style>
    .hero {
        background: #eeeafb;
        padding: 55px 40px;
        border-radius: 12px;
        margin-bottom: 45px;
    }

    .hero h1 {
        font-size: 36px;
        margin-bottom: 15px;
        color: #29263a;
    }

    .hero p {
        color: #777;
        font-size: 15px;
        margin-bottom: 25px;
    }

    .hero a {
        display: inline-block;
        background: #7657d9;
        color: white;
        padding: 12px 22px;
        border-radius: 7px;
        text-decoration: none;
        font-size: 14px;
    }

    .section-title {
        font-size: 23px;
        margin-bottom: 25px;
    }

    .movie-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
    }

    .movie-card {
        background: white;
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid #eee;
        transition: transform 0.2s;
    }

    .movie-card:hover {
        transform: translateY(-5px);
    }

    .movie-card img {
        width: 100%;
        height: 340px;
        object-fit: cover;
        display: block;
    }

    .movie-info {
        padding: 17px;
    }

    .movie-info h3 {
        font-size: 17px;
        margin-bottom: 8px;
    }

    .movie-info p {
        color: #888;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .rating {
        color: #e5a52c;
        font-weight: bold;
        font-size: 14px;
    }

    @media (max-width: 700px) {
        .movie-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .hero h1 {
            font-size: 27px;
        }

        .hero {
            padding: 35px 25px;
        }
    }

    @media (max-width: 450px) {
        .movie-grid {
            grid-template-columns: 1fr;
        }

        nav {
            padding: 18px 5%;
        }

        nav a {
            margin-left: 10px;
        }
    }
</style>

@endsection

@section('content')

<div class="container">

    <section class="hero">

        <h1>Discover Your Next Favourite Movie.</h1>

        <p>
            Explore movies, discover stories and find something worth watching.
        </p>

        <a href="#movies">Explore Movies</a>

    </section>

    <section id="movies">

        <h2 class="section-title">Popular Movies</h2>

        <div class="movie-grid">

            @foreach ($movies as $movie)

                <div class="movie-card">

                    <img
                        src="{{ $movie['poster'] }}"
                        alt="{{ $movie['title'] }}"
                    >

                    <div class="movie-info">

                        <h3>{{ $movie['title'] }}</h3>

                        <p>
                            {{ $movie['year'] }} · {{ $movie['genre'] }}
                        </p>

                        <div class="rating">
                            ★ {{ $movie['rating'] }}/10
                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    </section>

</div>

@endsection