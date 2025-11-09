@extends('layout')

@section('title', 'Home - EduFun')

@section('content')
<div class="container py-5">
    <div class="row align-items-center mb-5">
        <div class="col-md-6">
            <h1 class="fw-bold text-primary mb-3">Welcome to <span class="text-dark">EduFun</span> 🎉</h1>
            <p class="lead text-muted mb-4">
                Temukan artikel menarik seputar teknologi, data science, dan keamanan jaringan
                dari para penulis muda berbakat di dunia IT!
            </p>
            <a href="/category" class="btn btn-primary btn-lg rounded-pill px-4 shadow-sm">
                Explore Categories
            </a>
        </div>
        <div class="col-md-6 text-center">
            <img src="https://cdn.dribbble.com/users/1162077/screenshots/3848914/programmer.gif"
                 alt="Learning Illustration" class="img-fluid rounded-4 shadow-sm">
        </div>
    </div>

    <section id="data-science" class="my-5">
        <h3 class="fw-bold text-primary mb-4">
            🚀 Latest in Data Science
        </h3>

        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <img src="https://cdn.pixabay.com/photo/2024/01/25/00/25/brain-8530786_1280.jpg"
                         class="card-img-top" alt="Machine Learning">
                    <div class="card-body">
                        <h5 class="fw-bold text-primary">Introduction to Machine Learning</h5>
                        <p class="text-muted mb-3">
                            Pelajari bagaimana komputer dapat belajar dari data dan membuat prediksi
                            menggunakan algoritma supervised dan unsupervised learning.
                        </p>
                        <small class="text-secondary d-block mb-2">Data Science | Stevanny Pricilla</small>
                        <a href="#" class="btn btn-outline-primary w-100 fw-semibold">Read More</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <img src="https://cdn.pixabay.com/photo/2015/12/09/15/51/code-1084923_1280.png"
                         class="card-img-top" alt="Data Visualization">
                    <div class="card-body">
                        <h5 class="fw-bold text-primary">Data Visualization in Python</h5>
                        <p class="text-muted mb-3">
                            Panduan membuat visualisasi data interaktif menggunakan Matplotlib, Seaborn,
                            dan Plotly untuk menemukan pola tersembunyi dalam data.
                        </p>
                        <small class="text-secondary d-block mb-2">Data Science | Jayden L.</small>
                        <a href="#" class="btn btn-primary w-100 fw-semibold">Read More</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <img src="https://cdn.pixabay.com/photo/2016/03/27/18/54/technology-1283624_1280.jpg"
                         class="card-img-top" alt="Predictive Models">
                    <div class="card-body">
                        <h5 class="fw-bold text-primary">Building Predictive Models</h5>
                        <p class="text-muted mb-3">
                            Membahas teknik membangun model prediksi menggunakan algoritma regresi linear,
                            decision tree, hingga random forest.
                        </p>
                        <small class="text-secondary d-block mb-2">Data Science | Stevanny Pricilla</small>
                        <a href="#" class="btn btn-outline-primary w-100 fw-semibold">Read More</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="network-security" class="my-5">
        <h3 class="fw-bold text-primary mb-4">
            🛡️ Latest in Network Security
        </h3>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <img src="https://cdn.pixabay.com/photo/2015/09/09/21/12/monitor-933392_1280.jpg"
                         class="card-img-top" alt="Network Encryption">
                    <div class="card-body">
                        <h5 class="fw-bold text-primary">Understanding Network Encryption</h5>
                        <p class="text-muted mb-3">
                            Menjelaskan bagaimana enkripsi melindungi data saat dikirim melalui jaringan,
                            serta perbandingan antara SSL, TLS, dan VPN.
                        </p>
                        <small class="text-secondary d-block mb-2">Network Security | Jayden L.</small>
                        <a href="#" class="btn btn-outline-primary w-100 fw-semibold">Read More</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <img src="https://cdn.pixabay.com/photo/2020/01/26/20/14/computer-4795762_1280.jpg"
                         class="card-img-top" alt="Cyber Threats">
                    <div class="card-body">
                        <h5 class="fw-bold text-primary">Cyber Threats in 2025</h5>
                        <p class="text-muted mb-3">
                            Kenali ancaman siber terbaru seperti phishing berbasis AI dan serangan ransomware
                            yang semakin canggih di era digital.
                        </p>
                        <small class="text-secondary d-block mb-2">Network Security | Stevanny Pricilla</small>
                        <a href="#" class="btn btn-primary w-100 fw-semibold">Read More</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <img src="https://cdn.pixabay.com/photo/2019/12/21/06/52/programmer-4709802_1280.jpg"
                         class="card-img-top" alt="Cloud Security">
                    <div class="card-body">
                        <h5 class="fw-bold text-primary">Securing Cloud Infrastructure</h5>
                        <p class="text-muted mb-3">
                            Panduan melindungi data dan aplikasi di cloud dengan menerapkan IAM,
                            multi-factor authentication, dan monitoring jaringan.
                        </p>
                        <small class="text-secondary d-block mb-2">Network Security | Jayden L.</small>
                        <a href="#" class="btn btn-outline-primary w-100 fw-semibold">Read More</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const hash = window.location.hash;
    if (hash) {
        const target = document.querySelector(hash);
        if (target) {
            setTimeout(() => {
                target.scrollIntoView({ behavior: 'smooth' });
            }, 500);
        }
    }
});
</script>
@endsection
