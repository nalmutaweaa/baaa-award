@extends('layouts.app')

@section('content')
@include('partials.admin-menu')

<h2>Deleted Submissions</h2>
<p><a href="/admin/submissions" style="color:#C8202F;">← Back to submissions</a></p>

<div class="stats">
    <div class="stat"><strong>{{ $submissions->count() }}</strong><span>In trash</span></div>
</div>

@if ($submissions->isEmpty())
    <p class="hint">No deleted submissions.</p>
@else
<div class="table-wrap">
<table>
    <tr>
        <th>ID</th>
        <th>Representative</th>
        <th>Research Title</th>
        <th>Deleted on</th>
        <th>Action</th>
    </tr>
    @foreach ($submissions as $submission)
        <tr>
            <td>{{ $submission->id }}</td>
            <td>
                {{ $submission->full_name }}<br>
                <span class="hint">CPR: {{ $submission->cpr }}</span>
            </td>
            <td>{{ $submission->research_title }}</td>
            <td>{{ $submission->deleted_at->format('d M Y, H:i') }}</td>
            <td>
                <form method="POST" action="/admin/submissions/{{ $submission->id }}/restore">
                    @csrf
                    <button type="submit" class="btn-small">Restore</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
</div>
@endif
@endsection