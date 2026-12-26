<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/upload_helper.php';
checkAdminAuth();

$pdo = getDBConnection();
$editItem = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$pdo) {
        setFlashMessage('danger', 'Database offline. Please start MySQL in XAMPP.');
        header('Location: events.php');
        exit;
    }
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $event_date = !empty($_POST['event_date']) ? $_POST['event_date'] : null;
        $view_url = trim($_POST['view_url'] ?? '#');
        $display_order = (int)($_POST['display_order'] ?? 0);
        $is_active = isset($_POST['is_active']) ? 1 : 0;

        // Process uploaded image (optional)
        $image_url = '';
        $hasFileUpload = isset($_FILES['event_image']) && $_FILES['event_image']['error'] === UPLOAD_ERR_OK;
        $hasTextUrl = !empty($_POST['image_url']) && trim($_POST['image_url']) !== '';
        if ($hasFileUpload || $hasTextUrl) {
            $upload = handleImageUpload('event_image', 'events', null, $_POST['image_url'] ?? null);
            if (!$upload['success']) {
                setFlashMessage('danger', $upload['error']);
                header('Location: events.php');
                exit;
            }
            $image_url = $upload['path'];
        }

        $galleryData = gecmCollectGalleryImages(null, [], 'gallery_files', 'events');
        if ($image_url === '' && !empty($galleryData['list'])) {
            $image_url = $galleryData['list'][0];
        }
        $gallery_images = $galleryData['json'];

        if (!empty($title)) {
            $stmt = $pdo->prepare("INSERT INTO events (title, description, image_url, gallery_images, event_date, view_url, display_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$title, $description, $image_url, $gallery_images, $event_date, $view_url, $display_order, $is_active]);
            gecmCacheInvalidate('homepage_bundle');
            setFlashMessage('success', 'Event added successfully!');
            header('Location: events.php');
            exit;
        } else {
            setFlashMessage('danger', 'Event title is required.');
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            try {
                $imgStmt = $pdo->prepare("SELECT image_url, gallery_images FROM events WHERE id = ?");
                $imgStmt->execute([$id]);
                $evRow = $imgStmt->fetch(PDO::FETCH_ASSOC);

                $stmt = $pdo->prepare("DELETE FROM events WHERE id = ?");
                $stmt->execute([$id]);

                if ($evRow) {
                    $gal = !empty($evRow['gallery_images']) ? json_decode((string)$evRow['gallery_images'], true) : [];
                    $filesToClean = array_merge([(string)($evRow['image_url'] ?? '')], is_array($gal) ? $gal : []);
                    gecmCleanupUnusedActivityUploads($pdo, 'events', $filesToClean, [], $id);
                }

                gecmCacheInvalidate('homepage_bundle');
                setFlashMessage('success', 'Event has been permanently deleted from the database!');
            } catch (Exception $e) {
                error_log("Event delete error: " . $e->getMessage());
                setFlashMessage('danger', 'Could not delete event: ' . $e->getMessage());
            }
            header('Location: events.php');
            exit;
        }
    } elseif ($action === 'edit') {
        $id = (int)$_POST['id'];
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $existingImage = trim($_POST['existing_image'] ?? '');
        $event_date = !empty($_POST['event_date']) ? $_POST['event_date'] : null;
        $view_url = trim($_POST['view_url'] ?? '#');
        $display_order = (int)($_POST['display_order'] ?? 0);
        $is_active = isset($_POST['is_active']) ? 1 : 0;

        $oldStmt = $pdo->prepare("SELECT image_url, gallery_images FROM events WHERE id = ?");
        $oldStmt->execute([$id]);
        $oldRow = $oldStmt->fetch(PDO::FETCH_ASSOC);
        $oldCover = trim((string)($oldRow['image_url'] ?? $existingImage));

        $removeImage = isset($_POST['remove_image']) && $_POST['remove_image'] === '1';
        $hasFileUpload = isset($_FILES['event_image']) && $_FILES['event_image']['error'] === UPLOAD_ERR_OK;
        $submittedUrl = trim($_POST['image_url'] ?? '');
        $coverCleared = $removeImage || ($oldCover !== '' && $submittedUrl === '');

        $galleryData = gecmCollectGalleryImages(
            $oldRow['gallery_images'] ?? null,
            $_POST['keep_gallery'] ?? [],
            'gallery_files',
            'events',
            '',
            $coverCleared ? $oldCover : ''
        );
        $gallery_images = $galleryData['json'];

        if ($hasFileUpload) {
            $upload = handleImageUpload('event_image', 'events', $existingImage, null);
            if (!$upload['success']) {
                setFlashMessage('danger', $upload['error']);
                header('Location: events.php?edit=' . $id);
                exit;
            }
            $image_url = $upload['path'];
        } elseif ($coverCleared) {
            $image_url = !empty($galleryData['list']) ? $galleryData['list'][0] : '';
        } elseif ($submittedUrl !== '') {
            $image_url = $submittedUrl;
        } else {
            $image_url = !empty($galleryData['list']) ? $galleryData['list'][0] : '';
        }

        if (!empty($title) && $id > 0) {
            $stmt = $pdo->prepare("UPDATE events SET title = ?, description = ?, image_url = ?, gallery_images = ?, event_date = ?, view_url = ?, display_order = ?, is_active = ? WHERE id = ?");
            $stmt->execute([$title, $description, $image_url, $gallery_images, $event_date, $view_url, $display_order, $is_active, $id]);
            gecmCleanupUnusedActivityUploads($pdo, 'events', array_merge([$oldCover], $galleryData['oldList']), array_merge([$image_url], $galleryData['list']), $id);
            gecmCacheInvalidate('homepage_bundle');
            setFlashMessage('success', 'Event updated successfully!');
            header('Location: events.php');
            exit;
        }
    }
}

