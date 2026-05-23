<!DOCTYPE html>
<html>
<head>
    <title>Registered Participants</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="container">

    <h1>MILO MARATHON PARTICIPANTS</h1>

    <form action="/registrations/search" method="GET" class="search">
        <input type="text" name="search" placeholder="Search participant or category" value="{{ request('search') }}">
        <button type="submit">Search</button>
        <button type="button">
            <a href="/register" style="text-decoration: none; color: inherit;">Add Participant</a>
        </button>
    </form>

    @if(session('success'))
        <p style="color:green; font-weight: bold;">
            {{ session('success') }}
        </p>
    @endif

    <table>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Age</th>
            <th>Gender</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Address</th>
            <th>Category</th>
            <th>Registration Date</th>
            <th>Emergency Contact</th>
            <th>T-Shirt Size</th>
        </tr>

        @forelse($registrations as $registration)
        <tr>
            <td>{{ $registration->id }}</td>
            <td>{{ $registration->full_name }}</td>
            <td>{{ $registration->age }}</td>
            <td>{{ $registration->gender }}</td>
            <td>{{ $registration->phone }}</td>
            <td>{{ $registration->email }}</td>
            <td>{{ $registration->address }}</td>
            <td>{{ $registration->marathon_category }}</td>
            <td>{{ $registration->registration_date }}</td>
            <td>{{ $registration->emergency_contact }}</td>
            <td>{{ $registration->tshirt_size }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="11" style="text-align: center; color: red; padding: 20px;">
                No participants found for that search.
            </td>
        </tr>
        @endforelse
    </table>

</div>

</body>
</html>
