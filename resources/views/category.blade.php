@extends('layout')

@section('title', 'Categories - EduFun')

@section('content')
<div class="text-center mb-5">
    <h2 class="fw-bold text-primary fs-2">📚 Explore Our Categories</h2>
    <p class="text-muted">Pilih bidang belajar favoritmu ✨</p>
</div>

<div class="container">
    <div class="row justify-content-center g-4">
        <div class="col-md-5">
            <div class="card shadow-sm border-0 rounded-4 text-center p-4 h-100 hover-card">
                <img src="https://cdn-icons-png.flaticon.com/512/8637/8637105.png" 
                     alt="Data Science Icon" 
                     class="mx-auto mb-3" 
                     width="80" height="80">
                <h5 class="fw-bold text-primary mb-2">Data Science</h5>
                <p class="text-muted">Belajar analisis data dan machine learning.</p>
                <a href="{{ url('/#data-science') }}" 
                   class="btn btn-outline-primary mt-2 rounded-pill px-4">
                    Explore
                </a>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card shadow-sm border-0 rounded-4 text-center p-4 h-100 hover-card">
                <img src="https://cdn-icons-png.flaticon.com/512/2716/2716652.png" 
                     alt="Network Security Icon" 
                     class="mx-auto mb-3" 
                     width="80" height="80">
                <h5 class="fw-bold text-primary mb-2">Network Security</h5>
                <p class="text-muted">Pelajari dasar-dasar keamanan jaringan modern.</p>
                <a href="{{ url('/#network-security') }}" 
                   class="btn btn-outline-primary mt-2 rounded-pill px-4">
                    Explore
                </a>
            </div>
        </div>

    </div>
</div>

<style>
.hover-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
}
</style>
@endsection
