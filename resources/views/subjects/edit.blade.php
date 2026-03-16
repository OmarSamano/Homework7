<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Subject</title>
</head>

<body>
    <h1> Edit Subject </h1>

    <form method="POST" action="{{ route('subjects.update', $subject->id) }}">
        @csrf
        @method('PUT')

        <label>Subject Name:</label><br>
        <input type="text" name="name" value="{{ $subject->name }}" required><br><br>

        <label>Teacher Name:</label><br>
        <input type="text" name="teacher" value="{{ $subject->teacher }}" required><br><br>

        <button type="submit">Update Subject</button>
    </form>
    <br>
    <a href="{{ route('subjects.index') }}">Go to list</a>
</body>

</html>