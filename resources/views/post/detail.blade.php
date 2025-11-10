@extends('layouts.main')

@section('content')
    <div class="container">

        {{-- ✅ Hero Title Section --}}
        <h2 class="fw-bold mb-3">{{ $post->title }}</h2>
        <small style="color: #6c757d;">
            {{ $post->created_at->format('d M Y') }} • by {{ $post->writer->name }}
        </small>

        {{-- ✅ Image --}}
        <div class="my-4">
            <img src="{{ $post->image }}" class="img-fluid rounded" style="height: 380px; width:100%; object-fit: cover;">
        </div>

        {{-- ✅ Content --}}
        <p class="text-secondary" style="font-size: 18px; line-height: 1.6;">
            {!! nl2br(e($post->content)) !!}
        </p>

        {{-- ✅ Back button --}}
        <a href="javascript:history.back()" class="btn btn-outline-secondary mt-3">← Back</a>


    </div>
@endsection
