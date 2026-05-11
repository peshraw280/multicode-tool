<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Unavailable</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @include('partials.typography-head')
    <link href="{{ asset('css/redesign.css') }}" rel="stylesheet">
</head>
<body class="bg-light redesign">
    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4 p-lg-5">
                        <h1 class="h3 mb-3">Service Temporarily Unavailable</h1>
                        <p class="text-muted mb-0">{{ $message ?? 'Database is temporarily unavailable. Please try again shortly.' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
