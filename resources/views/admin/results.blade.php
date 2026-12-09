@include('partials.admin-menu')

<h1>Results</h1>

<form method="GET" action="/admin/results">
    <label>Panel:</label>
    <select name="panel" onchange="this.form.submit()">
        @foreach ($panels as $p)
            <option value="{{ $p }}" @selected($p == $panel)>Panel {{ $p }}</option>
        @endforeach
    </select>
</form>

<p>{{ $submissions->count() }} submissions in Panel {{ $panel }}</p>

<table border="1" cellpadding="6">
    <tr>
        <th>Rank</th>
        <th>ID</th>
        <th>Full Name</th>
        <th>University</th>
        <th>Research Title</th>
        @foreach ($judges as $judge)
            <th>{{ $judge->name }}</th>
        @endforeach
        <th>Average</th>
        <th>Scored</th>
    </tr>

    @foreach ($submissions as $submission)
        <tr style="{{ $loop->index < 5 && $submission->scores_count > 0 ? 'background:#c8f7c5' : '' }}">
            <td>{{ $loop->iteration }}</td>
            <td>{{ $submission->id }}</td>
            <td>{{ $submission->full_name }}</td>
            <td>{{ $submission->university }}</td>
            <td>{{ $submission->research_title }}</td>
            @foreach ($judges as $judge)
                <td>{{ $submission->scores->firstWhere('user_id', $judge->id)->score ?? '-' }}</td>
            @endforeach
            <td>{{ $submission->scores_avg_score ? number_format($submission->scores_avg_score, 2) : '-' }}</td>
            <td>{{ $submission->scores_count }}/{{ $judges->count() }}</td>
        </tr>
    @endforeach
</table>