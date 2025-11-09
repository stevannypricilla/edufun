@extends('layout')

@section('content')
<div class="container mt-4">
    <h2 class="text-center mb-4">Articles by {{ $author }}</h2>
    
    <div class="row">
        @foreach($articles as $article)
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">{{ $article['title'] }}</h5>
                        <p class="card-text">{{ $article['summary'] }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="text-center mt-4">
        <a href="/writers" class="btn btn-secondary">Back to Writers</a>
    </div>
</div>
@endsection
