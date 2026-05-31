<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body style="background-color: rgb(216, 219, 221);">
    <div class="container rounded-3 bg-light mt-5 p-4 shadow" style="width: 500px">
        <h2 class="text-secondary text-center fw-bold mb-4">Reset Password</h2>
        
        <form action="{{ route('reset.pass.verify') }}" method="post">
            @csrf
            <input type="hidden" name="id" value="{{ $id }}">
            
            <div class="mx-5 my-4">
                <label for="password" class="form-label fw-bold">New Password:</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" class="form-control rounded-end" placeholder="Min 4 characters" required>
                </div>
                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mx-5 my-4">
                <label for="password_confirmation" class="form-label fw-bold">Confirm Password:</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-check-circle"></i></span>
                    <input type="password" name="password_confirmation" class="form-control rounded-end" placeholder="Confirm new password" required>
                </div>
            </div>

            <div class="d-flex justify-content-center my-3">
                <button type="submit" class="btn btn-danger px-4">Update Password</button>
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
