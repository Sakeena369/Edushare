<?php
require_once "config.php";
requireLogin();

$role = currentUserRole();

$userStmt = $pdo->prepare("SELECT department, semester FROM users WHERE id = :id");
$userStmt->execute(['id' => $_SESSION['user_id']]);
$currentUser = $userStmt->fetch(PDO::FETCH_ASSOC);
$currentDept = $currentUser['department'] ?? '';
$currentSem = $currentUser['semester'] ?? '';

$error = "";
$success = "";

// existing for version control
$existingResources = [];
if ($role === 'faculty' || $role === 'admin') {
    $stmt = $pdo->prepare("SELECT id, title FROM resources WHERE is_active = 1 ORDER BY title ASC");
    $stmt->execute();
    $existingResources = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $semester = trim($_POST['semester'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $file_type = trim($_POST['file_type'] ?? '');
    $keywords = trim($_POST['keywords'] ?? '');
    $replace_id = trim($_POST['replace_id'] ?? '');

    if ($role === 'student') {
        $department = $currentDept;
        $semester = $currentSem;
        $replace_id = '';
    }

    if (!$title || !$department || !$semester || !$subject || !$file_type) {
        $error = "Please fill all required fields.";
    } else {
        $file_path = null;
        if ($file_type === 'url') {
            $file_path = trim($_POST['url'] ?? '');
            if (!$file_path) {
                $error = "Please enter a reference URL.";
            }
        } else {
            if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
                $error = "Please upload a valid file.";
            } else {
                $allowed = [
                    'pdf' => ['pdf'],
                    'doc' => ['doc', 'docx'],
                    'ppt' => ['ppt', 'pptx'],
                ];
                $ext = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
                if (!in_array($ext, $allowed[$file_type] ?? [])) {
                    $error = "Invalid file extension for selected type.";
                } else {
                    $newName = time() . "_" . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $_FILES['file']['name']);
                    $uploadDir = __DIR__ . "/uploads";
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0777, true);
                    }
                    $dest = $uploadDir . "/" . $newName;
                    if (move_uploaded_file($_FILES['file']['tmp_name'], $dest)) {
                        $file_path = "uploads/" . $newName;
                    } else {
                        $error = "File upload failed.";
                    }
                }
            }
        }

        if (!$error) {
            $stmt = $pdo->prepare("INSERT INTO resources (title, description, department, semester, subject, file_type, file_path, keywords, uploader_id, status, is_active, version_of, created_at) 
                VALUES (:title, :description, :department, :semester, :subject, :file_type, :file_path, :keywords, :uploader_id, 'pending', 1, :version_of, NOW())");
            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'department' => $department,
                'semester' => $semester,
                'subject' => $subject,
                'file_type' => $file_type,
                'file_path' => $file_path,
                'keywords' => $keywords,
                'uploader_id' => $_SESSION['user_id'],
                'version_of' => $replace_id ?: null
            ]);

            if ($replace_id && ($role === 'faculty' || $role === 'admin')) {
                $upd = $pdo->prepare("UPDATE resources SET is_active = 0 WHERE id = :id");
                $upd->execute(['id' => $replace_id]);
            }

            $success = "Resource uploaded successfully and is pending review.";
        }
    }
}

include "includes/header.php";
?>
<section class="section-padding-top">
    <div class="container">
        <div class="mb-3">
            <h1 class="h5 fw-semibold mb-1">Upload Resource</h1>
            <p class="small text-muted mb-0">
                Upload notes, lab manuals, previous question papers, e-books, presentations or reference URLs.
            </p>
        </div>

        <div class="glass-card fade-in-up">
            <?php if ($error): ?>
                <div class="alert alert-danger small"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success small"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data" id="uploadForm">
                <div class="mb-3">
                    <label class="form-label small">Title *</label>
                    <input type="text" name="title" class="form-control form-control-sm" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small">Short Description</label>
                    <textarea name="description" class="form-control form-control-sm" rows="2"></textarea>
                </div>

                <div class="row">
                    <?php if ($role === 'student'): ?>
                        <div class="col-md-3 mb-3">
                            <label class="form-label small">Department</label>
                            <input type="text" class="form-control form-control-sm" value="<?php echo htmlspecialchars($currentDept); ?>" disabled>
                            <input type="hidden" name="department" value="<?php echo htmlspecialchars($currentDept); ?>">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label small">Semester</label>
                            <input type="text" class="form-control form-control-sm" value="<?php echo htmlspecialchars((string)$currentSem); ?>" disabled>
                            <input type="hidden" name="semester" value="<?php echo htmlspecialchars((string)$currentSem); ?>">
                        </div>
                    <?php else: ?>
                        <div class="col-md-3 mb-3">
                            <label class="form-label small">Department *</label>
                            <input type="text" name="department" class="form-control form-control-sm" placeholder="e.g. MCA" required>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label small">Semester *</label>
                            <input type="number" name="semester" min="1" max="10" class="form-control form-control-sm" required>
                        </div>
                    <?php endif; ?>

                    <div class="col-md-3 mb-3">
                        <label class="form-label small">Subject *</label>
                        <input type="text" name="subject" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label small">Keywords (comma separated)</label>
                        <input type="text" name="keywords" class="form-control form-control-sm" placeholder="e.g. unit 1, algorithms, stack">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label small">Resource Type *</label>
                        <select name="file_type" class="form-select form-select-sm" id="fileTypeSelect" required>
                            <option value="">Select</option>
                            <option value="pdf">PDF</option>
                            <option value="doc">DOC/DOCX</option>
                            <option value="ppt">PPT/PPTX</option>
                            <option value="url">Reference URL</option>
                        </select>
                    </div>
                    <div class="col-md-9 mb-3" id="fileUploadGroup">
                        <label class="form-label small">File Upload *</label>
                        <input type="file" name="file" class="form-control form-control-sm">
                        <div class="form-text small">
                            Supported formats: PDF, DOC/DOCX, PPT/PPTX as per selected type.
                        </div>
                    </div>
                    <div class="col-md-9 mb-3 d-none" id="urlGroup">
                        <label class="form-label small">Reference URL *</label>
                        <input type="url" name="url" class="form-control form-control-sm" placeholder="https://...">
                    </div>
                </div>

                <?php if ($role === 'faculty' || $role === 'admin'): ?>
                <div class="mb-3">
                    <label class="form-label small">Version Control</label>
                    <select name="replace_id" class="form-select form-select-sm">
                        <option value="">This is a new resource</option>
                        <?php foreach ($existingResources as $er): ?>
                            <option value="<?php echo $er['id']; ?>">
                                Replace: <?php echo htmlspecialchars($er['title']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="form-text small">
                        Select an existing resource if this upload is an updated version. The old version will be archived.
                    </div>
                </div>
                <?php endif; ?>

                <div class="d-grid">
                    <button class="btn btn-primary btn-pill" type="submit">Submit for Review</button>
                </div>
            </form>
        </div>
    </div>
</section>
<?php include "includes/footer.php"; ?>
