<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - CCIP</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6fa;
        }
        .login-card {
            max-width: 420px;
            margin: auto;
            margin-top: 80px;
            padding: 35px 40px;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .brand {
            font-size: 26px;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 20px;
            text-align: center;
        }
        .btn-custom {
            background: #1f2937;
            color: #fff;
        }
        .btn-custom:hover {
            background: #374151;
            color: #fff;
        }
    </style>

</head>
<body>

<div class="container">

    <div class="login-card">

        <!-- Brand / Logo -->
        <div class="brand">Admin Login</div>

        <!-- Error Message -->
        @if(session('error'))
            <div class="alert alert-danger py-2">
                {{ session('error') }}
            </div>
        @endif

        <!-- Login Form -->
        <form action="/admin/login" method="POST">
            @csrf

            <div class="mb-3">
                <label>Email</label>
                <input type="email" class="form-control" required name="email" placeholder="Enter admin email">
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" class="form-control" required name="password" placeholder="Enter password">
            </div>

            <button type="submit" class="btn btn-custom w-100 mt-2">Login</button>
        </form>

    </div>
</div>

</body>
</html>
