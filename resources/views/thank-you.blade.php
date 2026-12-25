@extends('layouts.app')

@section('content')
<div class="thanks">
    <h2>Thank you for registering!</h2>

    <div class="id-box">
        <span>Your submission ID</span>
        <strong>#{{ $id }}</strong>
    </div>

    <p>📸 Please take a screenshot of your ID.</p>
    <p>You will be contacted if selected.</p>

    <a href="/" class="btn" style="margin-top:14px;">Back to home</a>
</div>
@endsection
