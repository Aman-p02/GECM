<?php
/**
 * Department Admin - Activities & Events Management (Clean Main Admin UI with Modal)
 */
require_once __DIR__ . '/includes/auth.php';
checkDeptAdminAuth();

$deptAdmin = getLoggedInDeptAdmin();
if (!$deptAdmin) {
    header('Location: logout.php');
    exit;
}
$deptCode = $deptAdmin['dept_code'];
require_once __DIR__ . '/../admin/includes/upload_helper.php';

$pdo = getDBConnection();
$error = '';
$action = $_GET['action'] ?? '';
$editId = (int)($_GET['edit_id'] ?? 0);

// DELETE action (Strictly scoped)
if ($action === 'delete' && !empty($_GET['id'])) {
    $delId = (int)$_GET['id'];
    try {
        $imgStmt = $pdo->prepare("SELECT image_url FROM department_activities WHERE id = ? AND dept_code = ?");
        $imgStmt->execute([$delId, $deptCode]);
        $imgPath = $imgStmt->fetchColumn();

        $delStmt = $pdo->prepare("DELETE FROM department_activities WHERE id = ? AND dept_code = ?");
        $delStmt->execute([$delId, $deptCode]);

        if ($imgPath && strpos($imgPath, 'uploads/') === 0) {
            $phys = __DIR__ . '/../' . $imgPath;
            if (file_exists($phys)) {
                @unlink($phys);
            }
        }

        gecmCacheInvalidate('dept_activities_');
        setDeptFlash('success', 'Activity deleted successfully.');
        header('Location: activities.php');
        exit;
    } catch (Exception $e) {
        $error = 'Delete failed: ' . $e->getMessage();
    }
}

