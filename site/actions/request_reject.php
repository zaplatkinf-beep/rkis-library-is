<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

$admin = requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf($_POST['csrf_token'] ?? null)) {
    header('Location: /admin.php');
    exit;
}

$requestId = (int)($_POST['request_id'] ?? 0);
if ($requestId > 0) {
    $stmt = db()->prepare(
        "UPDATE loan_requests
         SET status = 'rejected', processed_at = NOW(), processed_by = :adm
         WHERE id = :rid AND status = 'pending'"
    );
    $stmt->execute([':adm' => (int)$admin['id'], ':rid' => $requestId]);
    setFlash('success', 'Заявка читателя отклонена.');
}

header('Location: /admin.php');
exit;
