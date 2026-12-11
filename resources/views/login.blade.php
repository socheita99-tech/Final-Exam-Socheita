<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { margin: 0; background-color: #f4f6f9; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .card { background: #fff; width: 400px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); overflow: hidden; border: 1px solid #e0e0e0; }
        .card-header { background: #f8f9fa; padding: 20px; text-align: center; border-bottom: 1px solid #e0e0e0; }
        .card-header h2 { margin: 0; color: #333; font-size: 24px; }
        .card-body { padding: 25px; }
        .form-group { margin-bottom: 18px; }
        label { display: block; margin-bottom: 6px; color: #444; font-weight: 500; font-size: 14px; }
        input { width: 100%; padding: 11px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background-color: #eef4ff; font-size: 15px; outline: none; }
        input:focus { border-color: #0d6efd; box-shadow: 0 0 0 3px rgba(13,110,253,0.15); }
        .btn-primary { width: 100%; padding: 12px; background-color: #0d6efd; color: white; border: none; border-radius: 6px; font-size: 16px; font-weight: 600; cursor: pointer; }
        .btn-primary:hover { background-color: #0b5ed7; }
        .alert-danger { background: #f8d7da; color: #842029; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 14px; }
        .text-center { text-align: center; margin-top: 15px; font-size: 14px; }
        a { color: #0d6efd; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="card">
        <div class="card-header">
            <h2>Login Form</h2>
        </div>
        <div class="card-body">
            @if($errors->any())
                <div class="alert-danger">{{ $errors->first() }}</div>
            @endif
            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Email address</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="adminwoman@gmail.com" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="•••••" required>
                </div>
                <button type="submit" class="btn-primary">Login</button>
            </form>
            <div class="text-center">
                <a href="{{ route('register') }}">Don't have an account? Register</a>
            </div>
        </div>
    </div>
</body>
</html>