if (isset($_GET['delete'])) {
    if (!$pdo) {
        setFlashMessage('danger', 'Database offline. Please start MySQL in XAMPP.');
        header('Location: events.php');
        exit;
    }
    $id = (int)$_GET['delete'];
    if ($id > 0) {
        try {
            // 1. Fetch image paths to delete unused files from storage if local
            $imgStmt = $pdo->prepare("SELECT image_url, gallery_images FROM events WHERE id = ?");
            $imgStmt->execute([$id]);
            $evRow = $imgStmt->fetch(PDO::FETCH_ASSOC);

            // 2. Delete event record directly from database
            $stmt = $pdo->prepare("DELETE FROM events WHERE id = ?");
            $stmt->execute([$id]);

            // 3. Remove physical files from uploads folder if local
            if ($evRow) {
                $gal = !empty($evRow['gallery_images']) ? json_decode((string)$evRow['gallery_images'], true) : [];
                $filesToClean = array_merge([(string)($evRow['image_url'] ?? '')], is_array($gal) ? $gal : []);
                gecmCleanupUnusedActivityUploads($pdo, 'events', $filesToClean, [], $id);
            }

            gecmCacheInvalidate('homepage_bundle');
            setFlashMessage('success', 'Event has been permanently deleted from the database!');
        } catch (Exception $e) {
            error_log("Event delete error: " . $e->getMessage());
            setFlashMessage('danger', 'Could not delete event: ' . $e->getMessage());
        }
        header('Location: events.php');
        exit;
    }
}

if (isset($_GET['toggle'])) {
    if (!$pdo) {
        setFlashMessage('danger', 'Database offline. Please start MySQL in XAMPP.');
        header('Location: events.php');
        exit;
    }
    $id = (int)$_GET['toggle'];
    if ($id > 0) {
        $stmt = $pdo->prepare("UPDATE events SET is_active = IF(is_active = 1, 0, 1) WHERE id = ?");
        $stmt->execute([$id]);
        gecmCacheInvalidate('homepage_bundle');
        setFlashMessage('info', 'Event status updated!');
        header('Location: events.php');
        exit;
    }
}

