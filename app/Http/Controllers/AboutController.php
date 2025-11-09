<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        $info = [
            'title' => 'About EduFun',
            'description' => 'EduFun adalah platform pembelajaran gratis yang dikembangkan untuk membantu mahasiswa memahami berbagai bidang IT, terutama Data Science dan Network Security. 
            Website ini menyediakan artikel, materi, dan insight yang ditulis oleh mahasiswa maupun praktisi IT dengan tujuan meningkatkan literasi teknologi di Indonesia.',
            'mission' => 'Menyediakan edukasi IT berkualitas secara gratis bagi semua mahasiswa Indonesia.',
            'vision' => 'Menjadi platform edukasi digital terpercaya untuk generasi muda di bidang teknologi informasi.',
            'developer' => 'Developed by Stevanny Pricilla'
        ];

        return view('about', compact('info'));
    }
}
