@extends('layouts.app')

@section('content')
@include('partials.admin-menu')

<h2>Results</h2>

{{-- panel filter (separate form, GET) --}}
<form method="GET" action="/admin/results" class="field" style="max-width: 250px;">
    <label>Show</label>
    <select name="panel" onchange="this.form.submit()">
        <option value="all" @selected($panel == 'all')>All submissions</option>
        @foreach ($panels as $p)
            <option value="{{ $p }}" @selected($panel == $p)>Panel {{ $p }}</option>
        @endforeach
    </select>
</form>

@php
    #is this submission scored by all its panel's judges?
    $isCompleted = fn ($s) => $s->scores_count >= ($judgeCounts[$s->panel] ?? 0);

    #numbers for the stat boxes
    $total = $submissions->count();
    $completed = $submissions->filter($isCompleted)->count();
    $notStarted = $submissions->where('scores_count', 0)->count();
    $inProgress = $total - $completed - $notStarted;
    $flagged = $submissions->filter(fn ($s) => $s->scores->contains('flagged', true))->count();
@endphp

<h3>{{ $panel == 'all' ? 'All panels' : 'Panel ' . $panel }} overview</h3>
<div class="stats">
    <div class="stat"><strong>{{ $total }}</strong><span>Submissions</span></div>
    <div class="stat"><strong>{{ $completed }}</strong><span>Completed</span></div>
    <div class="stat"><strong>{{ $inProgress }}</strong><span>In progress</span></div>
    <div class="stat"><strong>{{ $notStarted }}</strong><span>Not started</span></div>
    <div class="stat"><strong>{{ $flagged }}</strong><span>Flagged</span></div>
</div>

{{-- export form (POST): sends the ticked ids --}}
<form method="POST" action="/admin/results/export">
    @csrf
    <button type="submit" class="btn-small">Export selected (CSV)</button>

<div class="table-wrap">
<table>
    <tr>
        <th>Select</th>
        <th>Panel</th>
        <th>Rank</th>
        <th>ID</th>
        <th>Full Name</th>
        <th>University</th>
        <th>Research Title</th>
        <th>Scores</th>
        <th>Average</th>
        <th>Scored</th>
    </tr>

    @foreach ($submissions as $submission)
        @php
            $isFlagged = $submission->scores->contains('flagged', true);

            #row color
            if ($isFlagged) {
                $color = 'row-flag'; #amber flagged
            } elseif ($submission->rank <= 7 && $isCompleted($submission)) {
                $color = 'row-top'; #green top 7 of its panel
            } elseif ($submission->scores_count == 0) {
                $color = 'row-none'; #gray not graded
            } else {
                $color = ''; #white
            }
        @endphp
        <tr class="{{ $color }}">
            {{-- ticked ids go to the export as a list --}}
            <td><input type="checkbox" name="ids[]" value="{{ $submission->id }}"></td>
            <td>{{ $submission->panel }}</td>
            <td>{{ $submission->rank }}</td>
            <td>{{ $submission->id }}</td>
            <td>{{ $submission->full_name }}</td>
            <td>{{ $submission->university }}</td>
            <td>{{ $submission->research_title }}</td>
            <td>
                {{-- each judge's score, or "issue" if flagged --}}
                @foreach ($submission->scores as $score)
                    {{ $score->user->name ?? 'Deleted judge' }}: {{ $score->flagged ? 'issue' : $score->score }}<br>
                @endforeach
            </td>
            <td>{{ $submission->scores_avg_score ? number_format($submission->scores_avg_score, 2) : '-' }}</td>
            <td>{{ $submission->scores_count }}/{{ $judgeCounts[$submission->panel] ?? 0 }}</td>
        </tr>
    @endforeach
</table>
</div>
</form>

<p class="hint">🟩 Top 7 of each panel (completed) · ⬜ Graded · 🟧 Flagged · Gray = not graded</p>
@endsection