<!DOCTYPE html>
<html>
<head>
    <title>Create Student</title>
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
    <h2>Create New Student</h2>

    <form action="<?php echo e(route('students.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>

        <div class="form-group">
            <label>Name:</label>
            <input type="text" name="name" required>
        </div>

        <div class="form-group">
            <label>Course:</label>
            <input type="text" name="course" required>
        </div>

        <div class="form-group">
            <label>Age:</label>
            <input type="number" name="age" required>
        </div>

        <button type="submit">Save Student</button>
    </form>

    <a href="<?php echo e(route('students.index')); ?>" class="back-link">Back to Students</a>
</div>

</body>
</html><?php /**PATH C:\xampp\htdocs\Nuer_information_system\resources\views/create-student.blade.php ENDPATH**/ ?>