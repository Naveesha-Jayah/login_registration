<h1>Add Student</h1>

<form action="/store" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Name"><br><br>
    <input type="email" name="email" placeholder="Email"><br><br>
    <input type="text" name="course" placeholder="Course"><br><br>
    <button type="submit">Save</button>
</form>

<a href="/">Back</a>
