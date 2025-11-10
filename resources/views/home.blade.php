@extends('layouts.main')

@section('content')
    {{-- ✅ HERO BANNER --}}
    <div class="position-relative mb-5">
        <img src="https://www.21kschool.com/in/wp-content/uploads/sites/4/2025/06/Fun-Learning-Activities-For-Kids-In-Classroom.png"
            class="w-100" style="height: 380px; object-fit: cover; object-position: center; border-radius: 10px;">

        <div class="position-absolute top-50 start-50 translate-middle text-white text-center"
            style="text-shadow: 2px 2px 8px rgba(0,0,0,0.7);">
            <h2 class="fw-bold">Learn IT for Free</h2>
            <p style="font-size: 18px;">Data Science · Network Security</p>
        </div>
    </div>

    {{-- ✅ SECTION: Artikel Terbaru --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold">Artikel Terbaru</h4>
    </div>

    @foreach ($posts as $post)
        <div class="card mb-3 shadow-sm border-0 rounded-4" style="background-color: #f8f9fc;">
            <div class="row g-0 p-3 align-items-center">

                {{-- Thumbnail / gambar artikel --}}
                <div class="col-md-3">
                    <img src="{{ $post->image }}" class="img-fluid rounded-4" style="height: 135px; object-fit: cover;">
                </div>

                {{-- Judul, deskripsi, tanggal --}}
                <div class="col-md-7 px-4">
                    <h5 class="fw-bold mb-1">{{ $post->title }}</h5>
                    <small style="color: #6c757d;">
                        {{ $post->created_at->format('d M Y') }} • by {{ $post->writer->name }}
                    </small>
                    <p class="mt-2 mb-1 text-secondary" style="font-size: 15px;">
                        {{ Str::limit($post->content, 130) }}
                    </p>
                </div>

                {{-- Button "read more" --}}
                <div class="col-md-2 text-end">
                    <a href="/post/{{ $post->id }}" class="btn btn-primary px-4 rounded-pill fw-semibold"
                        style="font-size: 14px;">
                        read more...
                    </a>
                </div>
            </div>
        </div>
    @endforeach

    {{-- Footer --}}
    {{-- <footer class="text-center text-secondary mt-4 py-3">
        © EduFun {{ date('Y') }} | Web Programming | {{ auth()->user()->name ?? 'Your Name' }} |
        {{ auth()->user()->nim ?? 'Your NIM' }}
    </footer> --}}
@endsection
