<h1>Deleted Submissions</h1>
<a href="/admin">← Back to submissions</a>

@if (session('success'))
    <p>{{ session('success') }}</p>
@endif

<table border="1" cellpadding="6">
    <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Research Title</th>
        <th>Deleted on</th>
        <th>Action</th>
    </tr>
    @foreach ($submissions as $submission)
        <tr>
            <td>{{ $submission->id }}</td>
            <td>{{ $submission->full_name }}</td>
            <td>{{ $submission->research_title }}</td>
            <td>{{ $submission->deleted_at->format('d M Y, H:i') }}</td>
            <td>
                <form method="POST" action="/admin/submissions/{{ $submission->id }}/restore">
                    @csrf
                    <button type="submit">Restore</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>