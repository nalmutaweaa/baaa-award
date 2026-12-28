<!DOCTYPE html>
<html dir="@yield('dir', 'ltr')">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Accounting Excellence Award 2027</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500&family=Noto+Sans+Arabic:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

{{-- home page has its own navbar, other pages keep the red header --}}
@hasSection('navbar')
    @yield('navbar')
@else
    <div class="header">
        <h1>Accounting Excellence Award 2027</h1>
        <p>Bahrain Accountants & Auditors Association</p>
    </div>
@endif

<div class="container wide">
    @if (session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="errors">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <ul class="errors">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    @yield('content')
</div>

</body>
</html>