// POST Add or Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submitId = (int)($_POST['record_id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $activity_date = !empty($_POST['activity_date']) ? $_POST['activity_date'] : null;
    $short_description = trim($_POST['short_description'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $external_url = trim($_POST['external_url'] ?? '');
    $display_order = (int)($_POST['display_order'] ?? 0);
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    if (empty($title)) {
        $error = 'Activity title is required.';
    } else {
        $deptSubdir = 'dept_activities/' . strtolower($deptCode);
        $currentImg = trim($_POST['current_image'] ?? '');
        $removeImg = isset($_POST['remove_image']) && $_POST['remove_image'] === '1';

        $oldRow = null;
        if ($submitId > 0) {
            $oldStmt = $pdo->prepare("SELECT image_url, gallery_images FROM department_activities WHERE id = ? AND dept_code = ?");
            $oldStmt->execute([$submitId, $deptCode]);
            $oldRow = $oldStmt->fetch(PDO::FETCH_ASSOC);
            if ($currentImg === '' && !empty($oldRow['image_url'])) {
                $currentImg = trim((string)$oldRow['image_url']);
            }
        }

        $galleryData = gecmCollectGalleryImages(
            $oldRow['gallery_images'] ?? null,
            $_POST['keep_gallery'] ?? [],
            'gallery_files',
            $deptSubdir,
            '',
            $removeImg ? $currentImg : ''
        );
        $gallery_images = $galleryData['json'];

        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
            $upload = handleImageUpload('image_file', $deptSubdir, $currentImg, null);
            $image_url = $upload['success'] ? $upload['path'] : $currentImg;
        } elseif ($removeImg) {
            $image_url = !empty($galleryData['list']) ? $galleryData['list'][0] : null;
        } else {
            $image_url = ($currentImg !== '') ? $currentImg : (!empty($galleryData['list']) ? $galleryData['list'][0] : null);
        }

        try {
            if ($submitId > 0) {
                $stmt = $pdo->prepare("UPDATE department_activities SET 
                    title = ?, 
                    activity_date = ?, 
                    image_url = ?, 
                    gallery_images = ?, 
                    short_description = ?, 
                    description = ?, 
                    external_url = ?, 
                    display_order = ?, 
                    is_active = ?, 
                    updated_at = NOW() 
                    WHERE id = ? AND dept_code = ?");
                $stmt->execute([$title, $activity_date, $image_url, $gallery_images, $short_description, $description, $external_url, $display_order, $is_active, $submitId, $deptCode]);
                gecmCleanupUnusedActivityUploads($pdo, 'department_activities', array_merge([$currentImg], $galleryData['oldList']), array_merge([(string)$image_url], $galleryData['list']), $submitId);
                gecmCacheInvalidate('dept_activities_');
                setDeptFlash('success', 'Activity updated successfully.');
            } else {
                $stmt = $pdo->prepare("INSERT INTO department_activities (dept_code, title, activity_date, image_url, gallery_images, short_description, description, external_url, display_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$deptCode, $title, $activity_date, $image_url, $gallery_images, $short_description, $description, $external_url, $display_order, $is_active]);
                gecmCacheInvalidate('dept_activities_');
                setDeptFlash('success', 'New activity published successfully.');
            }
            header('Location: activities.php');
            exit;
        } catch (Exception $e) {
            $error = 'Save failed: ' . $e->getMessage();
        }
    }
}

// Fetch edit record
$editRecord = null;
if ($action === 'edit' && $editId > 0) {
    $editStmt = $pdo->prepare("SELECT * FROM department_activities WHERE id = ? AND dept_code = ?");
    $editStmt->execute([$editId, $deptCode]);
    $editRecord = $editStmt->fetch(PDO::FETCH_ASSOC);
}

// Fetch activities for this department
$stmt = $pdo->prepare("SELECT * FROM department_activities WHERE dept_code = ? ORDER BY activity_date DESC, id DESC");
$stmt->execute([$deptCode]);
$activities = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Page View metadata and Header layout
$pageTitle = 'Department Activities';
$pageHeading = 'Activities & Events';
$activeTab = 'activities';
require_once __DIR__ . '/includes/header.php';
?>

<?php if (!empty($error)): ?>
    <div class="admin-alert admin-alert-danger">
        <span><?= htmlspecialchars($error) ?></span>
    </div>
<?php endif; ?>

<!-- Main Admin Card with Top Action Bar -->
<div class="admin-card">
    <div class="card-top">
        <div>
            <h2 class="card-title">Department Activities (<?= count($activities) ?>)</h2>
        </div>
        <div>
            <button type="button" class="btn-add-new" onclick="openActivityModal()">
                Add Activity
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <?php if (empty($activities)): ?>
            <div style="text-align: center; padding: 48px 20px; color: var(--admin-text-muted);">
                <p>No activities published yet for this department.</p>
            </div>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Activity Title</th>
                        <th style="width: 140px;">Event Date</th>
                        <th>Summary</th>
                        <th style="width: 120px; text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($activities as $idx => $act): ?>
                        <tr>
                            <td><?= $idx + 1 ?></td>
                            <td><strong><?= htmlspecialchars($act['title']) ?></strong></td>
                            <td><?= !empty($act['activity_date']) ? date('d M Y', strtotime($act['activity_date'])) : '-' ?></td>
                            <td><?= htmlspecialchars($act['short_description'] ?? '-') ?></td>
                            <td style="text-align: right;">
                                <div class="table-actions" style="justify-content: flex-end;">
                                    <a href="javascript:void(0);" onclick='editActivity(<?= json_encode($act) ?>)' class="btn-table-action btn-edit" title="Edit">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>
                                    <a href="activities.php?action=delete&id=<?= (int)$act['id'] ?>" class="btn-table-action btn-delete" title="Delete" onclick="return confirm('Delete this activity?');">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<!-- ============================================================== -->
<!-- MODAL: ADD / EDIT ACTIVITY                                     -->
<!-- ============================================================== -->
<div class="modal-overlay" id="activityModal">
    <div class="modal-dialog" style="max-width: 650px;">
        <div class="modal-header">
            <h3 class="modal-title" id="activityModalTitle">Post New Activity</h3>
            <button type="button" class="btn-close-modal" onclick="closeActivityModal()">&times;</button>
        </div>
        <form action="activities.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="record_id" id="act_record_id" value="0">
            <input type="hidden" name="current_image" id="act_current_image" value="">

            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group" style="flex: 2;">
                        <label class="form-label" for="act_title">Activity Title <span class="required">*</span></label>
                        <input type="text" name="title" id="act_title" class="form-control" placeholder="e.g. National Seminar on AI" required>
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label class="form-label" for="act_date">Date</label>
                        <input type="date" name="activity_date" id="act_date" class="form-control">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="act_short">Short Summary</label>
                    <input type="text" name="short_description" id="act_short" class="form-control" placeholder="1-2 sentences for summary card">
                </div>

                <div class="form-group">
                    <label class="form-label" for="act_desc">Detailed Report</label>
                    <textarea name="description" id="act_desc" class="form-control" rows="3" placeholder="Key highlights, speakers, participating students..."></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="act_img">Cover Photograph (Optional)</label>
                        <div id="act_cover_preview" style="display:none; align-items:center; justify-content:space-between; gap:10px; margin-bottom:8px; padding:6px 10px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:6px;">
                            <img id="act_cover_thumb" src="" alt="Cover" style="width:60px; height:42px; object-fit:cover; border-radius:4px;">
                            <label style="display:inline-flex; align-items:center; gap:5px; font-size:12px; font-weight:600; color:#dc2626; cursor:pointer; margin:0;">
                                <input type="checkbox" name="remove_image" id="act_remove_image" value="1"> Delete Cover
                            </label>
                        </div>
                        <input type="file" name="image_file" id="act_img" class="form-control" accept="image/*">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="act_url">Registration / Details URL</label>
                        <input type="url" name="external_url" id="act_url" class="form-control" placeholder="https://...">
                    </div>
                </div>

                <div class="form-group" style="background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 8px; padding: 12px;">
                    <div style="display:flex; align-items:center; justify-content:space-between; gap:8px; margin-bottom:6px;">
                        <label class="form-label" style="margin:0; font-weight:700;">Multiple Activity Photos (Gallery Slider)</label>
                        <button type="button" id="act_clear_all_imgs" style="display:none; background:#fee2e2; color:#b91c1c; border:1px solid #fecaca; border-radius:5px; padding:3px 9px; font-size:11.5px; font-weight:600; cursor:pointer;">Delete All Slider Photos</button>
                    </div>
                    <div id="act_existing_gallery" style="display:none; flex-wrap:wrap; gap:8px; margin-bottom:10px;"></div>
                    <input type="file" name="gallery_files[]" id="act_gallery_files" class="form-control" accept="image/*" multiple>
                </div>

                <div class="form-group">
                    <label class="form-check">
                        <input type="checkbox" name="is_active" id="act_active" value="1" checked>
                        <span>Display on public department website (Active)</span>
                    </label>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeActivityModal()">Cancel</button>
                <button type="submit" class="btn-add-new" id="actSubmitBtn">Publish Activity</button>
            </div>
        </form>
    </div>
</div>

<script>
function resetDeptGalleryPickerUI() {
    var gf = document.getElementById('act_gallery_files');
    if (gf && typeof gf._resetMultiPicker === 'function') gf._resetMultiPicker();
    var ex = document.getElementById('act_existing_gallery');
    if (ex) { ex.innerHTML = ''; ex.style.display = 'none'; }
    var cp = document.getElementById('act_cover_preview');
    if (cp) cp.style.display = 'none';
    var ri = document.getElementById('act_remove_image');
    if (ri) ri.checked = false;
    var ca = document.getElementById('act_clear_all_imgs');
    if (ca) ca.style.display = 'none';
}

function openActivityModal() {
    document.getElementById('activityModalTitle').textContent = 'Post New Activity';
    document.getElementById('actSubmitBtn').textContent = 'Publish Activity';
    document.getElementById('act_record_id').value = '0';
    document.getElementById('act_current_image').value = '';
    document.getElementById('act_title').value = '';
    document.getElementById('act_date').value = '';
    document.getElementById('act_short').value = '';
    document.getElementById('act_desc').value = '';
    document.getElementById('act_img').value = '';
    document.getElementById('act_url').value = '';
    document.getElementById('act_active').checked = true;
    resetDeptGalleryPickerUI();
    document.getElementById('activityModal').classList.add('active');
}

function editActivity(data) {
    resetDeptGalleryPickerUI();
    document.getElementById('activityModalTitle').textContent = 'Edit Activity';
    document.getElementById('actSubmitBtn').textContent = 'Update Activity';
    document.getElementById('act_record_id').value = data.id || '0';
    document.getElementById('act_current_image').value = data.image_url || '';
    document.getElementById('act_title').value = data.title || '';
    document.getElementById('act_date').value = data.activity_date || '';
    document.getElementById('act_short').value = data.short_description || '';
    document.getElementById('act_desc').value = data.description || '';
    document.getElementById('act_url').value = data.external_url || '';
    document.getElementById('act_active').checked = (data.is_active == 1);

    var hasGallery = false;
    if (data.image_url) {
        var cp = document.getElementById('act_cover_preview');
        var ct = document.getElementById('act_cover_thumb');
        ct.src = (data.image_url.indexOf('http') === 0) ? data.image_url : '../' + data.image_url.replace(/^\/+/, '');
        cp.style.display = 'flex';
    }
    var gal = [];
    if (data.gallery_images) {
        try {
            gal = Array.isArray(data.gallery_images) ? data.gallery_images : JSON.parse(data.gallery_images);
        } catch (e) { gal = []; }
    }
    if (Array.isArray(gal) && gal.length) {
        hasGallery = true;
        var ex = document.getElementById('act_existing_gallery');
        ex.style.display = 'flex';
        gal.forEach(function(gPath) {
            var lbl = document.createElement('label');
            lbl.style.cssText = 'display:flex; flex-direction:column; align-items:center; gap:3px; cursor:pointer; background:#fff; padding:4px; border:1px solid #e2e8f0; border-radius:6px;';
            var img = document.createElement('img');
            img.src = (gPath.indexOf('http') === 0) ? gPath : '../' + gPath.replace(/^\/+/, '');
            img.style.cssText = 'width:60px; height:42px; object-fit:cover; border-radius:4px;';
            var sp = document.createElement('span');
            sp.style.cssText = 'font-size:11px; color:#475569;';
            var cb = document.createElement('input');
            cb.type = 'checkbox'; cb.name = 'keep_gallery[]'; cb.value = gPath; cb.checked = true;
            sp.appendChild(cb);
            sp.appendChild(document.createTextNode(' Keep'));
            lbl.appendChild(img); lbl.appendChild(sp);
            ex.appendChild(lbl);
        });
    }
    var ca = document.getElementById('act_clear_all_imgs');
    if (ca && hasGallery) {
        ca.style.display = 'inline-block';
        ca.onclick = function() {
            document.querySelectorAll('#act_existing_gallery input[name="keep_gallery[]"]').forEach(function(c){ c.checked = false; });
            var gf = document.getElementById('act_gallery_files');
            if (gf && typeof gf._resetMultiPicker === 'function') gf._resetMultiPicker();
        };
    }
    document.getElementById('activityModal').classList.add('active');
}

function closeActivityModal() {
    document.getElementById('activityModal').classList.remove('active');
}

<?php if ($editRecord): ?>
document.addEventListener('DOMContentLoaded', function() {
    editActivity(<?= json_encode($editRecord) ?>);
});
<?php endif; ?>
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
