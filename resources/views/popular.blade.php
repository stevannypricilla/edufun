@extends('layout')

@section('title', 'Popular Articles')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-primary" style="font-size: 2.2rem;">
            <i class="bi bi-fire text-danger"></i> Popular Articles
        </h2>
        <p class="text-muted">Artikel paling banyak dibaca minggu ini 🔥</p>
    </div>

    <div class="row g-4">
        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm border-0 h-100 hover-card">
                <img src="https://images.unsplash.com/photo-1677442136019-21780ecad995?auto=format&fit=crop&w=600&q=80" 
                     class="card-img-top" alt="Machine Learning" style="height: 180px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="fw-semibold text-primary">Machine Learning for Beginners</h5>
                    <p class="small text-muted mb-1">By Stevanny</p>
                    <small class="text-secondary">1.2K views</small>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm border-0 h-100 hover-card">
                <img src="https://images.pexels.com/photos/60504/security-protection-anti-virus-software-60504.jpeg?auto=compress&cs=tinysrgb&w=600" 
                    class="card-img-top" alt="Network Encryption" style="height: 180px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="fw-semibold text-primary">Understanding Network Encryption</h5>
                    <p class="small text-muted mb-1">By Jayden</p>
                    <small class="text-secondary">960 views</small>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm border-0 h-100 hover-card">
                <img src="https://images.unsplash.com/photo-1593642634315-48f5414c3ad9?auto=format&fit=crop&w=600&q=80" 
                    class="card-img-top" alt="Data Visualization" style="height: 180px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="fw-semibold text-primary">Data Visualization in Python</h5>
                    <p class="small text-muted mb-1">By Stevanny</p>
                <small class="text-secondary">820 views</small>
            </div>
        </div>
    </div>

        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm border-0 h-100 hover-card">
                <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=600&q=80" 
                     class="card-img-top" alt="AI Future" style="height: 180px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="fw-semibold text-primary">AI and the Future of Work</h5>
                    <p class="small text-muted mb-1">By Jayden</p>
                    <small class="text-secondary">1.4K views</small>
                </div>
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
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.12);
}
</style>
@endsection
