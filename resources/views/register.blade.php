<h1>Best Award Research Award Submissions </h1>

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="/register" enctype="multipart/form-data">
    @csrf
    <label> Full Name:</label>
    <input type="text" name="full_name" value="{{ old('full_name') }}" required><br>

    <label> Phone Number:</label>
    <input type="text" name="phone" value="{{ old('phone') }}"  pattern="[0-9]{8}" maxlength="8" inputmode="numeric"
    title="Phone number must be 8 digits" required><br>

    <label>Email:</label>
    <input type="email" name="email" value="{{ old('email') }}" required><br>

    <label>CPR:</label>
    <input type="text" name="cpr" value="{{old('cpr')}}"  pattern="[0-9]{9}" maxlength="9" inputmode="numeric"
    title="CPR must be 9 digits" required> <br>

    <label>University Name:</label>
    <input type="text" name="university" value="{{old('university')}}"  required> <br>    

    <label>College Name:</label>
    <input type="text" name="college" value="{{old('college')}}"  required> <br>

    <label>Research Supervisor:</label>
    <input type="text" name="supervisor_name" value="{{old('supervisor_name')}}"  required> <br>

    <label>Research Title:</label>
    <input type="text" name="research_title" value="{{old('research_title')}}"  required> <br>

    <label>Upload File (PDF):</label>
    <input type="file" name="research" accept=".pdf" required><br>
    <label>Comment:</label>
    <textarea name="comment">{{ old('comment') }}</textarea><br>

    <button type="submit">Submit</button>
</form>