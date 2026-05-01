<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Rice Sales System') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: radial-gradient(circle at top right, #eaf7ef 0%, #f4f7f2 35%, #f6f8fb 100%);
        }
        .auth-shell {
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(20, 40, 30, 0.12);
            background: #fff;
        }
        .auth-visual {
            min-height: 540px;
            color: #fff;
            background: linear-gradient(120deg, rgba(25,135,84,0.88), rgba(30,122,88,0.82)),
                        url('https://images.unsplash.com/photo-1574323347407-f5e1ad6d020b?auto=format&fit=crop&w=1300&q=80') center/cover;
        }
    </style>
</head>
<body>
    <div class="container py-4 py-md-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="auth-shell">
                    <div class="row g-0">
                        <div class="col-md-5 d-none d-md-flex auth-visual p-4 p-lg-5 flex-column justify-content-between">
                            <div>
                                <h3 class="fw-bold mb-2">Rice Sales System</h3>
                                <p class="mb-0">Departmental Practice Activity 1</p>
                            </div>
                            <div>
                                <p class="mb-1"><i class="bi bi-check-circle-fill me-2"></i>Manage rice products and stock</p>
                                <p class="mb-1"><i class="bi bi-check-circle-fill me-2"></i>Create orders with automatic totals</p>
                                <p class="mb-0"><i class="bi bi-check-circle-fill me-2"></i>Track payments and status easily</p>
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="p-4 p-lg-5">
                                {{ $slot }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
