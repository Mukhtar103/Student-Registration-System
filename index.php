
<?php

declare(strict_types=1);

session_start();

// ========================================
// Database Connection Class
// ========================================

final class Database
{
    public static function connect(): PDO
    {
        $host = getenv('DB_HOST') ?: '127.0.0.1';
        $port = getenv('DB_PORT') ?: '3306';
        $db = getenv('DB_NAME') ?: 'webdev2';
        $user = getenv('DB_USER') ?: 'root';
        $password = getenv('DB_PASSWORD');

        $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ];

        return new PDO(
            $dsn,
            $user,
            $password === false ? '' : $password,
            $options
        );
    }
}

// ========================================
// Student Repository Class
// ========================================

final class StudentRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function insert(array $data): string
    {
        $sql = "INSERT INTO students
                (name, email, phone, department)
                VALUES
                (:name, :email, :phone, :department)";

        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(
            ':name',
            $data['name'],
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':email',
            $data['email'],
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':phone',
            $data['phone'] === '' ? null : $data['phone'],
            $data['phone'] === ''
                ? PDO::PARAM_NULL
                : PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':department',
            $data['department'],
            PDO::PARAM_STR
        );

        $stmt->execute();

        return $this->pdo->lastInsertId();
    }

    public function count(): int
    {
        return (int) $this->pdo
            ->query("SELECT COUNT(*) FROM students")
            ->fetchColumn();
    }
}

// ========================================
// Helper Functions
// ========================================

