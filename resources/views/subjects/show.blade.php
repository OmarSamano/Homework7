<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>View Subject</title>
</head>

<body>
    <h1> Subject: {{ $subject->name }} </h1>
    <h3> Teacher: {{ $subject->teacher }} </h3>

    <a href="{{ route('activities.create', ['subject_id' => $subject->id]) }}">Add New Activity</a><br><br>

    <h3> Grades List </h3>
    <table border="1">
        <thead>
            <tr>
                <th>Type</th>
                <th>Grade</th>
                <th>Date</th>
                <th>Additional Info</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($subject->activities as $activity)
            <tr>
                <td>{{ $activity->type }}</td>
                <td>{{ $activity->grade }}</td>
                <td>{{ $activity->date }}</td>
                <td>{{ $activity->info }}</td>
                <td>
                    <a href="{{ route('activities.edit', $activity->id) }}">Edit</a> |
                    <form action="{{ route('activities.destroy', $activity->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <br>
    <hr>
    <a href="{{ route('subjects.index') }}">Go to subjects list</a>
</body>

</html>