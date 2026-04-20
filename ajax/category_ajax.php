<?php
// ajax/category_ajax.php
// All Category CRUD via AJAX — PDO + prepared statements (SQL injection protected)

require_once '../includes/auth.php';
require_once '../includes/db.php';

// Must be logged in for all operations
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized.']);
    exit();
}

header('Content-Type: application/json');

$action = $_POST['action'] ?? '';
$pdo    = getDB();

switch ($action) {

    // ── LIST all categories ─────────────────────────────────
    case 'list':
        $stmt = $pdo->query("
            SELECT c.id, c.name, c.image, c.status,
                   DATE_FORMAT(c.created_at,'%d %b %Y') AS created_at,
                   p.name AS parent_name, c.parent_id
            FROM categories c
            LEFT JOIN parent_categories p ON c.parent_id = p.id
            ORDER BY c.id DESC
        ");
        $rows = $stmt->fetchAll();
        echo json_encode(['success' => true, 'data' => $rows]);
        break;

    // ── GET single category ─────────────────────────────────
    case 'get':
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (!$id) { echo json_encode(['success' => false, 'message' => 'Invalid ID.']); break; }

        $stmt = $pdo->prepare("SELECT id, name, image, parent_id, status FROM categories WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        if ($row) {
            echo json_encode(['success' => true, 'data' => $row]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Category not found.']);
        }
        break;

    // ── INSERT new category ─────────────────────────────────
    case 'insert':
        $name      = trim($_POST['name'] ?? '');
        $parent_id = filter_input(INPUT_POST, 'parent_id', FILTER_VALIDATE_INT) ?: null;
        $status    = in_array($_POST['status'] ?? '1', ['0','1']) ? (int)$_POST['status'] : 1;

        if (empty($name)) {
            echo json_encode(['success' => false, 'message' => 'Category name is required.']);
            break;
        }
        if (strlen($name) > 150) {
            echo json_encode(['success' => false, 'message' => 'Name too long (max 150 chars).']);
            break;
        }

        // Check duplicate
        $chk = $pdo->prepare("SELECT id FROM categories WHERE name = :name LIMIT 1");
        $chk->execute([':name' => $name]);
        if ($chk->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Category name already exists.']);
            break;
        }

        // Handle image upload
        $imageName = null;
        if (!empty($_FILES['image']['tmp_name'])) {
            $upload = uploadImage($_FILES['image'], '../uploads/categories/');
            if (!$upload['success']) {
                echo json_encode(['success' => false, 'message' => $upload['message']]);
                break;
            }
            $imageName = $upload['filename'];
        }

        $stmt = $pdo->prepare("
            INSERT INTO categories (name, image, parent_id, status)
            VALUES (:name, :image, :parent_id, :status)
        ");
        $stmt->execute([
            ':name'      => $name,
            ':image'     => $imageName,
            ':parent_id' => $parent_id,
            ':status'    => $status,
        ]);

        echo json_encode(['success' => true, 'message' => 'Category added successfully!', 'id' => $pdo->lastInsertId()]);
        break;

    // ── UPDATE existing category ────────────────────────────
    case 'update':
        $id        = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $name      = trim($_POST['name'] ?? '');
        $parent_id = filter_input(INPUT_POST, 'parent_id', FILTER_VALIDATE_INT) ?: null;
        $status    = in_array($_POST['status'] ?? '1', ['0','1']) ? (int)$_POST['status'] : 1;

        if (!$id)       { echo json_encode(['success' => false, 'message' => 'Invalid ID.']); break; }
        if (empty($name)) { echo json_encode(['success' => false, 'message' => 'Name is required.']); break; }

        // Verify exists
        $ex = $pdo->prepare("SELECT id, image FROM categories WHERE id = :id LIMIT 1");
        $ex->execute([':id' => $id]);
        $existing = $ex->fetch();
        if (!$existing) { echo json_encode(['success' => false, 'message' => 'Category not found.']); break; }

        // Check duplicate name (exclude self)
        $chk = $pdo->prepare("SELECT id FROM categories WHERE name = :name AND id != :id LIMIT 1");
        $chk->execute([':name' => $name, ':id' => $id]);
        if ($chk->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Another category with this name exists.']);
            break;
        }

        // Handle new image
        $imageName = $existing['image']; // keep old by default
        if (!empty($_FILES['image']['tmp_name'])) {
            $upload = uploadImage($_FILES['image'], '../uploads/categories/');
            if (!$upload['success']) {
                echo json_encode(['success' => false, 'message' => $upload['message']]);
                break;
            }
            // Delete old image file
            if ($imageName && file_exists('../uploads/categories/' . $imageName)) {
                @unlink('../uploads/categories/' . $imageName);
            }
            $imageName = $upload['filename'];
        }

        $stmt = $pdo->prepare("
            UPDATE categories SET name = :name, image = :image, parent_id = :parent_id, status = :status
            WHERE id = :id
        ");
        $stmt->execute([
            ':name'      => $name,
            ':image'     => $imageName,
            ':parent_id' => $parent_id,
            ':status'    => $status,
            ':id'        => $id,
        ]);

        echo json_encode(['success' => true, 'message' => 'Category updated successfully!']);
        break;

    // ── DELETE category ─────────────────────────────────────
    case 'delete':
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (!$id) { echo json_encode(['success' => false, 'message' => 'Invalid ID.']); break; }

        // Get image before delete
        $ex = $pdo->prepare("SELECT image FROM categories WHERE id = :id LIMIT 1");
        $ex->execute([':id' => $id]);
        $row = $ex->fetch();

        if (!$row) { echo json_encode(['success' => false, 'message' => 'Category not found.']); break; }

        $del = $pdo->prepare("DELETE FROM categories WHERE id = :id");
        $del->execute([':id' => $id]);

        // Remove image file
        if ($row['image'] && file_exists('../uploads/categories/' . $row['image'])) {
            @unlink('../uploads/categories/' . $row['image']);
        }

        echo json_encode(['success' => true, 'message' => 'Category deleted successfully!']);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Unknown action.']);
}
