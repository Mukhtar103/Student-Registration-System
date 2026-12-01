<?php
declare(strict_types=1);
session_start();

final class Database {
    public static function connect(): PDO {
        $host = getenv('DB_HOST') ?: '127.0.0.1';
        $port = getenv('DB_PORT') ?: '3306';
        $db = getenv('DB_NAME') ?: 'webdev2';
        $user = getenv('DB_USER') ?: 'root';
        $password = getenv('DB_PASSWORD');
        return new PDO(
            "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4",
            $user, $password === false ? '' : $password,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
             PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
             PDO::ATTR_EMULATE_PREPARES => false]
        );
    }
}

final class StudentRepository {
    public function __construct(private PDO $pdo) {}
    public function insert(array $data): string {
        $stmt = $this->pdo->prepare(
            'INSERT INTO students (name, email, phone, department)
             VALUES (:name, :email, :phone, :department)'
        );
        $stmt->bindValue(':name', $data['name'], PDO::PARAM_STR);
        $stmt->bindValue(':email', $data['email'], PDO::PARAM_STR);
        $stmt->bindValue(':phone', $data['phone'] === '' ? null : $data['phone'],
            $data['phone'] === '' ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':department', $data['department'], PDO::PARAM_STR);
        $stmt->execute();
        return $this->pdo->lastInsertId();
    }
    public function count(): int {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM students')->fetchColumn();
    }
}

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function input(string $key): string {
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}
function validate(array $data, array $departments): array {
    $errors = [];
    if (!preg_match('/\A[^\p{C}]{1,100}\z/u', $data['name'])) {
        $errors['name'] = 'Enter a name of 1–100 characters.';
    }
    if (strlen($data['email']) > 150 || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address (maximum 150 characters).';
    }
    if ($data['phone'] !== '' && (!preg_match('/\A[+0-9 ()-]{1,30}\z/', $data['phone']) || !preg_match('/[0-9]/', $data['phone']))) {
        $errors['phone'] = 'Enter a valid phone number (maximum 30 characters).';
    }
    if (!in_array($data['department'], $departments, true)) {
        $errors['department'] = 'Select a department.';
    }
    return $errors;
}

$departments = ['Software Engineering', 'Information Technology', 'Information Systems', 'Computer Science'];
$data = array_fill_keys(['name', 'email', 'phone', 'department'], '');
$errors = [];
$databaseError = '';
$total = null;
$repository = null;
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$success = $_SESSION['success'] ?? null;
unset($_SESSION['success']);

try {
    $repository = new StudentRepository(Database::connect());
    $total = $repository->count();
} catch (PDOException $ex) {
    error_log('Student registration database setup error: ' . $ex->getCode());
    $repository = null;
    $databaseError = 'Database unavailable. Check MySQL and complete the README setup.';
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    foreach ($data as $key => $value) {
        $data[$key] = input($key);
    }
    $errors = validate($data, $departments);
    if (!hash_equals($_SESSION['csrf'], input('csrf'))) {
        $errors['form'] = 'Your form session expired. Please try again.';
    }
    if (!$repository) {
        $errors['form'] = 'Registration is unavailable until the database is connected.';
    }
