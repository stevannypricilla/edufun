<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WriterController extends Controller
{
    public function index()
    {

    $writers = [
            [
                'id' => 1,
                'name' => 'Stevanny Pricilla',
                'bio' => 'Mahasiswa Software Engineering yang suka belajar Data Science.',
            ],
            [
                'id' => 2,
                'name' => 'Jayden L.',
                'bio' => 'Enthusiast Network Security dan teknologi sistem terdistribusi.',
            ],
        ];

        return view('writers', compact('writers'));
    }

    public function show($id)
    {
        $articles = [];

        if ($id == 1) {
            $author = 'Stevanny Pricilla';
            $articles = [
                ['title' => 'Machine Learning Basics', 'summary' => 'Dasar-dasar machine learning untuk pemula.'],
                ['title' => 'Data Visualization with Python', 'summary' => 'Menampilkan data dengan matplotlib dan seaborn.'],
            ];
        } elseif ($id == 2) {
            $author = 'Jayden L.';
            $articles = [
                ['title' => 'Introduction to Network Security', 'summary' => 'Konsep dasar keamanan jaringan.'],
                ['title' => 'Securing Your Web Apps', 'summary' => 'Langkah-langkah menjaga keamanan aplikasi web.'],
            ];
        }

        return view('writer-detail', compact('author', 'articles'));
    }
}