if (isset($_GET['edit']) && $pdo) {
    $id = (int)$_GET['edit'];
    if ($id > 0) {
        $stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
        $stmt->execute([$id]);
        $editItem = $stmt->fetch();
    }
}

$events = [];
if ($pdo) {
    $stmt = $pdo->query("SELECT * FROM events ORDER BY event_date DESC, id DESC");
    $events = $stmt->fetchAll();
}

$current_page = 'events';
$page_title = 'Recent Events Management';
require_once __DIR__ . '/includes/header.php';
?>

<div class="admin-card">
    <div class="card-top">
        <div class="card-title-group">
            <h2 class="card-title">Manage Recent Events</h2>
        </div>
        <button type="button" class="btn-add-new" onclick="openModal('addEventModal')">
            + Add New Event
        </button>
    </div>

    <!-- Actions & Filter Row -->
    <div class="card-actions-row">
        <div class="card-filters" style="margin-left: auto;">
            <div class="search-input-group">
                <i class="fas fa-search"></i>
                <input type="text" class="search-input" placeholder="Search events..." data-table-search="eventsTable">
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="table-responsive">
        <table class="admin-table" id="eventsTable">
            <thead>
                <tr>
                    <th style="width: 120px;">Event Date</th>
                    <th style="width: 90px;">Cover</th>
                    <th>Event Title</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th style="width: 120px; text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($events as $row): ?>
                <tr data-status="<?= $row['is_active'] ? 'active' : 'inactive' ?>">
                    <td style="font-weight: 600; color: var(--admin-primary); font-size: 13px; white-space: nowrap;">
                        <i class="far fa-calendar-alt" style="margin-right: 4px;"></i><?= !empty($row['event_date']) ? date('d M Y', strtotime($row['event_date'])) : '-' ?>
                    </td>
                    <td>
                        <?php if (!empty($row['image_url'])): ?>
                            <img src="<?= htmlspecialchars(getAdminImageSrc($row['image_url'])) ?>" alt="Event Cover" style="width: 60px; height: 42px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd;" onerror="this.style.display='none'">
                        <?php else: ?>
                            <div style="width: 60px; height: 42px; background: #f8fafc url('../logos/logo.png') center/22px no-repeat; border-radius: 4px; border: 1px solid #e2e8f0; opacity: 0.55;" title="No image"></div>
                        <?php endif; ?>
                    </td>
                    <td style="font-weight: 600; color: #1a263d;">
                        <?= htmlspecialchars($row['title']) ?>
                    </td>
                    <td style="max-width: 320px; color: #666; font-size: 13px;">
                        <?= htmlspecialchars($row['description']) ?>
                    </td>
                    <td>
                        <a href="events.php?toggle=<?= $row['id'] ?>" title="Click to toggle status">
                            <?php if ($row['is_active']): ?>
                                <span class="badge badge-success"><i class="fas fa-check"></i> Active</span>
                            <?php else: ?>
                                <span class="badge badge-secondary"><i class="fas fa-eye-slash"></i> Inactive</span>
                            <?php endif; ?>
                        </a>
                    </td>
                    <td style="text-align: center;">
                        <div class="table-actions" style="justify-content: center;">
                            <a href="events.php?edit=<?= $row['id'] ?>" class="btn-table-action btn-edit" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="events.php?delete=<?= $row['id'] ?>" class="btn-table-action btn-delete" title="Delete" onclick="return confirm('Delete this event?');">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($events)): ?>
                <tr class="no-records-row">
                    <td colspan="6" style="text-align: center; color: #888; padding: 30px;">No events found.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal: Add New Event -->
