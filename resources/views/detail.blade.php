@extends('layout')

@section('title', $name . ' - EduFun')

@section('content')
<div class="text-center mb-5">
    <h2 class="fw-semibold text-primary">{{ $name }} Courses</h2>
</div>

<div class="container">
    <div class="row justify-content-center text-center">
        @foreach($courses as $course)
            <div class="col-md-5 col-lg-4 mb-4">
                <div class="card shadow-sm h-100 border-0">
                    <div class="card-body">
                        <h5 class="fw-bold text-primary">{{ $course['title'] }}</h5>
                        <p class="text-muted">{{ $course['desc'] }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="text-center mt-4">
        <a href="/category" class="btn btn-secondary px-4 py-2">Back to Category</a>
    </div>
</div>
@endsection
