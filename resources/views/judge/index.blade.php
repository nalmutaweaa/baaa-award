<h1>Welcome, {{ $judge->name }}</h1>
<p>Panel {{ $judge->panel }} – {{ $submissions->count() }} submissions</p>

<div style="display:flex; gap:10px;">
    <div style="border:1px solid #ccc; padding:10px;">
        <strong>{{ $submissions->count() }}</strong><br>Total
    </div>
    <div style="border:1px solid #ccc; padding:10px;">
        <strong>{{ $myScores->count() }}</strong><br>Done
    </div>
    <div style="border:1px solid #ccc; padding:10px;">
        <strong>{{ $submissions->count() - $myScores->count() }}</strong><br>Remaining
    </div>
</div>

<form method="POST" action="/logout">
    @csrf
    <button type="submit">Log out</button>
</form>

@if (session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@if ($errors->any())
    <p style="color:red">{{ $errors->first() }}</p>
@endif

<table border="1" cellpadding="6">
    <tr>
        <th>ID</th>
        <th>Research Title</th>
        <th>File</th>
        <th>Score (out of 20)</th>
        <th>Comments</th>
        <th></th>
    </tr>
    @foreach ($submissions as $submission)
        @php $myScore = $myScores[$submission->id] ?? null; @endphp
        <tr>
            <td>{{ $submission->id }}</td>
            <td>{{ $submission->research_title }}</td>
            <td><a href="/judge/pdf/{{ $submission->id }}" target="_blank">View PDF</a></td>
            <form method="POST" action="/judge/score/{{ $submission->id }}">
                @csrf
                <td>
                    <input type="number" name="score" min="0" max="20" step="0.01"
                           value="{{ $myScore->score ?? '' }}" >
                    <br>
                <label> 
                    <input type="checkbox" name="flagged" value="1"@checked($myScore?->flagged)> Report issue
                </label>
                </td>
                <td>
                    <textarea name="comments">{{ $myScore->comments ?? '' }}</textarea>
                </td>
                <td>
                    <button type="submit">Save</button>
                    @if ($myScore) ✅ @endif
                </td>
            </form>
        </tr>
    @endforeach
</table>