@extends('layouts.app')

@section('content')
@include('partials.admin-menu')

<h2>Edit Submission #{{ $submission->id }}</h2>

<form method="POST" action="/admin/submissions/{{ $submission->id }}">
    @csrf
    @method('PUT')

    <div class="section">
        <h2>1. Representative</h2>
        <div class="row">
            <div class="field">
                <label>Full Name</label>
                <input type="text" name="full_name" value="{{ old('full_name', $submission->full_name) }}">
            </div>
            <div class="field">
                <label>CPR</label>
                <input type="text" name="cpr" value="{{ old('cpr', $submission->cpr) }}">
            </div>
        </div>
        <div class="row">
            <div class="field">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email', $submission->email) }}">
            </div>
            <div class="field">
                <label>Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $submission->phone) }}">
            </div>
        </div>
    </div>

    <div class="section">
        <h2>2. Academic</h2>
        <div class="row">
            <div class="field">
                <label>University</label>
                <input type="text" name="university" value="{{ old('university', $submission->university) }}">
            </div>
            <div class="field">
                <label>College</label>
                <input type="text" name="college" value="{{ old('college', $submission->college) }}">
            </div>
        </div>
        <div class="row">
            <div class="field">
                <label>Academic Level</label>
                <select name="academic_level">
                    <option value="Bachelor" @selected(old('academic_level', $submission->academic_level) == 'Bachelor')>Bachelor</option>
                    <option value="Master" @selected(old('academic_level', $submission->academic_level) == 'Master')>Master</option>
                </select>
            </div>
            <div class="field">
                <label>Supervisor</label>
                <input type="text" name="supervisor_name" value="{{ old('supervisor_name', $submission->supervisor_name) }}">
            </div>
        </div>
    </div>

    <div class="section">
        <h2>3. Research</h2>
        <div class="field">
            <label>Research Title</label>
            <input type="text" name="research_title" value="{{ old('research_title', $submission->research_title) }}">
        </div>
        <div class="row">
            <div class="field">
                <label>Submission Type</label>
                <select name="submission_type">
                    <option value="individual" @selected(old('submission_type', $submission->submission_type) == 'individual')>Individual</option>
                    <option value="group" @selected(old('submission_type', $submission->submission_type) == 'group')>Group</option>
                </select>
            </div>
            <div class="field">
                <label>Panel</label>
                <input type="text" name="panel" value="{{ old('panel', $submission->panel) }}" inputmode="numeric">
                <p class="hint">Can't be changed after judging starts.</p>
            </div>
        </div>
        <div class="field">
            <label>Team Members</label>
            <textarea name="team_members">{{ old('team_members', $submission->team_members) }}</textarea>
        </div>
        <div class="field">
            <label>Comment</label>
            <textarea name="comment" maxlength="255">{{ old('comment', $submission->comment) }}</textarea>
        </div>
    </div>

    <button type="submit" class="btn">Save changes</button>
    <a href="/admin/submissions" style="margin-left:12px; color:#777;">Cancel</a>
</form>
@endsection