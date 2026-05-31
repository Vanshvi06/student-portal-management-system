<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body style="background-color: rgb(216, 219, 221);">
    <div class="container rounded-3 bg-light mt-5 p-4 shadow" style="width: 500px">
        <h2 class="text-secondary text-center fw-bold mb-4">Forgot Password</h2>
        <p class="text-center text-muted mb-4">Enter your email to find your account.</p>
        
        <form action="{{ route('forget.pass.verify') }}" method="post">
            @csrf
            <div class="mx-5 my-4">
                <label for="email" class="form-label fw-bold">Email Address:</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <input type="email" name="email" class="form-control rounded-end" placeholder="Your registered email" required>
                </div>
            </div>

            <div class="d-flex justify-content-center my-3">
                <button type="submit" class="btn btn-primary px-4">Find Account</button>
            </div>

            <div class="text-center mt-3">
                <a class="text-decoration-none" href="{{ route('login.index') }}"><i class="fas fa-arrow-left me-1"></i> Back to Login</a>
            </div>

            @if (session('error'))
                <div class="alert alert-danger mx-5 mt-3 py-2 text-center" style="font-size: 14px;">
                    {{ session('error') }}
                </div>
            @endif
        </form>
    </div>
</body>
</html>