<div class="modal-overlay" id="addEventModal">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3 class="modal-title">Add Recent Event</h3>
            <button type="button" class="modal-close" onclick="closeModal('addEventModal')">&times;</button>
        </div>
        <form method="POST" action="events.php" enctype="multipart/form-data">
            <input type="hidden" name="action" value="add">
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label" for="title">Event Title <span class="required">*</span></label>
                    <input type="text" name="title" id="title" class="form-control" placeholder="e.g. TechFest 2024" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="description">Short Description <span class="required">*</span></label>
                    <textarea name="description" id="description" class="form-control" placeholder="e.g. Annual Technical Symposium with 50+ inter-college events." required></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label" for="event_image">Upload Event Cover from PC (optional)</label>
                    <input type="file" name="event_image" id="event_image" class="form-control" accept="image/*">
                    <small style="color: #777; font-size: 12px; display: block; margin-top: 4px;">
                        Choose image file (WEBP, JPG, PNG) from your PC, or specify URL below:
                    </small>
                    <input type="text" name="image_url" id="image_url" class="form-control" placeholder="Or enter image URL (optional)" style="margin-top: 6px;">
                </div>

                <div class="form-group" style="background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 8px; padding: 12px;">
                    <label class="form-label" style="display:flex; align-items:center; gap:8px; margin-bottom:4px;">
                        <i class="far fa-images" style="color:#C2410C;"></i> Multiple Event Photos (Optional Gallery Slider)
                    </label>
                    <input type="file" name="gallery_files[]" class="form-control" accept="image/*" multiple>
                </div>

                <input type="hidden" name="display_order" value="0">
                <div class="form-group">
                    <label class="form-label" for="event_date">Event Date <span class="required">*</span></label>
                    <input type="date" name="event_date" id="event_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    <small style="color: #64748b; font-size: 12px; display: block; margin-top: 4px;">
                        <i class="fas fa-info-circle"></i> Events will be organized by date automatically (newest event on top).
                    </small>
                </div>

                <div class="form-group">
                    <label class="form-check">
                        <input type="checkbox" name="is_active" value="1" checked>
                        <span>Display on Homepage</span>
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeModal('addEventModal')">Cancel</button>
                <button type="submit" class="btn-primary"><i class="fas fa-check"></i> Add Event</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Edit Event -->
