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
    setFlash('danger', 'Your session expired. Please submit your changes again.');
    header('Location: ' . $returnUrl);
    exit;
}

$ticketId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$ticketId) {
    setFlash('danger', 'Invalid ticket ID.');
    header('Location: ' . $returnUrl);
    exit;
}

$result = validateTicketInput($_POST, true);

if ($result['errors'] !== []) {
    $old = $result['data'];
    $old['id'] = (string) $ticketId;
    setFormFeedback('edit', $result['errors'], $old);
    header('Location: ' . $returnUrl);
    exit;
}

try {
    $pdo = getDbConnection();

    $checkStmt = $pdo->prepare('SELECT id FROM tickets WHERE id = :id');
    $checkStmt->execute([':id' => $ticketId]);
    if (!$checkStmt->fetch()) {
        setFlash('danger', sprintf('Ticket #%d was not found.', $ticketId));
        header('Location: ' . $returnUrl);
        exit;
    }

    $stmt = $pdo->prepare(
        'UPDATE tickets SET subject = :subject, category = :category, description = :description, status = :status WHERE id = :id'
    );
    $stmt->execute([
        ':subject' => $result['data']['subject'],
        ':category' => $result['data']['category'],
        ':description' => $result['data']['description'],
        ':status' => $result['data']['status'],
        ':id' => $ticketId,
    ]);

    setFlash('success', sprintf('Ticket #%d has been updated.', $ticketId));
} catch (PDOException) {
    $old = $result['data'];
    $old['id'] = (string) $ticketId;
    setFormFeedback('edit', ['form' => 'Could not update the ticket in the database. Please try again.'], $old);
}

header('Location: ' . $returnUrl);
exit;
