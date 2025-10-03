@extends('layouts.app')


@section('title', 'Homepage')

@section('content')


<header style="margin: 1rem">

  @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif



<!-- MODAL FORM-->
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




    <h5 style="font-weight: 600">Popular Travel</h5>


  <div class="container my-4">
  <div class="row g-3">

    <!-- this will be inside the for loop --->
    <!-- Repeat this card 5+ times -->
    @foreach ($blogs as $blog)
    <div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-5th cards_pop " >
      <div class="card h-100 bg-light">
        <img src="{{ asset('storage/' . $blog->image) }}" class="card-img-top object-fit-cover" alt="Travel Image" style="height: 13rem" loading="lazy" >
        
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


  </div>
</div>
</header>

<section>


 <div class="container py-5">
  <h3 class="text-center mb-4">Explore Countries</h3>

  <div id="countryCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">

      @foreach ($blogs->chunk(3) as $chunkIndex => $chunk)
        <div class=" carousel-item {{ $chunkIndex == 0 ? 'active' : '' }}">
          <div class="row gx-4">
            @foreach ($chunk as $blog)
              <div class="country_cards col-md-4 ">
                <div class="card h-100 bg-light">
                  <div class="card-body text-center">
                    <h5 class="card-title">{{ $blog->country }}</h5>
                    <p class="card-text">Tradition meets innovation in every corner.</p>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      @endforeach

    </div>

    <!-- Carousel Controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#countryCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>

    <button class="carousel-control-next" type="button" data-bs-target="#countryCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>
</div>

</section>

<section style="margin: 1rem;">
    <h5 style="font-weight: 600">Recommended To Travel</h5>

  
<span class="material-symbols-outlined">
bookmark
</span>

    <div class="container my-4">


        <!-- This will be Inside For loop -->
        <div class="row g-3">
            <!-- Repeat this card 5+ times -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-5th">
            <div class="card h-100">
                <img src="https://source.unsplash.com/400x250/?travel" class="card-img-top" alt="Travel Image">
                <div class="card-body">
                <h5 class="card-title">Trip to Bali</h5>
                <p class="card-text">Sunsets, beaches, and temples everywhere.</p>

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

   

  </div>
</div>
</section>

@endsection

