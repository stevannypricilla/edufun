<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = [
            ['name' => 'Data Science', 'description' => 'Bidang pembelajaran yang berfokus pada analisis data dan AI.'],
            ['name' => 'Network Security', 'description' => 'Bidang yang berfokus pada keamanan sistem dan jaringan.'],
        ];

        return view('category', compact('categories'));
    }

    public function show($name)
    {
        $courses = [];

        if ($name == 'Data Science') {
            $courses = [
                ['title' => 'Machine Learning', 'desc' => 'Pengenalan konsep machine learning dan supervised learning.'],
                ['title' => 'Deep Learning', 'desc' => 'Membahas neural network dan arsitektur CNN/RNN.'],
                ['title' => 'Data Visualization', 'desc' => 'Teknik menampilkan data dalam bentuk visual interaktif.'],
            ];
        } elseif ($name == 'Network Security') {
            $courses = [
                ['title' => 'Software Security', 'desc' => 'Teknik menulis kode yang aman dari celah keamanan.'],
                ['title' => 'Network Administration', 'desc' => 'Dasar-dasar administrasi jaringan dan konfigurasi.'],
                ['title' => 'Popular Network Technology', 'desc' => 'Teknologi populer dalam keamanan jaringan modern.'],
            ];
        }

        return view('detail', compact('name', 'courses'));
    }
}
