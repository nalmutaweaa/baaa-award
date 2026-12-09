@include('partials.admin-menu')

<h1>Judges</h1>

@if (session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@if (session('error'))
    <p style="color:red">{{ session('error') }}</p>
@endif

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li style="color:red">{{ $error }}</li>
        @endforeach
    </ul>
@endif

<h2>Add a judge</h2>
<form method="POST" action="/admin/judges">
    @csrf
    <label>Name:</label>
    <input type="text" name="name" value="{{ old('name') }}" required><br>

    <label>Email:</label>
    <input type="email" name="email" value="{{ old('email') }}" required><br>

    <label>PIN (4 digits):</label>
    <input type="text" name="pin" pattern="[0-9]{4}" maxlength="4" inputmode="numeric" required><br>

    <label>Panel:</label>
    <input type="number" name="panel" min="1" value="{{ old('panel') }}" required><br>

    <button type="submit">Add judge</button>
</form>

<h2>All judges</h2>
<table border="1" cellpadding="6">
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
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>

<h2>Send submissions to judges</h2>
<form method="POST" action="/admin/assign-panels"
      onsubmit="return confirm('Send all submissions to the judges? Do this only after removing duplicates.')">
    @csrf
    <button type="submit">Send to judges</button>
</form>