@extends('layouts.app')

@section('content')
@include('partials.admin-menu')

<h2>Submissions</h2>

<div class="stats">
    <div class="stat"><strong>{{ $submissions->count() }}</strong><span>Total submissions</span></div>
</div>

<p><a href="/admin/trash" style="color:#C8202F;">🗑️ Deleted submissions</a></p>

<div class="table-wrap">
<table>
    <tr>
        <th>ID</th>
        <th>Representative</th>
        <th>Contact</th>
        <th>Academic</th>
        <th>Research</th>
        <th>Files</th>
        <th>Comment</th>
        <th>Panel</th>
        <th>Date</th>
        <th>Actions</th>
    </tr>
    @foreach ($submissions as $submission)
        <tr>
            <td>{{ $submission->id }}</td>
            <td>
                {{ $submission->full_name }}<br>
                <span class="hint">CPR: {{ $submission->cpr }}</span>
            </td>
            <td>
                {{ $submission->email }}<br>
                <span class="hint">{{ $submission->phone }}</span>
            </td>
            <td>
                {{ $submission->university }} – {{ $submission->college }}<br>
                <span class="hint">{{ $submission->academic_level }} · Supervisor: {{ $submission->supervisor_name }}</span>
            </td>
            <td>
                {{ $submission->research_title }}<br>
                <span class="hint">
                    {{ ucfirst($submission->submission_type) }}
                    @if ($submission->team_members)
                        · Team: {{ $submission->team_members }}
                    @endif
                </span>
            </td>
            <td>
                <a href="/admin/open-pdf/{{ $submission->id }}" target="_blank">Research</a><br>
                <a href="/admin/open-presentation/{{ $submission->id }}" target="_blank">Presentation</a>
            </td>
            <td>{{ $submission->comment }}</td>
            <td>{{ $submission->panel ?? '-' }}</td>
            <td>{{ $submission->created_at->format('d M Y') }}</td>
            <td>
                <a href="/admin/submissions/{{ $submission->id }}/edit">Edit</a>
                <form method="POST" action="/admin/submissions/{{ $submission->id }}"
                      onsubmit="return confirm('Delete this submission?')" style="margin-top:6px;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-small">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
</div>
@endsection