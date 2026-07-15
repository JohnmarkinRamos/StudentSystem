<?php
require_once __DIR__ . '/config.php';

function getDb(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }

    return $pdo;
}

function ensureSchema(): void
{
    $pdo = getDb();

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS students (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            year VARCHAR(20) NOT NULL,
            course VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL
        )'
    );

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS subjects (
            id INT AUTO_INCREMENT PRIMARY KEY,
            subject_name VARCHAR(100) NOT NULL UNIQUE
        )'
    );

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS student_subjects (
            student_id INT NOT NULL,
            subject_id INT NOT NULL,
            PRIMARY KEY (student_id, subject_id),
            FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
            FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE
        )'
    );
}

function getAllSubjects(): array
{
    ensureSchema();
    $pdo = getDb();
    $stmt = $pdo->query('SELECT * FROM subjects ORDER BY subject_name ASC');
    return $stmt->fetchAll();
}

function getAllStudents(): array
{
    ensureSchema();
    $pdo = getDb();
    $stmt = $pdo->query(
        'SELECT s.id, s.name, s.year, s.course, s.email,
                GROUP_CONCAT(sub.subject_name SEPARATOR ", ") AS subject_names
        FROM students s
        LEFT JOIN student_subjects ss ON ss.student_id = s.id
        LEFT JOIN subjects sub ON sub.id = ss.subject_id
        GROUP BY s.id
        ORDER BY s.id DESC'
    );

    return $stmt->fetchAll();
}

function getStudentById(int $id): ?array
{
    ensureSchema();
    $pdo = getDb();
    $stmt = $pdo->prepare('SELECT * FROM students WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $student = $stmt->fetch();

    return $student ?: null;
}

function getStudentSubjectIds(int $studentId): array
{
    ensureSchema();
    $pdo = getDb();
    $stmt = $pdo->prepare('SELECT subject_id FROM student_subjects WHERE student_id = :student_id');
    $stmt->execute([':student_id' => $studentId]);

    return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
}

function addStudent(string $name, string $year, string $course, string $email, array $subjectIds): int
{
    ensureSchema();
    $pdo = getDb();
    $pdo->beginTransaction();

    try {
        $stmt = $pdo->prepare('INSERT INTO students (name, year, course, email) VALUES (:name, :year, :course, :email)');
        $stmt->execute([
            ':name' => $name,
            ':year' => $year,
            ':course' => $course,
            ':email' => $email,
        ]);

        $studentId = (int) $pdo->lastInsertId();

        if (!empty($subjectIds)) {
            $insertStmt = $pdo->prepare('INSERT INTO student_subjects (student_id, subject_id) VALUES (:student_id, :subject_id)');
            foreach ($subjectIds as $subjectId) {
                $insertStmt->execute([':student_id' => $studentId, ':subject_id' => (int) $subjectId]);
            }
        }

        $pdo->commit();
        return $studentId;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function updateStudent(int $id, string $name, string $year, string $course, string $email, array $subjectIds): void
{
    ensureSchema();
    $pdo = getDb();
    $pdo->beginTransaction();

    try {
        $stmt = $pdo->prepare('UPDATE students SET name = :name, year = :year, course = :course, email = :email WHERE id = :id');
        $stmt->execute([
            ':name' => $name,
            ':year' => $year,
            ':course' => $course,
            ':email' => $email,
            ':id' => $id,
        ]);

        $pdo->prepare('DELETE FROM student_subjects WHERE student_id = :student_id')->execute([':student_id' => $id]);

        if (!empty($subjectIds)) {
            $insertStmt = $pdo->prepare('INSERT INTO student_subjects (student_id, subject_id) VALUES (:student_id, :subject_id)');
            foreach ($subjectIds as $subjectId) {
                $insertStmt->execute([':student_id' => $id, ':subject_id' => (int) $subjectId]);
            }
        }

        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function deleteStudent(int $id): void
{
    ensureSchema();
    $pdo = getDb();
    $stmt = $pdo->prepare('DELETE FROM students WHERE id = :id');
    $stmt->execute([':id' => $id]);
    
    // Reset AUTO_INCREMENT if table is empty
    $result = $pdo->query('SELECT COUNT(*) as count FROM students');
    $count = $result->fetch(PDO::FETCH_ASSOC)['count'];
    if ($count == 0) {
        $pdo->exec('ALTER TABLE students AUTO_INCREMENT = 1');
    }
}
