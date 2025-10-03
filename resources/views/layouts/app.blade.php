<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS (you already have this) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Google Material Symbols -->
<!-- Use this one only -->
<!-- Material Icons Filled -->
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<!-- Material Icons Outlined -->
<link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">





    <style>
        body {
            font-family: 'Poppins', sans-serif;
            
        }


        /* Move previous button more to the left */


.cards_pop {
  transition: all 0.3s ease-in-out;
  cursor: pointer;
}

.cards_pop:hover {
  transform: scale(1.05);
  z-index: 10;
  position: relative;
  box-shadow: 0 0 20px rgba(0,0,0,0.2);
}

.country_cards{
     transition: all 0.3s ease-in-out;
  cursor: pointer;
}
.country_cards:hover {
  transform: scale(1.05);
  z-index: 10;
  position: relative;

  box-shadow: 0 0 20px rgba(0,0,0,0.2);
}



.material-symbols {
  font-family: 'Material Symbols'; /* ✅ filled */
  font-weight: normal;
  font-style: normal;
  font-size: 24px;
  font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 48;
  display: inline-block;
  line-height: 1;
  letter-spacing: normal;
  white-space: nowrap;
  direction: ltr;
  text-transform: none;
  -webkit-font-feature-settings: 'liga';
  -webkit-font-smoothing: antialiased;
}

.material-symbols-outlined {
  font-family: 'Material Symbols Outlined'; /* ✅ outlined */
  font-weight: normal;
  font-style: normal;
  font-size: 24px;
  font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 48;
  display: inline-block;
  line-height: 1;
  letter-spacing: normal;
  white-space: nowrap;
  direction: ltr;
  text-transform: none;
  -webkit-font-feature-settings: 'liga';
  -webkit-font-smoothing: antialiased;
}


    </style>
</head>
<body>
    {{-- ✅ Bootstrap Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            
            {{-- Left: Brand --}}
            <div class="logo">
                <div class="1st_logo">
                    <span class="material-symbols-outlined">travel</span>
                    <a class="navbar-brand" href="/" style="font-weight: 600">Travel</a>
                </div>
                <a href="mailto:" style="padding-left: 4.5rem; text-decoration:none; color:black;">Blog</a>
            </div>
           
            
            {{-- Center: Hello links --}}
            <div class="navlist mx-auto">
                <ul class="navbar-nav d-flex flex-row gap-3 mb-0">
                    <li class="nav-item"><a class="nav-link" href="/profile">Your Profile</a></li>
                    <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                    <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Blog
                    </a>
                      <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="#">Item 1</a></li>
                            <li><a class="dropdown-item" href="#">Item 2</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#">Item 3</a></li>
                        </ul>
                    <li class="nav-item"><a class="nav-link" href="/about">About Us</a></li>
                </ul>
            </div>
            
            @if(session('user'))
            <div class="users" style="display: flex; gap:1rem; align-items:center;">
                <h5>Hello {{session('user')->name}}</h5>
            <form action="{{ route('logout') }}" method="POST">
                 @csrf
                <button type="submit" class="btn btn-danger">Logout</button>
            </form>
            </div>
            
            @else
            {{-- Right: Buttons --}}
            <div class="btn_log d-flex gap-2 d-flex align-items-center">
                <button class="btn btn-light shadow" type="button" data-bs-toggle="modal" data-bs-target="#loginModal">Login</button>
                <a href="/signup">Register</a>
            </div>
            <!-- ✅ Login Modal -->
            @include('components.login_modal')
            @endif

            
        </div>
    </nav>

<!-- Filled Favorite Icon -->




@yield('content')
@include('layouts.footer')

    <!-- Bootstrap JS (required for dropdowns and toggler) -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Blade variables passed to JS -->
<script>
    const hasErrors = {{ $errors->any() ? 'true' : 'false' }};
    const hasSuccess = {{ session('success') ? 'true' : 'false' }};
</script>

<script>
    if (hasErrors || hasSuccess) {
        document.addEventListener("DOMContentLoaded", function () {
            const loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
            loginModal.show();
        });
    }

    const csrfToken = '{{ csrf_token() }}';

    document.querySelectorAll('.like-btn').forEach(button => {
    button.addEventListener('click', function () {
        const blogId = this.dataset.id;

        fetch(`/blog/${blogId}/like`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(res => res.json())
        .then(data => {
            const isLiked = data.status === 'liked';

            this.style.color = isLiked ? 'red' : 'gray';
            this.style.fontVariationSettings = `'FILL' ${isLiked ? 1 : 0}, 'wght' 400, 'GRAD' 0, 'opsz' 48`;
        })
        .catch(err => {
            console.error('Like error:', err);
            alert('Failed to like/unlike.');
        });
    });
});

document.querySelectorAll('.save-btn').forEach(button => {
    button.addEventListener('click', function () {
        const blogId = this.dataset.id;

        fetch(`/blog/${blogId}/save`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(res => res.json())
        .then(data => {
            const isSaved = data.status === 'saved';

            this.style.color = isSaved ? 'blue' : 'gray';
            this.style.fontVariationSettings = `'FILL' ${isSaved ? 1 : 0}, 'wght' 400, 'GRAD' 0, 'opsz' 48`;
        })
        .catch(err => {
            console.error('Save error:', err);
            alert('Failed to save/unsave.');
        });
    });
});

</script>

</body>
</html>
