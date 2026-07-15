<?php
require_once __DIR__ . '/functions.php';

$students = getAllStudents();
$message = $_GET['success'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Student Management</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f7f9fc; min-height: 100vh; padding: 30px 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        h1 { color: #1f2937; font-size: 28px; font-weight: 600; }
        .btn-add { background: #10b981; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px; font-weight: 600; transition: all 0.3s; box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3); }
        .btn-add:hover { background: #059669; transform: translateY(-2px); box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4); }
        .success { background: #d1fae5; border-left: 4px solid #10b981; color: #065f46; padding: 15px; border-radius: 6px; margin-bottom: 20px; font-weight: 500; }
        .card { background: white; border-radius: 12px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2); overflow: hidden; }
        table { width: 100%; border-collapse: collapse; }
        thead { background: #667eea; color: white; }
        th { padding: 16px; text-align: left; font-weight: 600; }
        tbody tr { border-bottom: 1px solid #e5e7eb; transition: background 0.2s; }
        tbody tr:hover { background: #f9fafb; }
        td { padding: 14px 16px; }
        .actions { display: flex; gap: 10px; }
        .btn-edit { background: #3b82f6; color: white; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-weight: 500; font-size: 13px; transition: all 0.2s; border: none; cursor: pointer; display: inline-block; }
        .btn-edit:hover { background: #1d4ed8; }
        .btn-delete { background: #ef4444; color: white; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-weight: 500; font-size: 13px; transition: all 0.2s; border: none; cursor: pointer; display: inline-block; }
        .btn-delete:hover { background: #dc2626; }
        details { cursor: pointer; user-select: none; }
        details summary { color: #667eea; font-weight: 600; padding: 4px; border-radius: 4px; transition: background 0.2s; }
        details summary:hover { background: #f0f4ff; }
        details ul { margin: 10px 0 0 20px; padding: 0; }
        details li { margin: 6px 0; color: #374151; }
        .empty { text-align: center; padding: 40px; color: #6b7280; }
        .empty-icon { font-size: 48px; margin-bottom: 16px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Student Management</h1>
            <a class="btn-add" href="create.php">Add Student</a>
        </div>

        <?php if ($message !== ''): ?>
            <div class="success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <div class="card">
            <?php if (empty($students)): ?>
                <div class="empty">
                    <p>No students yet. <a href="create.php" style="color: #667eea; text-decoration: underline;">Add the first one!</a></p>
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Year</th>
                            <th>Course</th>
                            <th>Email</th>
                            <th>Subjects</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                            <tr>
                                <td><strong>#<?php echo (int) $student['id']; ?></strong></td>
                                <td><?php echo htmlspecialchars($student['name']); ?></td>
                                <td><span style="background: #e0e7ff; color: #4338ca; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 600;"><?php echo htmlspecialchars($student['year']); ?></span></td>
                                <td><?php echo htmlspecialchars($student['course']); ?></td>
                                <td><a href="mailto:<?php echo htmlspecialchars($student['email']); ?>" style="color: #667eea; text-decoration: none;"><?php echo htmlspecialchars($student['email']); ?></a></td>
                                <td>
                                    <?php if ($student['subject_names']): ?>
                                        <select style="padding: 8px; border: 1px solid #667eea; border-radius: 4px; font-size: 14px; background: white; min-width: 150px; cursor: pointer;">
                                            <option>Enrolled Subjects</option>
                                            <?php foreach (explode(', ', $student['subject_names']) as $subject): ?>
                                                <option selected><?php echo htmlspecialchars($subject); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    <?php else: ?>
                                        <span style="color: #9ca3af; font-style: italic;">No subjects</span>
                                    <?php endif; ?>
                                </td>
                                <td class="actions">
                                    <a class="btn-edit" href="edit.php?id=<?php echo (int) $student['id']; ?>">Edit</a>
                                    <a class="btn-delete" href="delete.php?id=<?php echo (int) $student['id']; ?>" onclick="return confirm('Delete this student?');">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>