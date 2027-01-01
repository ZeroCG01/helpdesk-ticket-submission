<?php

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/helpers.php';

$search = trim((string) ($_GET['search'] ?? ''));
$statusFilter = trim((string) ($_GET['status'] ?? ''));
if (!in_array($statusFilter, TICKET_STATUSES, true)) {
    $statusFilter = '';
}

$page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 1;
$csrfToken = getCsrfToken();
$flash = pullFlash();
$createFeedback = pullFormFeedback('create');
$editFeedback = pullFormFeedback('edit');

$dbError = null;
$tickets = [];
$totalAllTickets = 0;
$filteredTotal = 0;
$totalPages = 1;
$statusCounts = ['Open' => 0, 'In Progress' => 0, 'Closed' => 0];

try {
    $pdo = getDbConnection();

    foreach ($pdo->query('SELECT status, COUNT(*) AS total FROM tickets GROUP BY status')->fetchAll() as $row) {
        $name = (string) $row['status'];
        $count = (int) $row['total'];
        if (array_key_exists($name, $statusCounts)) {
            $statusCounts[$name] = $count;
        }
        $totalAllTickets += $count;
    }

    $where = [];
    $params = [];
    if ($search !== '') {
        $where[] = 'subject LIKE :search';
        $params[':search'] = '%' . $search . '%';
    }
    if ($statusFilter !== '') {
        $where[] = 'status = :status';
        $params[':status'] = $statusFilter;
    }
    $whereSql = $where !== [] ? 'WHERE ' . implode(' AND ', $where) : '';

    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM tickets {$whereSql}");
    $countStmt->execute($params);
    $filteredTotal = (int) $countStmt->fetchColumn();

    $totalPages = max(1, (int) ceil($filteredTotal / TICKETS_PER_PAGE));
    $page = min($page, $totalPages);
    $offset = ($page - 1) * TICKETS_PER_PAGE;

    $listStmt = $pdo->prepare(
        "SELECT id, subject, category, description, status, created_at
         FROM tickets {$whereSql}
         ORDER BY id DESC LIMIT :limit OFFSET :offset"
    );
    foreach ($params as $key => $val) {
        $listStmt->bindValue($key, $val, PDO::PARAM_STR);
    }
    $listStmt->bindValue(':limit', TICKETS_PER_PAGE, PDO::PARAM_INT);
    $listStmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $listStmt->execute();
    $tickets = $listStmt->fetchAll();
} catch (PDOException) {
    $dbError = 'Unable to connect to the MySQL helpdesk database. Start MySQL, verify config/database.php, and import database/helpdesk.sql, then retry.';
}

$hasActiveFilters = $search !== '' || $statusFilter !== '';
$startItem = $filteredTotal > 0 ? (($page - 1) * TICKETS_PER_PAGE) + 1 : 0;
$endItem = $filteredTotal > 0 ? min($filteredTotal, $page * TICKETS_PER_PAGE) : 0;

$autoOpenModal = $createFeedback['errors'] !== []
    ? 'createTicketModal'
    : ($editFeedback['errors'] !== [] ? 'editTicketModal' : '');

