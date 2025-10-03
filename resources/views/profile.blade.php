@extends('layouts.app')


@section('title', 'Profile')

@section('content')
@include('components.modal')

<div class="d-flex justify-content-center align-items-center ">
    <div class="card shadow p-4" style="width: 100%; max-width: 50rem;">
        <h4 class="text-center mb-4">Post Your Blog</h4>
        <div class="mb-3">
            <button class="" type="button"
                data-bs-toggle="modal"
                data-bs-target="#blogModal"
                style="
                        background:none;
                        width:100%;
                        min-width:30rem;
                        color:gray;
                        min-height:3rem;
                        border-radius:5px;
                        
                "
            >Whats On Your Mind?</button>
        </div>
        
    </div>
</div>




<h1>Hello</h1>


  <div class="container my-4">
  <div class="row g-3">

    <!-- this will be inside the for loop --->
    <!-- Repeat this card 5+ times -->
    @foreach ($blogs as $blog)
    <div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-5th cards_pop " >
      <div class="card h-100 bg-light">
        <img src="{{ asset('storage/' . $blog->image) }}" class="card-img-top object-fit-cover" alt="Travel Image" style="height: 13rem">
        
        <div class="card-body ">
          <div class="t_section d-flex" style="justify-content: space-between;">
            <p style="">Country: {{$blog->country}}</p>
            @php
                  $likeCount = \DB::table('likes')->where('blog_id', $blog->id)->count();
                  $saveCounts = \DB::table('saves')->where('blog_id', $blog->id)->count();
                @endphp
                <div class="lv">
                  <p>Likes: {{ $likeCount }}</p>
                  <p>Saves: {{ $saveCounts }}</p>
                </div>
          </div>
          
          <h5 class="card-title" style="text-align: center">{{$blog->title}}</h5>
          <p class="card-text">{{$blog->content}}</p>
        </div>
          <div class="button" style="display: flex; justify-content:space-between;">

          <!-- LIKE BUTTON -->
        <button class="like-btn material-icons"
                data-id="{{ $blog->id }}"
                data-filled="{{ $blog->likedByUsers->contains(session('user')->id ?? 0) ? '1' : '0' }}"
                style="border:none; background:none; font-size:2rem; color:{{ $blog->likedByUsers->contains(session('user')->id ?? 0) ? 'red' : 'gray' }};
                      font-variation-settings: 'FILL' {{ $blog->likedByUsers->contains(session('user')->id ?? 0) ? '1' : '0' }}, 'wght' 400, 'GRAD' 0, 'opsz' 48;">
            favorite
        </button>

    <!-- SAVE BUTTON -->
    <button class="save-btn {{ $blog->savedByUsers->contains(session('user')->id ?? 0) ? 'material-icons' : 'material-icons-outlined' }}"
            data-id="{{ $blog->id }}"
            style="border:none; background:none; font-size:2rem; color:{{ $blog->savedByUsers->contains(session('user')->id ?? 0) ? 'gold' : 'gray' }};">
        bookmark
    </button>


                        
            
        </div>
      </div>
    </div>
    @endforeach
<div class="d-flex flex-column align-items-center mt-4">
    {{-- Pagination links --}}
    {{ $blogs->links() }}

    {{-- Result summary --}}
    <div class="mt-2 text-muted small">
        Showing {{ $blogs->firstItem() }} to {{ $blogs->lastItem() }} of {{ $blogs->total() }} results
    </div>
</div>



@endsection

