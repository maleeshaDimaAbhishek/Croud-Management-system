<!DOCTYPE html>
<html>
<head>
    <title>Edit Attendee</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="container">
    <h2>Edit Attendee</h2>

    <form method="POST" action="{{ route('attendees.update', $attendee->id) }}">
        @csrf
        @method('PUT')

        <label>Name</label>
        <input type="text" name="name" value="{{ $attendee->name }}">

        <label>Email</label>
        <input type="email" name="email" value="{{ $attendee->email }}">

        <label>Phone</label>
        <input type="text" name="phone" value="{{ $attendee->phone }}">

        <label>Category</label>
        <select name="category">
            <option {{ $attendee->category=='Balcony'?'selected':'' }}>Balcony</option>
            <option {{ $attendee->category=='VIP'?'selected':'' }}>VIP</option>
            <option {{ $attendee->category=='VVIP'?'selected':'' }}>VVIP</option>
            <option {{ $attendee->category=='Other'?'selected':'' }}>Other</option>
        </select>

        <button type="submit">Update</button>
    </form>
</div>

</body>
</html>