$filterTabs = [
    '' => ['label' => 'All', 'count' => $totalAllTickets],
    'Open' => ['label' => 'Open', 'count' => $statusCounts['Open']],
    'In Progress' => ['label' => 'In Progress', 'count' => $statusCounts['In Progress']],
    'Closed' => ['label' => 'Closed', 'count' => $statusCounts['Closed']],
];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Helpdesk Tickets | GF Culinary</title>
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='6' fill='%234E3B28'/%3E%3Crect x='0' y='28' width='32' height='4' fill='%23D4AF5A'/%3E%3Ctext x='16' y='21' text-anchor='middle' font-family='Georgia,serif' font-size='17' font-weight='700' fill='%23FFFFFF'%3EG%3C/text%3E%3C/svg%3E">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lora:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100" data-auto-open-modal="<?= e($autoOpenModal) ?>">
  <a href="#main-content" class="skip-link">Skip to main content</a>

  <header class="gfc-header py-3">
    <div class="container d-flex align-items-center justify-content-between gap-3">
      <a href="index.php" class="gfc-brand d-inline-flex align-items-center gap-3 text-decoration-none" aria-label="GF Culinary Helpdesk Home">
        <span class="gfc-brand-name">GF CULINARY</span>
        <span class="gfc-brand-divider" aria-hidden="true"></span>
        <span class="gfc-brand-sub">Helpdesk</span>
      </a>
      <nav aria-label="Primary actions">
        <button type="button" class="btn gfc-btn-primary d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#createTicketModal" <?= $dbError !== null ? 'disabled' : '' ?>>
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
            <path d="M8 3V13M3 8H13" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
          </svg>
          <span>Submit Ticket</span>
        </button>
      </nav>
    </div>
  </header>

  <main id="main-content" class="flex-grow-1 py-4 py-md-5" tabindex="-1">
    <div class="container">
      <section class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4" aria-labelledby="page-title">
        <div class="flex-grow-1 min-w-0">
          <h1 id="page-title" class="gfc-title mb-1">Helpdesk Tickets</h1>
          <p class="gfc-muted mb-0">Submit workplace support requests and track open issues across GF Culinary teams.</p>
        </div>

        <?php if ($dbError === null): ?>
          <dl class="gfc-summary-strip mb-0" aria-label="Ticket summary counts">
            <div class="gfc-summary-total">
              <dt>Total Tickets</dt>
              <dd><?= $totalAllTickets ?></dd>
            </div>
            <div><dt>Open</dt><dd><?= $statusCounts['Open'] ?></dd></div>
            <div><dt>In Progress</dt><dd><?= $statusCounts['In Progress'] ?></dd></div>
            <div><dt>Closed</dt><dd><?= $statusCounts['Closed'] ?></dd></div>
          </dl>
        <?php endif; ?>
      </section>

      <div id="sr-status" class="visually-hidden" aria-live="polite" aria-atomic="true"></div>

      <?php if ($flash !== null): ?>
        <div class="alert gfc-alert-<?= e($flash['type']) ?> alert-dismissible fade show mb-3" role="status">
          <span><?= e((string) $flash['message']) ?></span>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Dismiss notification"></button>
        </div>
      <?php endif; ?>

      <?php if ($dbError !== null): ?>
        <section class="gfc-workbench text-center p-5" role="alert" aria-labelledby="db-error-title">
          <h2 id="db-error-title" class="gfc-state-title mb-2">Database connection failed</h2>
          <p class="gfc-muted mx-auto mb-4" style="max-width: 32rem;"><?= e($dbError) ?></p>
          <a href="index.php" class="btn gfc-btn-primary">Retry Connection</a>
        </section>
      <?php else: ?>
        <section class="gfc-workbench" aria-label="Ticket queue">
          <div class="gfc-toolbar d-flex flex-wrap align-items-center justify-content-between gap-3 p-3 px-md-4">
            <form method="GET" action="index.php" class="gfc-search-form" id="ticketSearchForm" role="search">
              <input type="hidden" name="status" value="<?= e($statusFilter) ?>">
              <div class="gfc-search-group d-flex gap-2">
                <label for="searchInput" class="visually-hidden">Search tickets by subject</label>
                <input type="search" id="searchInput" name="search" class="form-control gfc-input" value="<?= e($search) ?>" placeholder="Search by ticket subject" autocomplete="off">
                <button type="submit" class="btn gfc-btn-secondary d-inline-flex align-items-center justify-content-center gap-2 flex-shrink-0">
                  <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                    <circle cx="7" cy="7" r="4.75" stroke="currentColor" stroke-width="1.75"/>
                    <path d="M10.75 10.75L14 14" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>
                  </svg>
                  <span>Search</span>
                </button>
              </div>
            </form>

            <nav class="gfc-status-filters d-flex flex-wrap gap-2" aria-label="Filter tickets by status">
              <?php foreach ($filterTabs as $value => $tab):
                  $isActive = $statusFilter === $value;
                  $filterUrl = buildReturnUrl('index.php', ['search' => $search, 'status' => $value, 'page' => 1]);
              ?>
                <a href="<?= e($filterUrl) ?>" class="gfc-filter-tab <?= $isActive ? 'is-active' : '' ?>" <?= $isActive ? 'aria-current="page"' : '' ?> data-loading-trigger>
                  <span><?= e($tab['label']) ?></span>
                  <span class="gfc-filter-count"><?= $tab['count'] ?></span>
                </a>
              <?php endforeach; ?>
            </nav>
          </div>

          <div class="gfc-results-bar d-flex flex-wrap align-items-center justify-content-between gap-2 px-3 px-md-4 py-2">
            <p class="gfc-muted small mb-0">
              <?php if ($hasActiveFilters): ?>
                Showing <strong class="gfc-ink"><?= $filteredTotal ?></strong> matching <?= $filteredTotal === 1 ? 'ticket' : 'tickets' ?> out of <strong class="gfc-ink"><?= $totalAllTickets ?></strong> total.
              <?php else: ?>
                Total tickets: <strong class="gfc-ink"><?= $totalAllTickets ?></strong>
              <?php endif; ?>
            </p>
            <?php if ($hasActiveFilters): ?>
              <a href="index.php" class="gfc-reset-link" data-loading-trigger>Reset Filters</a>
            <?php endif; ?>
          </div>

          <div id="tableLoadingBar" class="gfc-loading-bar align-items-center gap-2 px-3 px-md-4 py-2" role="status" aria-live="polite" hidden>
            <span class="spinner-border spinner-border-sm" aria-hidden="true"></span>
            <span>Loading tickets...</span>
          </div>

          <?php if ($tickets === []): ?>
            <div class="text-center p-5">
              <?php if ($hasActiveFilters):
                  $filterParts = [];
                  if ($search !== '') $filterParts[] = 'subject "' . $search . '"';
                  if ($statusFilter !== '') $filterParts[] = 'status ' . $statusFilter;
              ?>
                <h2 class="gfc-state-title mb-2">No matching tickets found</h2>
                <p class="gfc-muted mx-auto mb-4" style="max-width: 32rem;">No tickets match <?= e(implode(' and ', $filterParts)) ?>.</p>
                <a href="index.php" class="btn gfc-btn-secondary" data-loading-trigger>Reset Filters</a>
              <?php else: ?>
                <h2 class="gfc-state-title mb-2">No tickets submitted yet</h2>
                <p class="gfc-muted mx-auto mb-4" style="max-width: 32rem;">When employees report hardware, software, network, or workplace requests, they will appear here.</p>
                <button type="button" class="btn gfc-btn-primary" data-bs-toggle="modal" data-bs-target="#createTicketModal">Submit First Ticket</button>
              <?php endif; ?>
            </div>
          <?php else: ?>
            <table class="table gfc-table mb-0">
              <thead>
                <tr>
                  <th scope="col">Ticket ID</th>
                  <th scope="col">Subject</th>
                  <th scope="col">Category</th>
                  <th scope="col">Status</th>
                  <th scope="col">Created Date</th>
                  <th scope="col" class="text-lg-end">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($tickets as $ticket):
                    $id = (int) $ticket['id'];
                    $subject = (string) $ticket['subject'];
                    $category = (string) $ticket['category'];
                    $description = (string) $ticket['description'];
                    $status = (string) $ticket['status'];
                    $createdAt = (string) $ticket['created_at'];
                    $formattedDate = formatTicketDate($createdAt);
                ?>
                  <tr>
                    <td data-label="Ticket ID"><span class="gfc-ticket-id">#<?= $id ?></span></td>
                    <td data-label="Subject" class="col-subject">
                      <button type="button" class="gfc-subject-btn" data-bs-toggle="modal" data-bs-target="#viewTicketModal"
                        data-id="<?= $id ?>" data-subject="<?= e($subject) ?>" data-category="<?= e($category) ?>"
                        data-description="<?= e($description) ?>" data-status="<?= e($status) ?>" data-created="<?= e($formattedDate) ?>">
                        <?= e($subject) ?>
                      </button>
                    </td>
                    <td data-label="Category"><span class="gfc-category-tag"><?= e($category) ?></span></td>
                    <td data-label="Status">
                      <span class="gfc-status-badge <?= e(getStatusClass($status)) ?>">
                        <span class="gfc-status-mark" aria-hidden="true"></span>
                        <span><?= e($status) ?></span>
                      </span>
                    </td>
                    <td data-label="Created Date" class="gfc-date"><time datetime="<?= e($createdAt) ?>"><?= e($formattedDate) ?></time></td>
                    <td data-label="Action" class="col-action">
                      <div class="gfc-row-actions d-flex justify-content-lg-end gap-2">
                        <button type="button" class="btn gfc-action-edit" data-bs-toggle="modal" data-bs-target="#editTicketModal"
                          data-id="<?= $id ?>" data-subject="<?= e($subject) ?>" data-category="<?= e($category) ?>"
                          data-description="<?= e($description) ?>" data-status="<?= e($status) ?>">Edit</button>
                        <button type="button" class="btn gfc-action-delete" data-bs-toggle="modal" data-bs-target="#deleteTicketModal"
                          data-id="<?= $id ?>" data-subject="<?= e($subject) ?>">Delete</button>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>

            <div class="gfc-table-footer d-flex flex-wrap align-items-center justify-content-between gap-3 px-3 px-md-4 py-3">
              <p class="gfc-muted small mb-0">
                Showing <?= $startItem ?> to <?= $endItem ?> of <?= $filteredTotal ?> <?= $filteredTotal === 1 ? 'ticket' : 'tickets' ?>
              </p>

              <?php if ($totalPages > 1): ?>
                <nav aria-label="Ticket list pagination">
                  <ul class="pagination gfc-pagination mb-0 gap-1">
                    <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                      <?php if ($page > 1): ?>
                        <a class="page-link" href="<?= e(buildReturnUrl('index.php', ['search' => $search, 'status' => $statusFilter, 'page' => $page - 1])) ?>" data-loading-trigger>Previous</a>
                      <?php else: ?>
                        <span class="page-link" aria-disabled="true">Previous</span>
                      <?php endif; ?>
                    </li>
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                      <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                        <a class="page-link" href="<?= e(buildReturnUrl('index.php', ['search' => $search, 'status' => $statusFilter, 'page' => $i])) ?>" <?= $i === $page ? 'aria-current="page"' : '' ?> data-loading-trigger><?= $i ?></a>
                      </li>
                    <?php endfor; ?>
                    <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                      <?php if ($page < $totalPages): ?>
                        <a class="page-link" href="<?= e(buildReturnUrl('index.php', ['search' => $search, 'status' => $statusFilter, 'page' => $page + 1])) ?>" data-loading-trigger>Next</a>
                      <?php else: ?>
                        <span class="page-link" aria-disabled="true">Next</span>
                      <?php endif; ?>
                    </li>
                  </ul>
                </nav>
              <?php endif; ?>
            </div>
          <?php endif; ?>
        </section>
      <?php endif; ?>
    </div>
  </main>

  <footer class="gfc-footer py-3">
    <div class="container d-flex flex-wrap align-items-center justify-content-between gap-2 small gfc-muted">
      <span>GF Culinary Internal Helpdesk</span>
      <span>Default status for new tickets: Open</span>
    </div>
  </footer>

  <?php require __DIR__ . '/includes/modals.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous" defer></script>
  <script src="assets/js/app.js" defer></script>
</body>
</html>
