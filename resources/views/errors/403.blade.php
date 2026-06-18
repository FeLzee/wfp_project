<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 Forbidden Access</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container min-vh-100 d-flex align-items-center justify-content-center">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center p-5">
                <h1 class="display-5 fw-bold text-danger">403 Forbidden Access</h1>
                <p class="text-muted mb-4">
                    You do not have permission to access this page.
                </p>

                @if(auth()->check())
                    <a href="{{ url('/') }}" class="btn btn-primary">Back to Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
