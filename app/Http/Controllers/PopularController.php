<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class PopularController extends Controller
{
    public function index(Request $request)
    {
        $articles = [
            ['title' => 'Top 10 Python Libraries for Data Science', 'summary' => 'Kenali library penting seperti NumPy, Pandas, dan Scikit-Learn.', 'author' => 'Stevanny Pricilla'],
            ['title' => 'Cybersecurity Trends in 2025', 'summary' => 'Laporan terbaru tentang ancaman siber dan tren keamanan jaringan.', 'author' => 'Jayden L.'],
            ['title' => 'How Deep Learning Changes the World', 'summary' => 'Eksplorasi dampak neural networks dalam berbagai industri.', 'author' => 'Stevanny Pricilla'],
            ['title' => 'Mastering SQL for Data Analysis', 'summary' => 'Teknik query lanjutan untuk memanipulasi dan menganalisis data.', 'author' => 'Stevanny Pricilla'],
            ['title' => 'Building Secure Web Applications', 'summary' => 'Langkah-langkah penting menjaga aplikasi dari serangan umum.', 'author' => 'Jayden L.'],
            ['title' => 'Introduction to Ethical Hacking', 'summary' => 'Belajar prinsip hacking yang etis dan tanggung jawab profesionalnya.', 'author' => 'Jayden L.'],
        ];

        $perPage = 3;
        $page = $request->get('page', 1);
        $offset = ($page - 1) * $perPage;
        $items = array_slice($articles, $offset, $perPage);

        $paginator = new LengthAwarePaginator($items, count($articles), $perPage, $page, [
            'path' => $request->url(),
            'query' => $request->query(),
        ]);

        return view('popular', ['articles' => $paginator]);
    }
}