<?php if ($editItem): ?>
<div class="modal-overlay active" id="editEventModal">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3 class="modal-title">Edit Event #<?= $editItem['id'] ?></h3>
            <a href="events.php" class="modal-close">&times;</a>
        </div>
        <form method="POST" action="events.php" enctype="multipart/form-data">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" value="<?= $editItem['id'] ?>">
            <input type="hidden" name="existing_image" value="<?= htmlspecialchars($editItem['image_url']) ?>">
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label" for="edit_title">Event Title <span class="required">*</span></label>
                    <input type="text" name="title" id="edit_title" class="form-control" value="<?= htmlspecialchars($editItem['title']) ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="edit_description">Short Description <span class="required">*</span></label>
                    <textarea name="description" id="edit_description" class="form-control" required><?= htmlspecialchars($editItem['description']) ?></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Current Event Cover</label>
                    <?php if (!empty($editItem['image_url'])): ?>
                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 10px; padding: 8px 10px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px;">
                            <div style="display: flex; align-items: center; gap: 10px; min-width: 0;">
                                <img src="<?= htmlspecialchars(getAdminImageSrc($editItem['image_url'])) ?>" alt="Current Cover" style="width: 80px; height: 50px; border-radius: 4px; object-fit: cover; border: 1px solid #ddd; flex-shrink: 0;">
                                <span style="font-size: 12px; color: #64748b; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?= htmlspecialchars($editItem['image_url']) ?></span>
                            </div>
                            <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 12.5px; font-weight: 600; color: #dc2626; cursor: pointer; flex-shrink: 0; margin: 0;">
                                <input type="checkbox" name="remove_image" value="1" onchange="if(this.checked){document.getElementById('edit_image_url').value='';}">
                                <span>Delete Cover Image</span>
                            </label>
                        </div>
                    <?php endif; ?>
                    <label class="form-label" for="edit_event_image">Upload New Image from PC (optional)</label>
                    <input type="file" name="event_image" id="edit_event_image" class="form-control" accept="image/*">
                    <input type="text" name="image_url" id="edit_image_url" class="form-control" value="<?= htmlspecialchars($editItem['image_url']) ?>" placeholder="Or image URL (clear to remove)" style="margin-top: 6px;">
                </div>

                <div class="form-group" style="background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 8px; padding: 12px;">
                    <div style="display:flex; align-items:center; justify-content:space-between; gap:8px; margin-bottom:6px;">
                        <label class="form-label" style="display:flex; align-items:center; gap:8px; margin:0;">
                            <i class="far fa-images" style="color:#C2410C;"></i> Event Gallery Photos (For Auto Slider)
                        </label>
                        <?php
                        $editEvtGallery = [];
                        if (!empty($editItem['gallery_images'])) {
                            $decEvt = is_array($editItem['gallery_images']) ? $editItem['gallery_images'] : json_decode($editItem['gallery_images'], true);
                            if (is_array($decEvt)) $editEvtGallery = $decEvt;
                        }
                        if (!empty($editEvtGallery) || !empty($editItem['image_url'])):
                        ?>
                            <button type="button" onclick="var f=this.closest('form'); f.querySelectorAll('input[name=\'keep_gallery[]\']').forEach(function(c){c.checked=false;}); var rc=f.querySelector('input[name=\'remove_image\']'); if(rc){rc.checked=true;} var iu=document.getElementById('edit_image_url'); if(iu){iu.value='';}" style="background:#fee2e2; color:#b91c1c; border:1px solid #fecaca; border-radius:5px; padding:3px 9px; font-size:11.5px; font-weight:600; cursor:pointer;">
                                <i class="fas fa-trash-alt"></i> Delete All Images
                            </button>
                        <?php endif; ?>
                    </div>
                    <?php if (!empty($editEvtGallery)): ?>
                        <p style="font-size:12px; color:#475569; margin:0 0 8px;">Existing Gallery Photos (Uncheck to delete):</p>
                        <div style="display:flex; flex-wrap:wrap; gap:10px; margin-bottom:10px;">
                            <?php foreach ($editEvtGallery as $gPath): ?>
                                <label style="display:flex; flex-direction:column; align-items:center; gap:4px; cursor:pointer; background:#fff; padding:4px; border:1px solid #e2e8f0; border-radius:6px;">
                                    <img src="<?= htmlspecialchars(getAdminImageSrc($gPath)) ?>" alt="Gallery Photo" style="width:64px; height:44px; object-fit:cover; border-radius:4px;">
                                    <span style="font-size:11px; color:#475569;">
                                        <input type="checkbox" name="keep_gallery[]" value="<?= htmlspecialchars($gPath) ?>" checked> Keep
                                    </span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <input type="file" name="gallery_files[]" class="form-control" accept="image/*" multiple>
                </div>

                <input type="hidden" name="display_order" value="<?= (int)($editItem['display_order'] ?? 0) ?>">
                <div class="form-group">
                    <label class="form-label" for="edit_event_date">Event Date <span class="required">*</span></label>
                    <input type="date" name="event_date" id="edit_event_date" class="form-control" value="<?= htmlspecialchars($editItem['event_date'] ?? date('Y-m-d')) ?>" required>
                    <small style="color: #64748b; font-size: 12px; display: block; margin-top: 4px;">
                        <i class="fas fa-info-circle"></i> Events will be organized by date automatically (newest event on top).
                    </small>
                </div>

                <div class="form-group">
                    <label class="form-check">
                        <input type="checkbox" name="is_active" value="1" <?= $editItem['is_active'] ? 'checked' : '' ?>>
                        <span>Display on Homepage</span>
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <a href="events.php" class="btn-secondary">Cancel</a>
                <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Save Changes</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
