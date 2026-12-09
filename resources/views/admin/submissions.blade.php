@include('partials.admin-menu')
<h1>Submissions</h1>

@if (session('success'))
    <p>{{ session('success') }}</p>
@endif

<p>Total Submissions: {{ $submissions->count() }}</p>
<a href="/admin/trash">🗑️ Deleted submissions</a>
<table border="1" cellpadding="6">
    <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Phone</th>
        <th>Email</th>
        <th>CPR</th>
        <th>University</th>
        <th>College</th>
        <th>Supervisor Name</th>
        <th>Research Title</th>
        <th>Comments</th>
        <th>Actions</th>
        <th>Date</th>
        <th>Panel</th>

    </tr>
    @foreach ($submissions as $submission)
        <tr>
            <td>{{ $submission->id }}</td>
            <td>{{ $submission->full_name }}</td>
            <td>{{ $submission->phone }}</td>
            <td>{{ $submission->email }}</td>
            <td>{{ $submission->cpr }}</td>
            <td>{{ $submission->university }}</td>
            <td>{{ $submission->college }}</td>
            <td>{{ $submission->supervisor_name }}</td>
            <td>{{ $submission->research_title }}</td>
            <td>{{$submission->comment}}</td>
            <td>
                <a href="/admin/open-pdf/{{ $submission->id }}" target="_blank">View</a>|
                <a href="/admin/submissions/{{ $submission->id }}/edit">Edit</a>
                <form method="POST" action="/admin/submissions/{{ $submission->id }}"
                    onsubmit="return confirm('Delete this submission?')" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </td>
            <td>{{ $submission->created_at->format('d M Y, H:i') }}</td>
            <td>{{ $submission->panel ?? 'Not assigned' }}</td>
        </tr>
        @endforeach
</table>