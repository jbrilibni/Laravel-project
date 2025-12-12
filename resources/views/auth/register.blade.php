<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - LIGALite</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: #2f353b;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .card {
            background: #fff;
            width: 380px;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
            text-align: center;
        }
        .card h2 {
            margin-bottom: 25px;
        }
        input {
            width: 100%;
            padding: 13px;
            margin-top: 12px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        button {
            width: 100%;
            background: #0d6efd;
            padding: 12px;
            border: none;
            margin-top: 18px;
            border-radius: 6px;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
        }
        .link {
            margin-top: 12px;
        }
        a { color: #0d6efd; text-decoration: none; }
    </style>
</head>
<body>

<div class="card">
    <h2>Create Account</h2>

    <form action="{{ route('register.form') }}" method="POST">
        @csrf
        
        <input type="text" name="name" placeholder="Full Name" required>

        <input type="email" name="email" placeholder="Email" required>

        <input type="password" name="password" placeholder="Password" required>

        <input type="password" name="password_confirmation" placeholder="Confirm Password" required>

        <button type="submit">Register</button>
    </form>

    <div class="link">
        Already have an account? <a href="{{ route('register.form') }}">Log In</a>
    </div>
</div>

</body>
</html>
