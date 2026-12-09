<h2>Registration Form</h2>

<form action="/register" method="POST">

    @csrf

    <label >Name:</label>
    <input type="text" name="name">

    <br><br>

    <label>Email:</label>
    <input type="email" name="email">

    <br><br>

    <label>Password:</label>
    <input type="password" name="password">

    <br><br>

    <button type="submit">Register</button>

</form>