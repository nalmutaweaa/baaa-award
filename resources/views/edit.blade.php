<h1>Edit Submission #{{ $submission->id }}</h1>

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="/admin/submissions/{{ $submission->id }}">
    @csrf
    @method('PUT')

    <label>Full Name:</label>
    <input type="text" name="full_name" value="{{ old('full_name', $submission->full_name) }}"><br>

    <label>Phone:</label>
    <input type="text" name="phone" value="{{ old('phone', $submission->phone) }}"><br>

    <label>Email:</label>
    <input type="email" name="email" value="{{ old('email', $submission->email) }}"><br>

    <label>CPR:</label>
    <input type="text" name="cpr" value="{{ old('cpr', $submission->cpr) }}"><br>

    <label>University:</label>
    <input type="text" name="university" value="{{ old('university', $submission->university) }}"><br>

    <label>College:</label>
    <input type="text" name="college" value="{{ old('college', $submission->college) }}"><br>

    <label>Supervisor:</label>
    <input type="text" name="supervisor_name" value="{{ old('supervisor_name', $submission->supervisor_name) }}"><br>

    <label>Research Title:</label>
    <input type="text" name="research_title" value="{{ old('research_title', $submission->research_title) }}"><br>

    <label>Comments:</label>
    <textarea name="comment">{{ old('comment', $submission->comment) }}</textarea><br>

    <button type="submit">Save changes</button>
    <a href="/admin">Cancel</a>
</form>