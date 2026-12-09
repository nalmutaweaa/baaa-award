<nav>
    <a href="/admin">Dashboard</a> |
    <a href="/admin/submissions">Submissions</a> |
    <a href="/admin/judges">Judges</a> |
    <a href="/admin/results">Results</a>
    <form method="POST" action="/logout" style="display:inline">
        @csrf
        <button type="submit">Log out</button>
    </form>
</nav>
<hr>