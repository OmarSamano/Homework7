<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Activity</title>
</head>

<body>
    <h1> Edit Activity </h1>

    <form method="POST" action="{{ route('activities.update', $activity->id) }}">
        @csrf
        @method('PUT')

        <label>Activity Type</label><br>
        <select name="type" required>
            <option value="Homework" {{ $activity->type == 'Homework' ? 'selected' : '' }}>Homework</option>
            <option value="Activity" {{ $activity->type == 'Activity' ? 'selected' : '' }}>Activity</option>
            <option value="Quick Test" {{ $activity->type == 'Quick Test' ? 'selected' : '' }}>Quick Test</option>
            <option value="Midterm" {{ $activity->type == 'Midterm' ? 'selected' : '' }}>Midterm</option>
        </select><br><br>

        <label>Grade (0 to 10)</label><br>
        <input type="number" name="grade" step="0.1" min="0" max="10" value="{{ $activity->grade }}" required><br><br>

        <label>Date</label><br>
        <input type="date" name="date" value="{{ $activity->date }}" required><br><br>

        <label>Additional Info</label><br>
        <textarea name="info" rows="4" cols="30">{{ $activity->info }}</textarea><br><br>

        <button type="submit">Update Activity</button>
    </form>

    <br>
    <a href="{{ route('subjects.show', $activity->subject_id) }}">Cancel and go back</a>
</body>

</html>