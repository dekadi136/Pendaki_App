<!DOCTYPE html>
<html>

<head>
    <title>Login Ticket Counter</title>
</head>

<body>

    <h2>Login Ticket Counter</h2>

    @if ($errors->any())
        <p style="color:red">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('ticket.login.post') }}">
        @csrf

        <div>
            <label>Email:</label>
            <input type="email" name="email" required>
        </div>

        <br>

        <div>
            <label>Password:</label>
            <input type="password" name="password" required>
        </div>

        <br>

        <button type="submit">Login</button>
    </form>

</body>

</html>
