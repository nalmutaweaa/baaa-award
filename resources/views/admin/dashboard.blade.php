@extends('layouts.app')
@section('content')
@include('partials.admin-menu')

<h1>Admin Dashboard</h1>

@php $closed = \App\Models\Setting::submissionsClosed(); @endphp
<div class="section" style="border:1px solid #eee; border-radius:10px; padding:16px 20px;">
    <strong>Submissions are {{ $closed ? 'CLOSED 🔒' : 'OPEN ✅' }}</strong>
    <p class="hint" style="margin:4px 0 12px;">
        {{ $closed ? 'Students see a "submissions are closed" message.' : 'Students can submit the registration form.' }}
    </p>
    <form method="POST" action="/admin/toggle-submissions"
          onsubmit="return confirm('{{ $closed ? 'Open submissions again?' : 'Close submissions? Students will no longer be able to submit.' }}')">
        @csrf
        <button type="submit" class="btn-small">{{ $closed ? 'Open submissions' : 'Close submissions' }}</button>
    </form>
</div>
<div class="cards">
    <a href="/admin/submissions">📄<br>View Submissions</a>
    <a href="/admin/judges">👩‍⚖️<br>Judges and Panels</a>
    <a href="/admin/results">🏆<br>Results</a>
</div>
@endsection