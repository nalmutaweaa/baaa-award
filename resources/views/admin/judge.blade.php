@extends('layouts.app')

@section('content')
@include('partials.admin-menu')

<h2>Judges and Panels</h2>

<div class="stats">
    <div class="stat"><strong>{{ $judges->count() }}</strong><span>Judges</span></div>
    <div class="stat"><strong>{{ $judges->pluck('panel')->unique()->count() }}</strong><span>Panels</span></div>
</div>

<!-- 1. add judge -->
<div class="section">
    <h2>1. Add a judge</h2>
    <form method="POST" action="/admin/judges">
        @csrf
        <div class="row">
            <div class="field">
                <label>Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required>
            </div>
            <div class="field">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required>
            </div>
        </div>
        <div class="row">
            <div class="field">
                <label>PIN (4 digits)</label>
                <input type="text" name="pin" pattern="[0-9]{4}" maxlength="4" inputmode="numeric" required>
                <p class="hint">Write it down. It can't be shown again.</p>
            </div>
            <div class="field">
                <label>Panel</label>
                <input type="text" name="panel" value="{{ old('panel') }}" pattern="[0-9]+" inputmode="numeric" required>
            </div>
        </div>
        <button type="submit" class="btn">Add judge</button>
    </form>
</div>

<!-- 2. all judges -->
<div class="section">
    <h2>2. All judges</h2>
    @if ($judges->isEmpty())
        <p class="hint">No judges yet.</p>
    @else
    <div class="table-wrap">
    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Panel</th>
            <th>Action</th>
        </tr>
        @foreach ($judges as $judge)
            <tr>
                <td>{{ $judge->name }}</td>
                <td>{{ $judge->email }}</td>
                <td>{{ $judge->panel }}</td>
                <td>
                    <form method="POST" action="/admin/judges/{{ $judge->id }}"
                          onsubmit="return confirm('Delete this judge?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-small">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
    </div>
    @endif
</div>

<!-- 3. send -->
<div class="section">
    <h2>3. Send submissions to judges</h2>
    <p class="hint">Do this once, after removing duplicates. Submissions are divided equally between the panels. It can't be done after judging starts.</p>
    <form method="POST" action="/admin/assign-panels"
          onsubmit="return confirm('Send all submissions to the judges? Do this only after removing duplicates.')">
        @csrf
        <button type="submit" class="btn">Send to judges</button>
    </form>
</div>
@endsection