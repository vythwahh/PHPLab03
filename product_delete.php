<?php
require __DIR__ . '/lib/bootstrap.php';
require_role($pdo, 'admin');

if (!is_post()) {
    http_response_code(405);
    header('Allow: POST');
    exit('405 Method Not Allowed');
}
verify_csrf();

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false) {
    flash('error', 'Mã sản phẩm không hợp lệ.');
    redirect_to('index.php');
}

$stmt = $pdo->prepare('SELECT image FROM products WHERE id = ?');
$stmt->execute([$id]);
$product = $stmt->fetch();

$stmt = $pdo->prepare('DELETE FROM products WHERE id = ?');
$stmt->execute([$id]);

if ($stmt->rowCount() === 1) {
    delete_upload('products', $product['image'] ?? null);
    flash('success', "Đã xoá sản phẩm #$id.");
} else {
    flash('error', "Không tìm thấy sản phẩm #$id.");
}
redirect_to('index.php');