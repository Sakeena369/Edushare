<?php
require_once "config.php";
requireRole(['admin']);

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'faculty';
    $department = trim($_POST['department'] ?? '');
    $semester = trim($_POST['semester'] ?? '');

    if (!$name || !$email || !$password || !$role) {
        $error = "Please fill all required fields.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        if ($stmt->fetch()) {
            $error = "A user with this email already exists.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password_hash, role, department, semester) 
                                   VALUES (:name, :email, :hash, :role, :department, :semester)");
            $stmt->execute([
                'name' => $name,
                'email' => $email,
                'hash' => $hash,
                'role' => $role,
                'department' => $department ?: null,
                'semester' => $semester ?: null
            ]);
            $success = "User created successfully.";
        }
    }
}

$users = $pdo->query("SELECT id, name, email, role, department, semester, created_at FROM users ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);

include "includes/header.php";
?>
<section class="section-padding-top">
    <div class="container">
        <div class="mb-3 d-flex justify-content-between align-items-center">
            <div>
                <h1 class="h5 fw-semibold mb-1">Manage Users</h1>
                <p class="small text-muted mb-0">Create and view accounts for faculty and students.</p>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-lg-4">
                <div class="glass-card fade-in-up">
                    <h2 class="h6 fw-semibold mb-3">Create User</h2>
                    <?php if ($error): ?>
                        <div class="alert alert-danger small"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>
                    <?php if ($success): ?>
                        <div class="alert alert-success small"><?php echo htmlspecialchars($success); ?></div>
                    <?php endif; ?>
                    <form method="post">
                        <div class="mb-2">
                            <label class="form-label small">Name *</label>
                            <input type="text" name="name" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">Email *</label>
                            <input type="email" name="email" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">Password *</label>
                            <input type="password" name="password" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">Role *</label>
                            <select name="role" class="form-select form-select-sm" required>
                                <option value="faculty">Faculty</option>
                                <option value="student">Student</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">Department</label>
                            <input type="text" name="department" class="form-control form-control-sm">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small">Semester (for students)</label>
                            <input type="number" name="semester" class="form-control form-control-sm" min="1" max="10">
                        </div>
                        <div class="d-grid">
                            <button class="btn btn-primary btn-pill btn-sm" type="submit">Create User</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="glass-card fade-in-up">
                    <h2 class="h6 fw-semibold mb-3">All Users</h2>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Dept</th>
                                    <th>Sem</th>
                                    <th>Created</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $u): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($u['name']); ?></td>
                                        <td class="small"><?php echo htmlspecialchars($u['email']); ?></td>
                                        <td><span class="badge bg-soft-light text-uppercase small"><?php echo htmlspecialchars($u['role']); ?></span></td>
                                        <td class="small"><?php echo htmlspecialchars($u['department']); ?></td>
                                        <td class="small"><?php echo htmlspecialchars($u['semester']); ?></td>
                                        <td class="small"><?php echo date('d M Y', strtotime($u['created_at'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (!$users): ?>
                                    <tr><td colspan="6" class="small text-muted">No users found.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>                
                </div>
            </div>
        </div>
    </div>
</section>
<?php include "includes/footer.php"; ?>
