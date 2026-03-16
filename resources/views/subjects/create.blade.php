<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add New Subject</title>
</head>

<body>
    <h1> Add New Subject </h1>

    <form method="POST" action="{{ route('subjects.store') }}">
        @csrf
        <label>Subject Name:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Teacher Name:</label><br>
        <input type="text" name="teacher" required><br><br>

        <button type="submit">Add Subject</button>
    </form>
    <br>
    <a href="{{ route('subjects.index') }}">Go to list</a>
</body>

</html>