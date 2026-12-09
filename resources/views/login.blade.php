<h1> Admin Login  </h1>
@if ($errors->any())
    <p>{{ $errors->first() }}</p>
@endif

<form method="POST" action="/login">
    @csrf
    <label>Email:</label>
    <input type="email" name="email" value="{{ old('email') }}" required><br>

    <label>Password:</label>
    <input type="password" name="password" required><br>

    <button type="submit">Login</button>

</form>