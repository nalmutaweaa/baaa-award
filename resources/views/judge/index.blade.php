@extends('layouts.app')

@section('content')

<div class="nav">
    <span>Welcome, <strong>{{ $judge->name }}</strong> · Panel {{ $judge->panel }}</span>
    <form method="POST" action="/logout">
        @csrf
        <button type="submit" class="btn-small">Log out</button>
    </form>
</div>

<div class="stats">
    <div class="stat"><strong>{{ $submissions->count() }}</strong><span>Total</span></div>
    <div class="stat"><strong>{{ $myScores->count() }}</strong><span>Done</span></div>
    <div class="stat"><strong>{{ $submissions->count() - $myScores->count() }}</strong><span>Remaining</span></div>
</div>

<p class="hint">Score each research out of 20. If there is a problem with a submission, tick "Report issue" instead of scoring.</p>

<div class="table-wrap">
<table>
    <tr>
        <th>ID</th>
        <th>Research Title</th>
        <th>Files</th>
        <th>Score (out of 20)</th>
        <th>Comment</th>
        <th></th>
    </tr>
    @foreach ($submissions as $submission)
        @php $myScore = $myScores[$submission->id] ?? null; @endphp
        <tr>
            <td>{{ $submission->id }}</td>
            <td>{{ $submission->research_title }}</td>
            <td>
                <a href="/judge/pdf/{{ $submission->id }}" target="_blank">PDF</a><br>
                <a href="/judge/presentation/{{ $submission->id }}">PPTX</a>
            </td>
            <form method="POST" action="/judge/score/{{ $submission->id }}">
                @csrf
                <td>
                    <input type="number" name="score" min="0" max="20" step="0.01"
                           value="{{ $myScore->score ?? '' }}"
                           style="width:90px; padding:8px; border:1px solid #ddd; border-radius:6px;">
                    <br>
                    <label class="choice" style="margin-top:6px;">
                        <input type="checkbox" name="flagged" value="1" @checked($myScore?->flagged)> Report issue
                    </label>
                </td>
                <td>
                    <textarea name="comments" placeholder="Optional"
                              style="width:100%; min-height:50px; padding:8px; border:1px solid #ddd; border-radius:6px; font-family:inherit;">{{ $myScore->comments ?? '' }}</textarea>
                </td>
                <td>
                    <button type="submit" class="btn-small">Save</button>
                    @if ($myScore) ✅ @endif
                </td>
            </form>
        </tr>
    @endforeach
</table>
</div>
@endsection