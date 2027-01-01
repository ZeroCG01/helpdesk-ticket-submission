<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
    setFlash('danger', 'Your session expired. Please submit the ticket again.');
    header('Location: ../index.php');
    exit;
}

$result = validateTicketInput($_POST, false);

if ($result['errors'] !== []) {
    setFormFeedback('create', $result['errors'], $result['data']);
    header('Location: ../index.php');
    exit;
}

try {
    $pdo = getDbConnection();
    // Business rule: every new ticket starts with status Open and uses MySQL AUTO_INCREMENT + CURRENT_TIMESTAMP.
    $stmt = $pdo->prepare(
        'INSERT INTO tickets (subject, category, description, status) VALUES (:subject, :category, :description, :status)'
    );
    $stmt->execute([
        ':subject' => $result['data']['subject'],
        ':category' => $result['data']['category'],
        ':description' => $result['data']['description'],
        ':status' => 'Open',
    ]);

    $newId = (int) $pdo->lastInsertId();
    setFlash('success', sprintf('Ticket #%d has been created with status Open.', $newId));
} catch (PDOException) {
    setFormFeedback('create', ['form' => 'Could not save the ticket to the database. Please try again.'], $result['data']);
}

header('Location: ../index.php');
exit;
