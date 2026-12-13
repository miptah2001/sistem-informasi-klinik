<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard {{ $role }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="card shadow">
            <div class="card-body text-center p-5">
                <h1 class="display-4">🎉</h1>
                <h3>Dashboard {{ $role }}</h3>
                <p class="text-muted">Modul 1 selesai! Login sebagai <strong>{{ auth()->user()->name }}</strong></p>
                <p>Role: 
                    @foreach(auth()->user()->getRoleNames() as $r)
                        <span class="badge bg-primary">{{ $r }}</span>
                    @endforeach
                </p>
                <hr>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-danger">Logout</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>