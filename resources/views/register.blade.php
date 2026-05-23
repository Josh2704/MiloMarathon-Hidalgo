<!DOCTYPE html>
<html>
<head>
    <title>Milo Marathon Registration</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="container">

    <div class="milo">
        MILO MARATHON
    </div>

    <h1>Runner Registration Form</h1>

    @if ($errors->any())

    <div class="error-box">

        <ul>

            @foreach ($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

@endif

    <form action="/register" method="POST">
        @csrf

        <label>Full Name</label>
        <input type="text" name="full_name">

        <label>Age</label>
        <input type="number" name="age">

        <label>Gender</label>
        <select name="gender">
            <option>Male</option>
            <option>Female</option>
        </select>

        <label>Phone</label>
        <input type="text" name="phone">

        <label>Email</label>
        <input type="email" name="email">

        <label>Address</label>
        <textarea name="address"></textarea>

        <label>Marathon Category</label>
        <select name="marathon_category">
            <option>3K</option>
            <option>5K</option>
            <option>10K</option>
            <option>21K</option>
        </select>

        <label>Registration Date</label>
        <input type="date" name="registration_date">

        <label>Emergency Contact</label>
        <input type="text" name="emergency_contact">

        <label>T-Shirt Size</label>
        <select name="tshirt_size">
            <option>Small</option>
            <option>Medium</option>
            <option>Large</option>
            <option>XL</option>
        </select>

        <button type="submit">
            Register Runner
        </button>

    </form>

</div>

</body>
</html>
