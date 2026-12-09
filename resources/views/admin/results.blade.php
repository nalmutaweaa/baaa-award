@include('partials.admin-menu')

<h1>Results</h1>

<form method="GET" action="/admin/results">
    <label>Show:</label>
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

    $total = $submissions->count();
    $completed = $submissions->filter($isCompleted)->count();
    $notStarted = $submissions->where('scores_count', 0)->count();
    $inProgress = $total - $completed - $notStarted;
    $flagged = $submissions->filter(fn ($s) => $s->scores->contains('flagged', true))->count();
@endphp

<h3>{{ $panel == 'all' ? 'All panels' : 'Panel ' . $panel }} overview</h3>
<div style="display:flex; gap:10px;">
    <div style="border:1px solid #ccc; padding:10px;"><strong>{{ $total }}</strong><br>Submissions</div>
    <div style="border:1px solid #ccc; padding:10px;"><strong>{{ $completed }}</strong><br>Completed</div>
    <div style="border:1px solid #ccc; padding:10px;"><strong>{{ $inProgress }}</strong><br>In progress</div>
    <div style="border:1px solid #ccc; padding:10px;"><strong>{{ $notStarted }}</strong><br>Not started</div>
    <div style="border:1px solid #ccc; padding:10px;"><strong>{{ $flagged }}</strong><br>Flagged</div>
</div>

<table border="1" cellpadding="6">
    <tr>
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

            if ($isFlagged) {
                $color = 'background:#ffe8b3'; #amber flagged
            } elseif ($submission->rank <= 5 && $isCompleted($submission)) {
                $color = 'background:#c8f7c5'; #green top 5 of its panel
            } elseif ($submission->scores_count == 0) {
                $color = 'color:#999'; #gray not graded
            } else {
                $color = ''; #white
            }
        @endphp
        <tr style="{{ $color }}">
            <td>{{ $submission->panel }}</td>
            <td>{{ $submission->rank }}</td>
            <td>{{ $submission->id }}</td>
            <td>{{ $submission->full_name }}</td>
            <td>{{ $submission->university }}</td>
            <td>{{ $submission->research_title }}</td>
            <td>
                @foreach ($submission->scores as $score)
                    {{ $score->user->name }}: {{ $score->flagged ? 'issue' : $score->score }}<br>
                @endforeach
            </td>
            <td>{{ $submission->scores_avg_score ? number_format($submission->scores_avg_score, 2) : '-' }}</td>
            <td>{{ $submission->scores_count }}/{{ $judgeCounts[$submission->panel] ?? 0 }}</td>
        </tr>
    @endforeach
</table>

<p>🟩 Top 5 of each panel (completed) · ⬜ Graded · 🟧 Flagged · Gray = not graded</p>