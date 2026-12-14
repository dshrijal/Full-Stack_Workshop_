<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body style="font-family: sans-serif; max-width: 400px; margin: 60px auto;">
    <h2>Register</h2>

    @if ($errors->any())
        <div style="color: red;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register.submit') }}">
        @csrf
        <p>
            <label>Name</label><br>
            <input type="text" name="name" value="{{ old('name') }}" required style="width:100%">
        </p>
        <p>
            <label>Email</label><br>
            <input type="email" name="email" value="{{ old('email') }}" required style="width:100%">
        </p>
        <p>
            <label>Password</label><br>
            <input type="password" name="password" required style="width:100%">
        </p>
        <p>
            <label>Confirm Password</label><br>
            <input type="password" name="password_confirmation" required style="width:100%">
        </p>
        <button type="submit">Register</button>
    </form>

    <p>Already registered? <a href="{{ route('login') }}">Login</a></p>
</body>
</html>
