<?php
require_once __DIR__ . '/functions.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $year = trim($_POST['year'] ?? '');
    $course = trim($_POST['course'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subjectIds = array_map('intval', $_POST['subject_ids'] ?? []);

    if ($name !== '' && $year !== '' && $course !== '' && $email !== '') {
        addStudent($name, $year, $course, $email, $subjectIds);
        header('Location: index.php?success=Student added successfully');
        exit;
    }

    $message = 'Please fill in all required fields.';
}

$subjects = getAllSubjects();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f7f9fc; min-height: 100vh; padding: 30px 20px; display: flex; align-items: center; justify-content: center; }
        .card { background: white; padding: 40px; border-radius: 12px; max-width: 600px; width: 100%; box-shadow: 0 20px 60px rgba(0,0,0,0.3); }
        h2 { color: #1f2937; margin-bottom: 24px; font-size: 24px; }
        label { display: block; margin-top: 18px; font-weight: 600; color: #374151; font-size: 14px; }
        input, select { width: 100%; padding: 12px 14px; margin-top: 6px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 14px; transition: all 0.3s; font-family: inherit; }
        input:focus, select:focus { outline: none; border-color: #667eea; box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1); }
        .checkboxes { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; margin-top: 12px; }
        .checkbox-item { display: flex; align-items: center; }
        .checkbox-item input { width: auto; margin: 0 8px 0 0; cursor: pointer; }
        .checkbox-item label { margin: 0; font-weight: 500; cursor: pointer; }
        button { margin-top: 24px; padding: 14px 28px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 16px; transition: all 0.3s; box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3); width: 100%; }
        button:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4); }
        a { display: inline-block; margin-top: 16px; color: #667eea; text-decoration: none; font-weight: 600; transition: all 0.2s; }
        a:hover { color: #764ba2; text-decoration: underline; }
        .error { color: #dc2626; background: #fee2e2; border-left: 4px solid #dc2626; padding: 12px; border-radius: 6px; margin-top: 10px; font-weight: 500; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Add New Student</h2>
        <?php if ($message !== ''): ?>
            <div class="error"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        <form method="post">
            <label>Name</label>
            <input type="text" name="name" placeholder="Enter student name" required>

            <label>Year</label>
            <select name="year" required>
                <option value="">-- Select Year --</option>
                <option value="1st Year">1st Year</option>
                <option value="2nd Year">2nd Year</option>
                <option value="3rd Year">3rd Year</option>
                <option value="4th Year">4th Year</option>
            </select>

            <label>Course</label>
            <select name="course" required>
                <option value="">-- Select Course --</option>
                <option value="Computer Science">Business Administration</option>
                <option value="Information Technology">Information Technology</option>
                <option value="Business Administration">Educ</option>
                <option value="Engineering">HM</option>
                <option value="Medicine">Crim</option>
                <option value="Law">Law</option>
            </select>

            <label>Email Address</label>
            <input type="email" name="email" placeholder="Enter email address" required>

            <label>Subjects</label>
            <div id="subjectDropdown" style="position: relative; width: 100%;">
                <div id="subjectDisplay" style="width: 100%; padding: 12px 14px; margin-top: 6px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 14px; background: white; cursor: pointer; display: flex; justify-content: space-between; align-items: center; transition: all 0.3s; user-select: none;" onclick="toggleSubjectDropdown()">
                    <span id="subjectText">Select Subjects...</span>
                    <span style="font-size: 12px; color: #6b7280;">▼</span>
                </div>
                <div id="subjectList" style="position: absolute; top: 100%; left: 0; right: 0; background: white; border: 2px solid #e5e7eb; border-radius: 8px; margin-top: 4px; display: none; z-index: 10; max-height: 250px; overflow-y: auto; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                    <?php foreach ($subjects as $subject): ?>
                        <label style="display: block; padding: 10px 14px; cursor: pointer; transition: background 0.2s; border-bottom: 1px solid #f0f0f0; margin: 0; background-color: #ffffff;" onmouseenter="this.style.backgroundColor='#f3f4f6'" onmouseleave="updateLabelColor(this)">
                            <input type="checkbox" name="subject_ids[]" value="<?php echo (int) $subject['id']; ?>" onchange="updateSubjectDisplay(); updateLabelColor(this.parentElement);" style="appearance: none; -webkit-appearance: none; width: 0; height: 0; padding: 0; margin: 0; border: none; cursor: pointer;">
                            <?php echo htmlspecialchars($subject['subject_name']); ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <script>
                function toggleSubjectDropdown() {
                    const list = document.getElementById('subjectList');
                    const display = document.getElementById('subjectDisplay');
                    if (list.style.display === 'none') {
                        list.style.display = 'block';
                        display.style.borderColor = '#667eea';
                    } else {
                        list.style.display = 'none';
                        display.style.borderColor = '#e5e7eb';
                    }
                }
                
                function updateLabelColor(label) {
                    const checkbox = label.querySelector('input[type="checkbox"]');
                    if (checkbox.checked) {
                        label.style.backgroundColor = '#dbeafe';
                    } else {
                        label.style.backgroundColor = '#ffffff';
                    }
                }
                
                function updateSubjectDisplay() {
                    const checkboxes = document.querySelectorAll('input[name="subject_ids[]"]:checked');
                    const display = document.getElementById('subjectText');
                    if (checkboxes.length === 0) {
                        display.textContent = 'Select Subjects...';
                    } else if (checkboxes.length === 1) {
                        display.textContent = checkboxes[0].parentElement.textContent.trim();
                    } else {
                        display.textContent = checkboxes.length + ' subjects selected';
                    }
                }
                
                document.addEventListener('click', function(e) {
                    const dropdown = document.getElementById('subjectDropdown');
                    if (!dropdown.contains(e.target)) {
                        document.getElementById('subjectList').style.display = 'none';
                        document.getElementById('subjectDisplay').style.borderColor = '#e5e7eb';
                    }
                });
            </script>
            <button type="submit">Save Student</button>
        </form>
        <a href="index.php">Back to Home</a>
    </div>
</body>
</html>
