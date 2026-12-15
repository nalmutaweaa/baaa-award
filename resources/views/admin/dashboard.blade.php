@extends('layouts.app')
@section('content')
@include('partials.admin-menu')

<h1>Admin Dashboard</h1>
<div class="cards">
    <a href="/admin/submissions">📄<br>View Submissions</a>
    <a href="/admin/judges">👩‍⚖️<br>Judges and Panels</a>
    <a href="/admin/results">🏆<br>Results</a>
</div>
@endsection