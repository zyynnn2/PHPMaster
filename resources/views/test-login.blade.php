<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <title>Laravel Login Test</title>
</head>

<body>

<h1>Laravel Login Test</h1>

<form method="POST" action="/login">

    @csrf

    <div>
        <label>Email</label>

        <input
            type="email"
            name="email"
            value="website2k51@gmail.com"
            required
        >
    </div>

    <br>

    <div>
        <label>Password</label>

        <input
            type="password"
            name="password"
            placeholder="Enter password"
            required
        >
    </div>

    <br>

    <button type="submit">
        Login
    </button>

</form>

</body>

</html>