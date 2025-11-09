@extends('layout')

@section('title', 'About Us - EduFun')

@section('content')

<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold text-primary animate-fade-down">✨ About <span class="text-dark">EduFun</span></h1>
        <p class="text-muted animate-fade-up">
            Belajar teknologi kini jadi lebih seru dan mudah!
        </p>
    </div>

    <div class="row align-items-center mb-5">
        {{-- Kiri: About --}}
        <div class="col-md-6 animate-slide-left">
            <h3 class="fw-bold text-primary mb-3">🎓 Belajar dengan Gaya Baru</h3>
            <p class="text-muted">
                <b>EduFun</b> adalah platform edukasi berbasis web yang membantu mahasiswa memahami konsep teknologi 
                dengan cara yang menyenangkan dan interaktif.  
                Kami menyediakan konten berkualitas seputar <b>Data Science</b> dan <b>Network Security</b> 
                agar kamu siap menghadapi tantangan dunia digital modern.
            </p>
            <p class="text-muted">
                Website ini dikembangkan menggunakan <b>Laravel</b> dan <b>Bootstrap</b>, 
                sebagai bagian dari project mata kuliah <i>Web Programming</i>.  
                Tujuannya? Membawa pengalaman belajar yang bukan cuma informatif, tapi juga inspiratif 💡
            </p>
        </div>

        <div class="col-md-6 animate-slide-right">
            <div class="card shadow-sm border-0 rounded-4 p-4 h-100 bg-light">
                <h3 class="fw-bold text-primary mb-3 text-center">💡 Misi Kami</h3>
                <ul class="text-muted" style="line-height: 1.8;">
                    <li>🚀 Menjadikan pembelajaran teknologi lebih interaktif dan menyenangkan.</li>
                    <li>📊 Menyediakan konten menarik seputar Data Science dan Network Security.</li>
                    <li>🧠 Membantu mahasiswa memahami konsep kompleks dengan cara yang sederhana.</li>
                    <li>🤝 Membangun komunitas belajar yang kolaboratif dan suportif.</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="text-center py-5 bg-light rounded-4 shadow-sm animate-fade-in">
        <h3 class="fw-bold text-primary mb-3">🌈 Belajar. Tumbuh. Berinovasi.</h3>
        <p class="text-muted mb-4" style="max-width: 700px; margin: 0 auto;">
            Bersama <b>EduFun</b>, belajar bukan lagi kewajiban — tapi petualangan menuju masa depan digital yang kamu ciptakan sendiri 💻
        </p>
        <a href="/category" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold shadow-sm">
            Explore Our Categories 🚀
        </a>
    </div>

    <div class="text-center text-muted mt-5">
        <small>Made by <b>Stevanny Pricilla</b></small>
    </div>
</div>

<style>
.animate-fade-down { opacity: 0; transform: translateY(-20px); animation: fadeDown 1s ease forwards; }
.animate-fade-up { opacity: 0; transform: translateY(20px); animation: fadeUp 1s ease forwards; animation-delay: .3s; }
.animate-slide-left { opacity: 0; transform: translateX(-40px); animation: slideLeft 1s ease forwards; }
.animate-slide-right { opacity: 0; transform: translateX(40px); animation: slideRight 1s ease forwards; }
.animate-fade-in { opacity: 0; animation: fadeIn 1.2s ease forwards; animation-delay: .4s; }

@keyframes fadeDown { to { opacity: 1; transform: translateY(0); } }
@keyframes fadeUp { to { opacity: 1; transform: translateY(0); } }
@keyframes slideLeft { to { opacity: 1; transform: translateX(0); } }
@keyframes slideRight { to { opacity: 1; transform: translateX(0); } }
@keyframes fadeIn { to { opacity: 1; } }
</style>

@endsection
