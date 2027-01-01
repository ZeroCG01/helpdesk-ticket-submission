<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const TICKET_CATEGORIES = ['Hardware', 'Software', 'Network', 'Others'];
const TICKET_STATUSES = ['Open', 'In Progress', 'Closed'];
const TICKETS_PER_PAGE = 8;
const MAX_SUBJECT_LENGTH = 255;

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function getCsrfToken(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrfToken(?string $token): bool
{
    return is_string($token)
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function pullFlash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return is_array($flash) ? $flash : null;
}

function setFormFeedback(string $formKey, array $errors, array $old): void
{
    $_SESSION['form_feedback'][$formKey] = ['errors' => $errors, 'old' => $old];
}

function pullFormFeedback(string $formKey): array
{
    $feedback = $_SESSION['form_feedback'][$formKey] ?? ['errors' => [], 'old' => []];
    unset($_SESSION['form_feedback'][$formKey]);
    return $feedback;
}

// Server-side validation ensures direct POST requests cannot bypass browser checks.
function validateTicketInput(array $input, bool $requireStatus = false): array
{
    $data = [
        'subject' => trim((string) ($input['subject'] ?? '')),
        'category' => trim((string) ($input['category'] ?? '')),
        'description' => trim((string) ($input['description'] ?? '')),
        'status' => $requireStatus ? trim((string) ($input['status'] ?? '')) : 'Open',
    ];

    $errors = [];

    if ($data['subject'] === '') {
        $errors['subject'] = 'Subject is required.';
    } elseif (mb_strlen($data['subject']) > MAX_SUBJECT_LENGTH) {
        $errors['subject'] = 'Subject must be 255 characters or fewer.';
    }

    if (!in_array($data['category'], TICKET_CATEGORIES, true)) {
        $errors['category'] = 'Please select a valid category.';
    }

    if ($data['description'] === '') {
        $errors['description'] = 'Description is required.';
    }

    if ($requireStatus && !in_array($data['status'], TICKET_STATUSES, true)) {
        $errors['status'] = 'Please select a valid status.';
    }

    return ['errors' => $errors, 'data' => $data];
}

function getStatusClass(string $status): string
{
    return match ($status) {
        'In Progress' => 'status-progress',
        'Closed' => 'status-closed',
        default => 'status-open',
    };
}

function formatTicketDate(string $datetime): string
{
    try {
        return (new DateTimeImmutable($datetime))->format('d M Y, H:i');
    } catch (Exception) {
        return $datetime;
    }
}

function buildReturnUrl(string $base, array $params): string
{
    $filtered = array_filter(
        $params,
        static fn($v, $k): bool => $v !== null && $v !== '' && !($k === 'page' && (int) $v <= 1),
        ARRAY_FILTER_USE_BOTH
    );

    return $filtered === [] ? $base : $base . '?' . http_build_query($filtered);
}
