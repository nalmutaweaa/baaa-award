<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Accounting Excellence Award 2027</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500&family=Noto+Sans+Arabic:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="header">
    <h1>Accounting Excellence Award 2027</h1>
    <p>Bahrain Accountants & Auditors Association – Research Submission</p>
</div>

<div class="container">

    @if (session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <ul class="errors">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="/register" enctype="multipart/form-data">
        @csrf

        <!-- 1. personal -->
        <div class="section">
            <h2>1. Your Information (Team Representative)</h2>
            <div class="row">
                <div class="field">
                    <label>Full Name</label>
                    <input type="text" name="full_name" value="{{ old('full_name') }}" required>
                </div>
                <div class="field">
                    <label>CPR</label>
                    <input type="text" name="cpr" value="{{ old('cpr') }}" pattern="[0-9]{9}" maxlength="9" inputmode="numeric" required>
                </div>
            </div>
            <div class="row">
                <div class="field">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div class="field">
                    <label>Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" pattern="[0-9]{8}" maxlength="8" inputmode="numeric" required>
                </div>
            </div>
        </div>

        <!-- 2. academic -->
        <div class="section">
            <h2>2. Academic Information</h2>
            <div class="row">
                <div class="field">
                    <label>University</label>
                    <input type="text" name="university" value="{{ old('university') }}" required>
                </div>
                <div class="field">
                    <label>College</label>
                    <input type="text" name="college" value="{{ old('college') }}" required>
                </div>
            </div>
            <div class="row">
                <div class="field">
                    <label>Academic Level</label>
                    <select name="academic_level" required>
                        <option value="">Choose…</option>
                        <option value="Bachelor" @selected(old('academic_level') == 'Bachelor')>Bachelor</option>
                        <option value="Master" @selected(old('academic_level') == 'Master')>Master</option>
                    </select>
                </div>
                <div class="field">
                    <label>Research Supervisor</label>
                    <input type="text" name="supervisor_name" value="{{ old('supervisor_name') }}" required>
                </div>
            </div>
        </div>

        <!-- 3. research -->
        <div class="section">
            <h2>3. Research Details</h2>
            <div class="field">
                <label>Research Title</label>
                <input type="text" name="research_title" value="{{ old('research_title') }}" required>
            </div>

            <div class="field">
                <label>Submission Type</label>
                <label class="choice">
                    <input type="radio" name="submission_type" value="individual" @checked(old('submission_type', 'individual') == 'individual')> Individual
                </label>
                <label class="choice">
                    <input type="radio" name="submission_type" value="group" @checked(old('submission_type') == 'group')> Group
                </label>
            </div>

            <div class="field" id="team-box">
                <label>Team Members</label>
                <textarea name="team_members" placeholder="Full name of each member, one per line">{{ old('team_members') }}</textarea>
            </div>

            <div class="field">
                <label>Comment (optional)</label>
                <textarea name="comment" maxlength="255" placeholder="For example, if this is a resubmission">{{ old('comment') }}</textarea>
            </div>
        </div>

        <!-- 4. files -->
        <div class="section">
            <h2>4. Upload Files</h2>
            <div class="row">
                <div class="field">
                    <label>Full Research Report (PDF)</label>
                    <input type="file" name="research" accept=".pdf" required>
                    <p class="hint">Max 10 MB</p>
                </div>
                <div class="field">
                    <label>Presentation (PDF)</label>
                    <input type="file" name="presentation" accept=".pdf" required>
                    <p class="hint">Official template saved as PDF, with no names or personal information. Max 20 MB</p>
                </div>
            </div>
        </div>

        <div class="field">
            <label class="terms">
                <input type="checkbox" name="terms" value="1" required>
                I confirm that all information is correct, all team members agreed to this submission,
                the research is original, and any significant use of AI is disclosed.
            </label>
        </div>

        <button type="submit" class="btn">Submit</button>
    </form>
</div>

<script>
    // show team members only for groups
    const teamBox = document.getElementById('team-box');
    const radios = document.querySelectorAll('input[name="submission_type"]');

    function toggleTeam() {
        const type = document.querySelector('input[name="submission_type"]:checked').value;
        teamBox.style.display = type === 'group' ? 'block' : 'none';
    }

    radios.forEach(r => r.addEventListener('change', toggleTeam));
    toggleTeam();
</script>

</body>
</html>