@extends('layouts.app')

@section('content')

<header style="
    position: relative;
    background-image: url('/image/traven.avif');
    background-size: cover;
    background-position: center;
    height: 70vh;
    margin: 2rem;
    border-radius: 21px;
    overflow: hidden;
">
    <!-- Dark overlay -->
    <div style="
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background-color: rgba(0, 0, 0, 0.4);
    "></div>

    <!-- Text content -->
    <div style="
        position: relative;
        z-index: 1;
        height: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
    ">
        <h1 style="color: white; text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.8);">REne</h1>
    </div>
</header>

<h1 >Popular Blogs</h1>
<!-- Add this before the cards -->
@include('components.modal') {{-- or place your modal here directly --}}

<div class="container py-5">
    <h2 class="text-center mb-4 text-light">Most Liked Blogs</h2>
<div class="row">
    @forelse ($blogs as $blog)
        <div class="col-md-4 mb-4">
            @auth
                <!-- Authenticated: Link to blog detail -->
                <a href="{{ route('blogs.show', $blog->id) }}" class="text-decoration-none text-dark">
                    <div class="card h-100 shadow">
                        <img src="{{ asset('storage/' . $blog->image) }}" class="card-img-top" alt="{{ $blog->title }}">
                        <div class="card-body">
                            <h5 class="card-title">{{ $blog->title }}</h5>
                            <p class="card-text">{{ Str::limit($blog->content, 100) }}</p>
                        </div>
                        <div class="card-footer d-flex justify-content-between align-items-center">
                            <small class="text-muted">By {{ $blog->user->name }}</small>
                            <span class="text-danger">
                                <i class="fas fa-heart"></i> {{ $blog->likes_count }}
                            </span>
                        </div>
                    </div>
                </a>
            @else
                <!-- Guest: Trigger login modal instead -->
                <div class="card h-100 shadow" style="cursor:pointer;" data-bs-toggle="modal" data-bs-target="#loginModal">
                    <img src="{{ asset('storage/' . $blog->image) }}" class="card-img-top" alt="{{ $blog->title }}">
                    <div class="card-body">
                        <h5 class="card-title">{{ $blog->title }}</h5>
                        <p class="card-text">{{ Str::limit($blog->content, 100) }}</p>
                    </div>
                    <div class="card-footer d-flex justify-content-between align-items-center">
                        <small class="text-muted">By {{ $blog->user->name }}</small>
                        <span class="text-danger">
                            <i class="fas fa-heart"></i> {{ $blog->likes_count }}
                        </span>
                    </div>
                </div>
            @endauth
        </div>
    @empty
        <p class="text-white">No blogs found.</p>
    @endforelse
</div>

    <div class="mt-4">
        {{ $blogs->links() }}
    </div>
</div>

<!-- Login Prompt Modal -->
@guest
    @include('components.modal')
@endguest





@endsection
