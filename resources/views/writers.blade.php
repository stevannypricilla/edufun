@extends('layout')

@section('title', 'Writers - EduFun')

@section('content')
<div class="text-center mb-5">
    <h1 class="fw-bold text-primary">Meet Our Writers ✍️</h1>
    <p class="text-muted">Kenali penulis keren di balik artikel EduFun!</p>
</div>


<div class="row justify-content-center g-4">
    <div class="col-md-5"> 
        <div class="card border-0 shadow-sm text-center p-5 h-100"> 
            <img src="https://i.pravatar.cc/120?img=23" 
                 class="rounded-circle mx-auto mb-3 shadow-sm" {{-- Foto dibesarkan --}}
                 width="120" height="120">
            <h5 class="fw-semibold">Stevanny Pricilla</h5>
            <p class="text-muted small">Mahasiswa Software Engineering yang suka menulis tentang Data Science dan AI.</p>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card border-0 shadow-sm text-center p-5 h-100">
            <img src="https://i.pravatar.cc/120?img=12" 
                 class="rounded-circle mx-auto mb-3 shadow-sm" {{-- Foto dibesarkan --}}
                 width="120" height="120">
            <h5 class="fw-semibold">Jayden L.</h5>
            <p class="text-muted small">Network Security enthusiast yang fokus pada enkripsi dan keamanan sistem.</p>
        </div>
    </div>
</div>

@endsection