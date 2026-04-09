<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('admin/dashboard.php');
}

$id = (int) ($_POST['id'] ?? 0);
if ($id > 0) {
    $stmt = db()->prepare('SELECT image FROM products WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if ($row) {
        try {
            $del = db()->prepare('DELETE FROM products WHERE id = ?');
            $del->execute([$id]);
            $fn = basename((string) $row['image']);
            if ($fn !== '' && is_file(UPLOAD_DIR_FS . DIRECTORY_SEPARATOR . $fn)) {
                @unlink(UPLOAD_DIR_FS . DIRECTORY_SEPARATOR . $fn);
            }
            set_flash('success', 'Product deleted.');
        } catch (PDOException $e) {
            $sqlState = $e->errorInfo[0] ?? '';
            if ($sqlState === '23000') {
                set_flash('error', 'Cannot delete: this product appears on past orders.');
            } else {
                set_flash('error', 'Could not delete product.');
            }
        }
    }
}
redirect('admin/dashboard.php');
