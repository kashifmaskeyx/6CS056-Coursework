<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $movies = [
            [
                'title' => 'Interstellar',
                'year' => 2014,
                'genre' => 'Sci-Fi',
                'rating' => 8.7,
                'poster' => 'https://image.tmdb.org/t/p/w500/gEU2QniE6E77NI6lCU6M.jpg'
            ],
            [
                'title' => 'Inception',
                'year' => 2010,
                'genre' => 'Thriller',
                'rating' => 8.8,
                'poster' => 'https://image.tmdb.org/t/p/w500/oYuLEt3zVCKq57qu2F8dT7NIa6f.jpg'
            ],
            [
                'title' => 'The Dark Knight',
                'year' => 2008,
                'genre' => 'Action',
                'rating' => 9.0,
                'poster' => 'https://image.tmdb.org/t/p/w500/qJ2tW6WMUDux911r6m7haRef0WH.jpg'
            ]
        ];

        return view('home', compact('movies'));
    }
}