function e(string $value): string
{
    return htmlspecialchars(
        $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

function input(string $key): string
{
    $value = $_POST[$key] ?? '';

    return is_string($value)
        ? trim($value)
        : '';
}

// ========================================
// Validation Function
// ========================================

function validate(array $data, array $departments): array
{
    $errors = [];

    // Validate Name

    if (!preg_match('/\A[^\p{C}]{1,100}\z/u', $data['name'])) {
        $errors['name'] =
            'Enter a name of 1-100 characters.';
    }

    // Validate Email

    if (
        strlen($data['email']) > 150 ||
        !filter_var($data['email'], FILTER_VALIDATE_EMAIL)
    ) {
        $errors['email'] =
            'Enter a valid email address.';
    }

    // Validate Phone Number

    if (
        $data['phone'] !== '' &&
        (
            !preg_match(
                '/\A[+0-9 ()-]{1,30}\z/',
                $data['phone']
            ) ||
            !preg_match('/[0-9]/', $data['phone'])
        )
    ) {
        $errors['phone'] =
            'Enter a valid phone number.';
    }

    // Validate Department

    if (!in_array(
        $data['department'],
        $departments,
        true
    )) {
        $errors['department'] =
            'Please select a department.';
    }

    return $errors;
}

// ========================================
// Application Variables
// ========================================

$departments = [
    'Software Engineering',
    'Information Technology',
    'Information Systems',
    'Computer Science'
];

$data = [
    'name' => '',
    'email' => '',
    'phone' => '',
    'department' => ''
];

$errors = [];

$databaseError = '';

$total = null;

$repository = null;

// CSRF Protection

$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

// Success Message

$success = $_SESSION['success'] ?? null;

unset($_SESSION['success']);

// ========================================
// Connect to MySQL
// ========================================

try {

    $repository = new StudentRepository(
        Database::connect()
    );

    $total = $repository->count();

} catch (PDOException $ex) {

    error_log(
        'Database setup error: ' . $ex->getCode()
    );

    $repository = null;

    $databaseError =
        'Database unavailable. Check MySQL and complete the README setup.';
}

// ========================================
// Form Processing
// ========================================

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {

    foreach ($data as $key => $value) {

        $data[$key] = input($key);
    }

    $errors = validate($data, $departments);

    // Check CSRF Token

    if (!hash_equals(
        $_SESSION['csrf'],
        input('csrf')
    )) {
        $errors['form'] =
            'Your form session expired. Please try again.';
    }

    // Check Database Connection

    if (!$repository) {

        $errors['form'] =
            'Registration is unavailable until the database is connected.';
    }

    // Insert Valid Information

    if (empty($errors) && $repository) {

        try {

            $id = $repository->insert($data);

            $_SESSION['success'] = $id;

            // Prevent duplicate submission on refresh

            header('Location: index.php', true, 303);

            exit;

        } catch (PDOException $ex) {

            // Duplicate Email Error

            if ((int) ($ex->errorInfo[1] ?? 0) === 1062) {

                $errors['email'] =
                    'This email address is already registered.';

            } else {

                error_log(
                    'Student insert failed: ' . $ex->getCode()
                );

                $errors['form'] =
                    'Unable to save the record. Please try again.';
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>EduRegister | Student Registration</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <!-- Header -->

    <header class="topbar">

        <div class="brand">

            <span class="logo">ER</span>

            <div>

                <strong>EduRegister</strong>

                <small>Academic Workspace</small>

            </div>

        </div>

        <span class="tag">

            LECTURE 07 / PHP + MYSQL

        </span>

    </header>

    <main>

        <!-- Page Title -->

        <section class="hero">

            <div>

                <p class="eyebrow">STUDENT SERVICES</p>

                <h1>Student Registration</h1>

                <p>
                    Register students and save their
                    information to MySQL.
                </p>

            </div>

            <span class="connection <?= $repository ? 'online' : 'offline' ?>">

                <?= $repository
                    ? 'Database Connected'
                    : 'Database Unavailable' ?>

            </span>

        </section>

        <!-- Dashboard Cards -->

        <section class="stats">

            <article>

                <span>Registered Students</span>

                <strong>
                    <?= $total === null ? '—' : $total ?>
                </strong>

                <small>Persistent database records</small>

            </article>

            <article>

                <span>Departments</span>

                <strong>
                    <?= count($departments) ?>
                </strong>

                <small>Available academic options</small>

            </article>

            <article>

                <span>Database API</span>

                <strong>PDO</strong>

                <small>Prepared statements</small>

            </article>

        </section>

        <!-- Database Error -->

        <?php if ($databaseError): ?>

            <div class="alert error" role="alert">

                <?= e($databaseError) ?>

            </div>

        <?php endif; ?>

        <!-- Success Message -->

        <?php if ($success !== null): ?>

            <div class="alert success" role="status">

                <strong>Registration Successful!</strong>

                Generated Student ID:

                <b>#<?= e((string) $success) ?></b>

            </div>

        <?php endif; ?>

        <!-- Validation Errors -->

        <?php if (!empty($errors)): ?>

            <div class="alert error" role="alert">

                <strong>
                    Please correct the following errors:
                </strong>

                <ul>

                    <?php foreach ($errors as $error): ?>

                        <li><?= e($error) ?></li>

                    <?php endforeach; ?>

                </ul>

            </div>

        <?php endif; ?>

        <div class="workspace">

            <!-- Registration Form -->

            <section class="card">

                <p class="eyebrow">NEW RECORD</p>

                <h2>Student Information</h2>

                <p class="muted">
                    Fields marked * are required.
                </p>

                <form method="POST"
                      action="index.php"
                      novalidate>

                    <input
                        type="hidden"
                        name="csrf"
                        value="<?= e($_SESSION['csrf']) ?>"
                    >

                    <div class="form-grid">

                        <!-- Full Name -->

                        <label>

                            Full Name *

                            <input
                                type="text"
                                name="name"
                                maxlength="100"
                                placeholder="e.g. Ahmad Rahimi"
                                value="<?= e($data['name']) ?>"
                                required
                            >

                        </label>

                        <!-- Email -->

                        <label>

                            Email Address *

                            <input
                                type="email"
                                name="email"
                                maxlength="150"
                                placeholder="student@example.com"
                                value="<?= e($data['email']) ?>"
                                required
                            >

                        </label>

                        <!-- Phone Number -->

                        <label>

                            Phone Number

                            <span class="muted">
                                (Optional)
                            </span>

                            <input
                                type="tel"
                                name="phone"
                                maxlength="30"
                                placeholder="Enter phone number"
                                value="<?= e($data['phone']) ?>"
                            >

                        </label>

                        <!-- Department -->

                        <label>

                            Department *

                            <select name="department" required>

                                <option value="">
                                    Select Department
                                </option>

                                <?php foreach ($departments as $department): ?>

                                    <option
                                        value="<?= e($department) ?>"
                                        <?= $data['department'] === $department
                                            ? 'selected'
                                            : '' ?>
                                    >

                                        <?= e($department) ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </label>

                    </div>

                    <!-- Form Buttons -->

                    <div class="actions">

                        <a href="index.php"
                           class="button secondary">

                            Reset Form

                        </a>

                        <button
                            type="submit"
                            class="button primary"
                            <?= !$repository ? 'disabled' : '' ?>
                        >

                            Register Student

                        </button>

                    </div>

                </form>

            </section>

            <!-- System Information -->

            <aside class="card info">

                <p class="eyebrow">SYSTEM DETAILS</p>

                <h2>How It Works</h2>

                <ol>

                    <li>Enter student information.</li>

                    <li>PHP validates the submission.</li>

                    <li>PDO inserts a valid record.</li>

                    <li>MySQL generates a student ID.</li>

                </ol>

                <div class="note">

                    Academic demonstration.
                    Use fictional student details only.

                </div>

            </aside>

        </div>

        <!-- Footer -->

        <footer>

            EduRegister &copy; <?= date('Y') ?>

            | Web Development II

            | Lecture 07

        </footer>

    </main>

</body>

</html>
