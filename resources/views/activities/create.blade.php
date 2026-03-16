<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add New Activity</title>
</head>

<body>
    <h1> Add New Activity </h1>

    <h3> Subject: {{ $subject->name }} </h3>

    <form method="POST" action="{{ route('activities.store') }}">
        @csrf
        <input type="hidden" name="subject_id" value="{{ $subject->id }}">

        <label>Activity Type</label><br>
        <select name="type" required>
            <option value="Homework">Homework</option>
            <option value="Activity">Activity</option>
            <option value="Quick Test">Quick Test</option>
            <option value="Midterm">Midterm</option>
        </select><br><br>

        <label>Grade (0 to 10)</label><br>
        <input type="number" name="grade" step="0.1" min="0" max="10" required><br><br>

        <label>Date</label><br>
        <input type="date" name="date" required><br><br>

        <label>Additional Info</label><br>
        <textarea name="info" rows="4" cols="30"></textarea><br><br>

        <button type="submit">Add Activity</button>
    </form>

    <br>
    <a href="{{ route('subjects.show', $subject->id) }}">Go back to subject</a>
</body>

</html>