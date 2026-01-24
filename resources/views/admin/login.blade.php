<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Court Case Information Portal</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: "Inter", sans-serif;
        }
        .login-container {
            max-width: 900px;
            width: 100%;
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }
        .login-header {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: white;
            padding: 40px;
            text-align: center;
        }
        .login-header h1 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .login-header p {
            font-size: 16px;
            opacity: 0.8;
        }
        .login-content {
            padding: 40px;
        }
        .login-tabs {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
        }
        .login-tab {
            flex: 1;
            padding: 15px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            cursor: pointer;
            text-align: center;
            transition: all 0.3s;
            background: #f9fafb;
        }
        .login-tab.active {
            border-color: #667eea;
            background: #f0f4ff;
        }
        .login-tab h3 {
            font-size: 18px;
            font-weight: 600;
            margin: 0 0 5px 0;
        }
        .login-tab p {
            font-size: 13px;
            color: #6b7280;
            margin: 0;
        }
        .login-tab.active h3 {
            color: #667eea;
        }
        .login-form {
            display: none;
        }
        .login-form.active {
            display: block;
        }
        .form-label {
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 8px;
        }
        .form-control, .input-group-text {
            border-radius: 8px;
            border: 1px solid #d1d5db;
            padding: 10px 12px;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            width: 100%;
            margin-top: 15px;
            transition: all 0.3s;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
            color: white;
        }
        .alert {
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .text-muted-small {
            font-size: 13px;
            color: #6b7280;
            text-align: center;
            margin-top: 15px;
        }
        .error-message {
            color: #dc2626;
            font-size: 13px;
        }

        @media (max-width: 576px) {
            .login-header {
                padding: 30px;
            }
            .login-header h1 {
                font-size: 24px;
            }
            .login-content {
                padding: 20px;
            }
            .login-tabs {
                flex-direction: column;
            }
        }
    </style>

</head>
<body>

<div class="login-container mx-auto">

    <!-- Header -->
    <div class="login-header">
        <h1><i class="bi bi-scales"></i> CCIP</h1>
        <p>Court Case Information Portal</p>
    </div>

    <!-- Content -->
    <div class="login-content">

        <!-- Login Type Selection -->
        <div class="login-tabs">
            <div class="login-tab active" onclick="switchTab('admin')">
                <h3><i class="bi bi-person-badge"></i> Admin</h3>
                <p>Administrator Access</p>
            </div>
            <div class="login-tab" onclick="switchTab('client')">
                <h3><i class="bi bi-person-check"></i> Client</h3>
                <p>Client Access</p>
            </div>
        </div>

        <!-- Admin Login Form -->
        <form action="/admin/login" method="POST" class="login-form active" id="admin-form">
            @csrf

            @if(session('error'))
                <div class="alert alert-danger py-2">
                    {{ session('error') }}
                </div>
            @endif

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" class="form-control" name="email" required placeholder="Enter your email">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control" name="password" required placeholder="Enter your password">
                </div>
            </div>

            <button type="submit" class="btn btn-login">Login as Admin</button>
        </form>

        <!-- Client Login Form -->
        <form action="{{ route('client.login.submit') }}" method="POST" class="login-form" id="client-form">
            @csrf

            @if(session('error'))
                <div class="alert alert-danger py-2">
                    {{ session('error') }}
                </div>
            @endif

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" class="form-control" name="email" required placeholder="Enter your email">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control" name="password" required placeholder="Enter your password">
                </div>
            </div>

            <button type="submit" class="btn btn-login">Login as Client</button>

            <div class="text-muted-small">
                Don't have an account? <a href="{{ route('client.register') }}" class="text-primary fw-semibold">Create one</a>
            </div>
        </form>

    </div>
</div>

<script>
    function switchTab(tab) {
        // Hide all forms
        document.getElementById('admin-form').classList.remove('active');
        document.getElementById('client-form').classList.remove('active');
        
        // Remove active class from all tabs
        document.querySelectorAll('.login-tab').forEach(el => {
            el.classList.remove('active');
        });
        
        // Show selected form
        document.getElementById(tab + '-form').classList.add('active');
        
        // Add active class to selected tab
        event.target.closest('.login-tab').classList.add('active');
    }
</script>

</body>
</html>
