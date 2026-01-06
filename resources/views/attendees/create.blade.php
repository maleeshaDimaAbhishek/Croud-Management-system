<!DOCTYPE html>
<html>
<head>
    <title>Register Attendee</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="container">
    <h2>Register Attendee</h2>

    <form method="POST" action="{{ route('attendees.store') }}">
        @csrf

        <label>Name</label>
        <input type="text" name="name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Phone</label>
        <input type="text" name="phone" required>

        <label>Category</label>
        <select name="category">
            <option>Balcony</option>
            <option>VIP</option>
            <option>VVIP</option>
            <option>Other</option>
        </select>

        <button type="submit">Register</button>
    </form>
</div>

</body>
</html>
