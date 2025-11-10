@extends('layouts.main')

@section('content')
    <h3>Categories</h3>
    <hr>

    <div class="row">
        @foreach ($categories as $category)
            <div class="col-md-3">
                <a href="/category/{{ $category->id }}" class="text-decoration-none">
                    <div class="card p-3 text-center shadow-sm">
                        <h5>{{ $category->name }}</h5>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
@endsection
