<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/helpers.php';

$returnUrl = buildReturnUrl('../index.php', [
    'search' => trim((string) ($_POST['return_search'] ?? '')),
    'status' => trim((string) ($_POST['return_status'] ?? '')),
    'page' => (int) ($_POST['return_page'] ?? 1),
]);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
    setFlash('danger', 'Your session expired. Please confirm the deletion again.');
    header('Location: ' . $returnUrl);
    exit;
}

$ticketId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$ticketId) {
    setFlash('danger', 'Invalid ticket ID.');
    header('Location: ' . $returnUrl);
    exit;
}

try {
    $pdo = getDbConnection();
    $stmt = $pdo->prepare('DELETE FROM tickets WHERE id = :id');
    $stmt->execute([':id' => $ticketId]);

    if ($stmt->rowCount() > 0) {
        setFlash('success', sprintf('Ticket #%d has been deleted.', $ticketId));
    } else {
        setFlash('danger', sprintf('Ticket #%d was already removed or not found.', $ticketId));
    }
} catch (PDOException) {
    setFlash('danger', 'Could not delete the ticket due to a database error. Please try again.');
}

header('Location: ' . $returnUrl);
exit;
