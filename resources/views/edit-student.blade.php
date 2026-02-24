<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
        }

        .form-container {
            width: 400px;
            margin: 50px auto;
            padding: 20px;
            border: 2px solid #333;
            border-radius: 8px;
            background-color: #fff;
        }

        .form-container h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
        }

        input {
            width: 100%;
            padding: 8px;
            border: 1px solid #555;
            border-radius: 4px;
        }

        button {
            padding: 8px 15px;
            border: 1px solid #333;
            background-color: #f4f4f4;
            cursor: pointer;
            border-radius: 4px;
        }

        button:hover {
            background-color: #ddd;
        }

        a.back-link {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: #000;
            border: 1px solid #333;
            padding: 5px 10px;
            border-radius: 4px;
            background-color: #f4f4f4;
        }

        a.back-link:hover {
            background-color: #ddd;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Edit Student</h2>

    <form action="{{ route('students.update', $index) }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Name:</label>
            <input type="text" name="name" value="{{ $student['name'] }}" required>
        </div>

        <div class="form-group">
            <label>Course:</label>
            <input type="text" name="course" value="{{ $student['course'] }}" required>
        </div>

        <div class="form-group">
            <label>Age:</label>
            <input type="number" name="age" value="{{ $student['age'] }}" required>
        </div>

        <button type="submit">Update Student</button>
    </form>

    <a href="{{ route('students.index') }}" class="back-link">Back to Students</a>
</div>

</body>
</html>