<!DOCTYPE html>
<html>
<head>
    <title>Students</title>
    <style>
        body { font-family: Arial; background-color: #000000; }
        .container { width: 700px; margin: 50px auto; padding: 20px; background-color: #fff; border: 2px solid #333; border-radius: 8px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #ff0303; }
        a.button { padding: 5px 10px; border: 1px solid #333; border-radius: 4px; text-decoration: none; background-color: #f4f4f4; color: #000; }
        a.button:hover { background-color: #ddd; }
        form { display: inline; }
    </style>
</head>
<body>
<div class="container">
    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="button">Add New Student</a><br><br>

    @if(isset($students) && count($students) > 0)
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Course</th>
                    <th>Age</th> 
                </tr>
            </thead>
            <tbody>
                @foreach($students as $index => $student)
                    <tr>
                        <td>{{ $student['name'] }}</td>
                        <td>{{ $student['course'] }}</td>
                        <td>{{ $student['age'] }}</td>
                        <td>
                            <a href="{{ route('students.edit', $index) }}" class="button">Edit</a>
                            <form action="{{ route('students.destroy', $index) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="button" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No students found.</p>
    @endif
</div>
</body>
</html>