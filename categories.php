<?php
// categories.php
require_once 'includes/auth.php';
require_once 'includes/db.php';
requireLogin();

$pdo     = getDB();
$parents = $pdo->query("SELECT id, name FROM parent_categories ORDER BY name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories — PHP CRUD</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        body { background: #f1f5f9; font-family: 'Segoe UI', sans-serif; }
        .navbar { background: linear-gradient(90deg, #1e3a5f, #2563eb) !important; }
        .page-card { background: white; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
        #categoryTable img { width: 48px; height: 48px; object-fit: cover; border-radius: 8px; border: 2px solid #e2e8f0; }
        .badge-status-1 { background: #dcfce7; color: #166534; }
        .badge-status-0 { background: #fee2e2; color: #991b1b; }
        .action-btn { width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px; }
        .modal-header { background: linear-gradient(135deg, #2563eb, #1d4ed8); color: white; }
        .modal-header .btn-close { filter: invert(1); }
        .form-label { font-weight: 600; font-size: 0.875rem; }
        .img-preview-wrap { width: 100%; height: 140px; border: 2px dashed #cbd5e1; border-radius: 12px; display: flex; align-items: center; justify-content: center; cursor: pointer; overflow: hidden; background: #f8fafc; transition: border-color 0.3s; }
        .img-preview-wrap:hover { border-color: #2563eb; }
        .img-preview-wrap img { width: 100%; height: 100%; object-fit: cover; }
        .loader-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.4); z-index: 9999; display: none; align-items: center; justify-content: center; }
        .loader-overlay.show { display: flex; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="dashboard.php"><i class="fas fa-cubes me-2"></i>PHP CRUD</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link" href="dashboard.php"><i class="fas fa-home me-1"></i>Dashboard</a></li>
                <li class="nav-item"><a class="nav-link active" href="categories.php"><i class="fas fa-tags me-1"></i>Categories</a></li>
                <li class="nav-item"><a class="nav-link text-warning" href="logout.php"><i class="fas fa-sign-out-alt me-1"></i>Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Loader -->
<div class="loader-overlay" id="loader">
    <div class="spinner-border text-light" style="width:3rem;height:3rem;"></div>
</div>

<div class="container-fluid py-4 px-4">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-1"><i class="fas fa-tags me-2 text-primary"></i>Category Management</h4>
            <p class="text-muted mb-0 small">Manage all product categories with image support</p>
        </div>
        <button class="btn btn-primary rounded-pill px-4" onclick="openAddModal()">
            <i class="fas fa-plus me-2"></i>Add Category
        </button>
    </div>

    <div class="page-card p-3 p-md-4">
        <div class="table-responsive">
            <table id="categoryTable" class="table table-hover align-middle w-100">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th width="10%">Image</th>
                        <th>Category Name</th>
                        <th>Parent</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="categoryModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle"><i class="fas fa-plus-circle me-2"></i>Add Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form id="categoryForm" enctype="multipart/form-data" novalidate>
                    <input type="hidden" id="cat_id" name="id">

                    <div class="mb-3">
                        <label class="form-label">Category Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="cat_name" name="name"
                               placeholder="e.g. Smartphones" required>
                        <div class="invalid-feedback">Please enter a category name.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Parent Category</label>
                        <select class="form-select" id="cat_parent" name="parent_id">
                            <option value="">— None (Top Level) —</option>
                            <?php foreach ($parents as $p): ?>
                                <option value="<?= $p['id'] ?>"><?= sanitize($p['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" id="cat_status" name="status">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Category Image</label>
                        <div class="img-preview-wrap" onclick="document.getElementById('cat_image').click()">
                            <img id="imagePreview" src="" alt="" style="display:none;">
                            <div id="uploadPlaceholder">
                                <div class="text-center text-muted">
                                    <i class="fas fa-cloud-upload-alt fa-2x mb-2"></i>
                                    <div class="small">Click to upload image</div>
                                    <div class="text-muted" style="font-size:0.75rem">JPG, PNG, GIF, WEBP · Max 2MB</div>
                                </div>
                            </div>
                        </div>
                        <input type="file" id="cat_image" name="image" accept="image/*" class="d-none" onchange="previewImage(this)">
                        <div id="currentImg" class="mt-2 d-none small text-muted">
                            <i class="fas fa-image me-1"></i>Current image will be kept if no new file selected
                        </div>
                    </div>

                    <div id="formError" class="alert alert-danger py-2 d-none"></div>
                </form>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary rounded-pill px-4" onclick="submitCategory()">
                    <i class="fas fa-save me-2"></i><span id="submitBtnText">Save</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
let table;
const modal      = new bootstrap.Modal(document.getElementById('categoryModal'));
const loaderEl   = document.getElementById('loader');

// ── DataTable init ──────────────────────────────────────────
$(document).ready(function () {
    table = $('#categoryTable').DataTable({
        responsive: true,
        processing: true,
        serverSide: false,
        ajax: {
            url: 'ajax/category_ajax.php',
            type: 'POST',
            data: { action: 'list' },
            dataSrc: function(json) {
                if (!json.success) { showToast('error', json.message); return []; }
                return json.data;
            }
        },
        columns: [
            { data: 'id',         width: '40px' },
            {
                data: 'image',
                orderable: false,
                render: function(d, t, row) {
                    return d
                        ? `<img src="uploads/categories/${d}" alt="${row.name}" loading="lazy">`
                        : `<div style="width:48px;height:48px;border-radius:8px;background:#e2e8f0;display:flex;align-items:center;justify-content:center;"><i class="fas fa-image text-muted"></i></div>`;
                }
            },
            { data: 'name' },
            {
                data: 'parent_name',
                render: d => d ? `<span class="badge bg-light text-dark border">${d}</span>` : '<span class="text-muted">—</span>'
            },
            {
                data: 'status',
                render: d => d == 1
                    ? `<span class="badge badge-status-1 px-3 py-1 rounded-pill">Active</span>`
                    : `<span class="badge badge-status-0 px-3 py-1 rounded-pill">Inactive</span>`
            },
            { data: 'created_at' },
            {
                data: null,
                orderable: false,
                className: 'text-center',
                render: function(d, t, row) {
                    return `
                        <button class="btn btn-sm btn-outline-primary action-btn me-1" title="Edit"
                                onclick="editCategory(${row.id})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger action-btn" title="Delete"
                                onclick="deleteCategory(${row.id}, '${escapeHtml(row.name)}')">
                            <i class="fas fa-trash"></i>
                        </button>`;
                }
            }
        ],
        order: [[0, 'desc']],
        pageLength: 10,
        language: {
            emptyTable: '<div class="text-center py-3"><i class="fas fa-folder-open fa-2x text-muted mb-2"></i><br>No categories found. Add one!</div>',
            loadingRecords: 'Loading...',
            processing: '<div class="spinner-border spinner-border-sm text-primary"></div>'
        }
    });
});

// ── Open Add Modal ──────────────────────────────────────────
function openAddModal() {
    document.getElementById('categoryForm').reset();
    document.getElementById('cat_id').value        = '';
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-plus-circle me-2"></i>Add Category';
    document.getElementById('submitBtnText').textContent = 'Save';
    document.getElementById('imagePreview').style.display = 'none';
    document.getElementById('uploadPlaceholder').style.display = '';
    document.getElementById('currentImg').classList.add('d-none');
    document.getElementById('formError').classList.add('d-none');
    modal.show();
}

// ── Preview Image ───────────────────────────────────────────
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            const img = document.getElementById('imagePreview');
            img.src   = e.target.result;
            img.style.display = '';
            document.getElementById('uploadPlaceholder').style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// ── Edit Category ───────────────────────────────────────────
function editCategory(id) {
    showLoader();
    $.ajax({
        url: 'ajax/category_ajax.php',
        type: 'POST',
        data: { action: 'get', id: id },
        dataType: 'json',
        success: function(res) {
            hideLoader();
            if (!res.success) { showToast('error', res.message); return; }
            const c = res.data;
            document.getElementById('cat_id').value     = c.id;
            document.getElementById('cat_name').value   = c.name;
            document.getElementById('cat_parent').value = c.parent_id || '';
            document.getElementById('cat_status').value = c.status;
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit me-2"></i>Edit Category';
            document.getElementById('submitBtnText').textContent = 'Update';
            document.getElementById('formError').classList.add('d-none');

            const imgPreview = document.getElementById('imagePreview');
            if (c.image) {
                imgPreview.src = 'uploads/categories/' + c.image;
                imgPreview.style.display = '';
                document.getElementById('uploadPlaceholder').style.display = 'none';
                document.getElementById('currentImg').classList.remove('d-none');
            } else {
                imgPreview.style.display = 'none';
                document.getElementById('uploadPlaceholder').style.display = '';
                document.getElementById('currentImg').classList.add('d-none');
            }
            modal.show();
        },
        error: () => { hideLoader(); showToast('error', 'Request failed.'); }
    });
}

// ── Submit (Add/Update) ─────────────────────────────────────
function submitCategory() {
    const name = document.getElementById('cat_name').value.trim();
    const errEl = document.getElementById('formError');
    if (!name) {
        errEl.textContent = 'Category name is required.';
        errEl.classList.remove('d-none');
        document.getElementById('cat_name').focus();
        return;
    }
    errEl.classList.add('d-none');

    const fd = new FormData(document.getElementById('categoryForm'));
    fd.append('action', document.getElementById('cat_id').value ? 'update' : 'insert');

    showLoader();
    $.ajax({
        url: 'ajax/category_ajax.php',
        type: 'POST',
        data: fd,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(res) {
            hideLoader();
            if (res.success) {
                modal.hide();
                table.ajax.reload(null, false);
                showToast('success', res.message);
            } else {
                errEl.textContent = res.message;
                errEl.classList.remove('d-none');
            }
        },
        error: () => { hideLoader(); showToast('error', 'Server error. Try again.'); }
    });
}

// ── Delete Category ─────────────────────────────────────────
function deleteCategory(id, name) {
    Swal.fire({
        title: 'Delete Category?',
        html: `Are you sure you want to delete <strong>${escapeHtml(name)}</strong>? This cannot be undone.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#6b7280',
        confirmButtonText: '<i class="fas fa-trash me-1"></i>Delete',
        cancelButtonText: 'Cancel',
        reverseButtons: true
    }).then(result => {
        if (!result.isConfirmed) return;
        showLoader();
        $.ajax({
            url: 'ajax/category_ajax.php',
            type: 'POST',
            data: { action: 'delete', id: id },
            dataType: 'json',
            success: function(res) {
                hideLoader();
                if (res.success) {
                    table.ajax.reload(null, false);
                    showToast('success', res.message);
                } else {
                    showToast('error', res.message);
                }
            },
            error: () => { hideLoader(); showToast('error', 'Delete failed.'); }
        });
    });
}

// ── Helpers ─────────────────────────────────────────────────
function showLoader()  { loaderEl.classList.add('show'); }
function hideLoader()  { loaderEl.classList.remove('show'); }
function escapeHtml(s) { return s.replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m])); }

function showToast(icon, title) {
    Swal.fire({ toast: true, position: 'top-end', icon, title, showConfirmButton: false, timer: 3000, timerProgressBar: true });
}
</script>
</body>
</html>
