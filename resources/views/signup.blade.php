<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"
          crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">


</head>
<style>
    body {
    font-family: 'Poppins', sans-serif;
}

</style>
<body>
<div class="container mt-5 d-flex justify-ceontent-center align-items-center" style="min-height: 100vh;">
    <div class="card p-4 shadow mx-auto w-30">
        <h3 class="mb-4 text-center">Register</h3>
        @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                {{ $error }}
            @endforeach
        </ul>
    </div>
@endif

        <form method="POST" action="/signup">
               @csrf
            <!-- Add CSRF token if using Laravel -->
            <div class="mb-3">
                <label for="name" class="form-label">Full Name</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input type="email" class="form-control" id="email" name="email" required>
                <div class="form-text">We'll never share your email with anyone else.</div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
                <div class="a_center text-center">
                <a href="/login" class="text-center" style="font-style: ">Back to Login</a>
                </div>
            </div>
            
            

            <div class="sign_button text-center">
                <button type="submit" class="btn btn-primary" data-mdb-ripple-init>Create Account</button>
            </div>
            
        </form>
    </div>
</div>
</body>
</html>
