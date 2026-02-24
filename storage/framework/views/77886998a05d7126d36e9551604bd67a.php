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

    <a href="<?php echo e(route('students.create')); ?>" class="button">Add New Student</a><br><br>

    <?php if(isset($students) && count($students) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Course</th>
                    <th>Age</th> 
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($student['name']); ?></td>
                        <td><?php echo e($student['course']); ?></td>
                        <td><?php echo e($student['age']); ?></td>
                        <td>
                            <a href="<?php echo e(route('students.edit', $index)); ?>" class="button">Edit</a>
                            <form action="<?php echo e(route('students.destroy', $index)); ?>" method="POST" style="display:inline;">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="button" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No students found.</p>
    <?php endif; ?>
</div>
</body>
</html><?php /**PATH C:\xampp\htdocs\Nuer_information_system\resources\views/students.blade.php ENDPATH**/ ?>