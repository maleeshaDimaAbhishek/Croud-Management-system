<!DOCTYPE html>
<html>
<head>
    <title>Attendee List</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="container">
    <h2>Crowd Management</h2>

    <a href="{{ route('attendees.create') }}">➕ Add New Attendee</a>

    <br><br>

    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Category</th>
            <th>Actions</th>
        </tr>

        @foreach($attendees as $a)
        <tr>
            <td>{{ $a->name }}</td>
            <td>{{ $a->email }}</td>
            <td>{{ $a->phone }}</td>
            <td>{{ $a->category }}</td>
            <td>
                <a href="{{ route('attendees.edit', $a->id) }}">Edit</a>

                <form method="POST" action="{{ route('attendees.destroy', $a->id) }}" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button class="delete-btn">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>

</body>
</html>
