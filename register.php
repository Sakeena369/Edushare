<?php
require_once "config.php";

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $department = trim($_POST['department'] ?? '');
    $semester = trim($_POST['semester'] ?? '');

    if (!$name || !$email || !$password || !$department || !$semester) {
        $error = "All fields are required.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        if ($stmt->fetch()) {
            $error = "An account with this email already exists.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password_hash, role, department, semester) 
                                   VALUES (:name, :email, :hash, 'student', :department, :semester)");
            $stmt->execute([
                'name' => $name,
                'email' => $email,
                'hash' => $hash,
                'department' => $department,
                'semester' => $semester
            ]);
            $success = "Registration successful. You can now login.";
        }
    }
}

include "includes/header.php";
?>
<section class="auth-section">
    <div class="container h-100">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-6">
                <div class="glass-card auth-card fade-in-up">
                    <h1 class="h4 fw-semibold mb-2 text-center">Create Student Account</h1>
                    <p class="small text-muted text-center mb-4">Get access to approved notes, lab manuals and question papers.</p>
                    <?php if ($error): ?>
                        <div class="alert alert-danger small"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>
                    <?php if ($success): ?>
                        <div class="alert alert-success small"><?php echo htmlspecialchars($success); ?></div>
                    <?php endif; ?>
                    <form method="post" novalidate>
                        <div class="mb-3">
                            <label class="form-label small">Full Name</label>
                            <input type="text" name="name" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small">Email (College)</label>
                            <input type="email" name="email" class="form-control form-control-sm" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small">Department</label>
                                <input type="text" name="department" class="form-control form-control-sm" placeholder="e.g. MCA, CSE" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small">Semester</label>
                                <input type="number" name="semester" min="1" max="10" class="form-control form-control-sm" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small">Password</label>
                            <input type="password" name="password" class="form-control form-control-sm" minlength="6" required>
                        </div>
                        <div class="d-grid">
                            <button class="btn btn-primary btn-pill" type="submit">Register</button>
                        </div>
                    </form>
                    <p class="small text-muted text-center mt-3 mb-0">
                        Already registered? <a href="login.php">Login</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include "includes/footer.php"; ?>
