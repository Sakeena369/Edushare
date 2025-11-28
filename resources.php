<?php
require_once "config.php";
requireLogin();

$q = trim($_GET['q'] ?? '');
$subject = trim($_GET['subject'] ?? '');
$department = trim($_GET['department'] ?? '');
$semester = trim($_GET['semester'] ?? '');
$file_type = trim($_GET['file_type'] ?? '');

$sql = "SELECT r.*, u.name as uploader_name FROM resources r 
        JOIN users u ON r.uploader_id = u.id
        WHERE r.status = 'approved' AND r.is_active = 1";
$params = [];

if ($q !== '') {
    $sql .= " AND (r.title LIKE :q OR r.keywords LIKE :q)";
    $params['q'] = "%$q%";
}
if ($subject !== '') {
    $sql .= " AND r.subject LIKE :subject";
    $params['subject'] = "%$subject%";
}
if ($department !== '') {
    $sql .= " AND r.department = :department";
    $params['department'] = $department;
}
if ($semester !== '') {
    $sql .= " AND r.semester = :semester";
    $params['semester'] = $semester;
}
if ($file_type !== '') {
    $sql .= " AND r.file_type = :file_type";
    $params['file_type'] = $file_type;
}

$sql .= " ORDER BY r.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$resources = $stmt->fetchAll(PDO::FETCH_ASSOC);

include "includes/header.php";
?>
<section class="section-padding-top">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h1 class="h5 fw-semibold mb-1">Resources</h1>
                <p class="small text-muted mb-0">Filter by department, semester, subject, file type and keywords.</p>
            </div>
        </div>

        <form class="glass-card filter-card mb-3" method="get">
            <div class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small text-muted">Keyword / Title</label>
                    <input type="text" name="q" class="form-control form-control-sm" value="<?php echo htmlspecialchars($q); ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">Subject</label>
                    <input type="text" name="subject" class="form-control form-control-sm" value="<?php echo htmlspecialchars($subject); ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">Department</label>
                    <input type="text" name="department" class="form-control form-control-sm" value="<?php echo htmlspecialchars($department); ?>" placeholder="e.g. MCA">
                </div>
                <div class="col-md-1">
                    <label class="form-label small text-muted">Sem</label>
                    <input type="number" name="semester" class="form-control form-control-sm" value="<?php echo htmlspecialchars($semester); ?>" min="1" max="10">
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">File Type</label>
                    <select name="file_type" class="form-select form-select-sm">
                        <option value="">Any</option>
                        <option value="pdf" <?php if($file_type==='pdf') echo 'selected'; ?>>PDF</option>
                        <option value="doc" <?php if($file_type==='doc') echo 'selected'; ?>>DOC/DOCX</option>
                        <option value="ppt" <?php if($file_type==='ppt') echo 'selected'; ?>>PPT/PPTX</option>
                        <option value="url" <?php if($file_type==='url') echo 'selected'; ?>>Reference URL</option>
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button class="btn btn-primary btn-pill btn-sm" type="submit">Apply Filters</button>
                </div>
            </div>
        </form>

        <?php if (!$resources): ?>
            <div class="glass-card text-center py-4">
                <p class="small text-muted mb-0">No resources found for the selected filters.</p>
            </div>
        <?php else: ?>
            <div class="row g-3">
                <?php foreach ($resources as $r): ?>
                    <div class="col-md-6">
                        <div class="glass-card resource-card fade-in-up h-100">
                            <div class="d-flex justify-content-between align-items-start mb-1">
                                <h2 class="h6 fw-semibold mb-0">
                                    <a href="view_resource.php?id=<?php echo $r['id']; ?>" class="resource-link">
                                        <?php echo htmlspecialchars($r['title']); ?>
                                    </a>
                                </h2>
                                <span class="badge bg-soft-light text-uppercase small">
                                    <?php echo strtoupper(htmlspecialchars($r['file_type'])); ?>
                                </span>
                            </div>
                            <p class="small text-muted mb-1">
                                Dept: <?php echo htmlspecialchars($r['department']); ?> ·
                                Sem: <?php echo htmlspecialchars($r['semester']); ?> ·
                                Subject: <?php echo htmlspecialchars($r['subject']); ?>
                            </p>
                            <p class="small text-muted mb-2">
                                Uploaded by <?php echo htmlspecialchars($r['uploader_name']); ?> 
                                on <?php echo date('d M Y', strtotime($r['created_at'])); ?>
                            </p>
                            <?php if ($r['keywords']): ?>
                                <p class="small mb-2">
                                    <span class="text-muted">Keywords:</span>
                                    <?php echo htmlspecialchars($r['keywords']); ?>
                                </p>
                            <?php endif; ?>
                            <div class="d-flex justify-content-between align-items-center">
                                <a href="view_resource.php?id=<?php echo $r['id']; ?>" class="btn btn-outline-primary btn-pill btn-sm">View details</a>
                                <?php if ($r['file_type'] !== 'url'): ?>
                                    <a href="download.php?id=<?php echo $r['id']; ?>" class="btn btn-primary btn-pill btn-sm">Download</a>
                                <?php else: ?>
                                    <a href="<?php echo htmlspecialchars($r['file_path']); ?>" target="_blank" class="btn btn-primary btn-pill btn-sm">Open Link</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php include "includes/footer.php"; ?>
