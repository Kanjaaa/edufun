@extends('layouts.main')

@section('content')
    {{-- Writer profile --}}
    <div class="text-center mb-5">
        <img src="https://picsum.photos/seed/{{ $writer->id }}/200" class="rounded-circle mb-3"
            style="width: 180px; height: 180px; object-fit: cover;">

        <h3 class="fw-bold">{{ $writer->name }}</h3>
        <p class="text-secondary">{{ $writer->specialist }}</p>
    </div>

    {{-- List artikel milik writer --}}
    @foreach ($posts as $post)
        <div class="card mb-3 shadow-sm border-0 rounded-4" style="background-color: #f8f9fc;">
            <div class="row g-0 p-3 align-items-center">

                {{-- Thumbnail post --}}
                <div class="col-md-3">
                    <img src="{{ $post->image }}" class="img-fluid rounded-4" style="height: 135px; object-fit: cover;">
                </div>

                {{-- Konten --}}
                <div class="col-md-7 px-4">
                    <h5 class="fw-bold mb-1">{{ $post->title }}</h5>
                    <small style="color: #6c757d;">
                        {{ $post->created_at->format('d M Y') }} • {{ $writer->name }}
                    </small>
                    <p class="mt-2 mb-1 text-secondary" style="font-size: 15px;">
                        {{ Str::limit($post->content, 130) }}
                    </p>
                </div>

                {{-- Tombol read more --}}
                <div class="col-md-2 text-end">
                    <a href="/post/{{ $post->id }}" class="btn btn-primary px-4 rounded-pill fw-semibold"
                        style="font-size: 14px;">
                        read more...
                    </a>
                </div>
            </div>
        </div>
    @endforeach
@endsection
