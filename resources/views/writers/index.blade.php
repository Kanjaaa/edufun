@extends('layouts.main')

@section('content')
    <div class="text-center mb-5">
        <h2 class="fw-bold">Our Writers:</h2>
    </div>

    <div class="row justify-content-center">
        @foreach ($writers as $writer)
            <div class="col-md-3 text-center mb-4">

                {{-- Avatar Image (boleh diganti sesuai kebutuhan) --}}
                <img src="https://picsum.photos/seed/{{ $writer->id }}/200" class="rounded-circle mb-3"
                    style="width: 180px; height: 180px; object-fit: cover;">

                <a href="/writer/{{ $writer->id }}" class="text-decoration-none">
                    <h5 class="fw-bold">{{ $writer->name }}</h5>
                </a>
                <p class="text-secondary">{{ $writer->specialist }}</p>
            </div>
        @endforeach
    </div>
@endsection
