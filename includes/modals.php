<?php

declare(strict_types=1);
?>
<div class="modal fade" id="createTicketModal" tabindex="-1" aria-labelledby="createTicketLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content gfc-modal">
      <div class="modal-header gfc-modal-header">
        <h2 class="modal-title fs-5" id="createTicketLabel">Submit New Ticket</h2>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close dialog"></button>
      </div>
      <form method="POST" action="actions/create.php" id="createTicketForm" data-validate-ticket novalidate>
        <div class="modal-body p-4">
          <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

          <div class="alert gfc-alert-danger <?= empty($createFeedback['errors']['form']) ? 'd-none' : '' ?>" role="alert">
            <?= e((string) ($createFeedback['errors']['form'] ?? '')) ?>
          </div>

          <p class="gfc-muted small mb-3">New tickets are assigned status <strong>Open</strong> automatically.</p>

          <div class="mb-3">
            <label for="createSubject" class="form-label fw-semibold">Subject <span class="text-danger" aria-hidden="true">*</span></label>
            <input type="text" id="createSubject" name="subject" maxlength="255" required data-label="Subject"
              class="form-control gfc-input <?= !empty($createFeedback['errors']['subject']) ? 'is-invalid' : '' ?>"
              placeholder="Brief summary of the issue"
              value="<?= e((string) ($createFeedback['old']['subject'] ?? '')) ?>"
              aria-describedby="createSubjectError"
              aria-invalid="<?= !empty($createFeedback['errors']['subject']) ? 'true' : 'false' ?>">
            <div id="createSubjectError" class="invalid-feedback" role="alert"><?= e((string) ($createFeedback['errors']['subject'] ?? '')) ?></div>
          </div>

          <div class="mb-3">
            <label for="createCategory" class="form-label fw-semibold">Category <span class="text-danger" aria-hidden="true">*</span></label>
            <select id="createCategory" name="category" required data-label="Category"
              class="form-select gfc-input <?= !empty($createFeedback['errors']['category']) ? 'is-invalid' : '' ?>"
              aria-describedby="createCategoryError"
              aria-invalid="<?= !empty($createFeedback['errors']['category']) ? 'true' : 'false' ?>">
              <option value="">Select a category</option>
              <?php foreach (TICKET_CATEGORIES as $cat): ?>
                <option value="<?= e($cat) ?>" <?= ($createFeedback['old']['category'] ?? '') === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
              <?php endforeach; ?>
            </select>
            <div id="createCategoryError" class="invalid-feedback" role="alert"><?= e((string) ($createFeedback['errors']['category'] ?? '')) ?></div>
          </div>

          <div class="mb-0">
            <label for="createDescription" class="form-label fw-semibold">Description <span class="text-danger" aria-hidden="true">*</span></label>
            <textarea id="createDescription" name="description" rows="4" required data-label="Description"
              class="form-control gfc-input <?= !empty($createFeedback['errors']['description']) ? 'is-invalid' : '' ?>"
              placeholder="Describe what happened, where it occurred, and any error message."
              aria-describedby="createDescriptionError"
              aria-invalid="<?= !empty($createFeedback['errors']['description']) ? 'true' : 'false' ?>"><?= e((string) ($createFeedback['old']['description'] ?? '')) ?></textarea>
            <div id="createDescriptionError" class="invalid-feedback" role="alert"><?= e((string) ($createFeedback['errors']['description'] ?? '')) ?></div>
          </div>
        </div>
        <div class="modal-footer gfc-modal-footer gap-2">
          <button type="button" class="btn gfc-btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn gfc-btn-primary" data-submitting-label="Submitting...">Submit Ticket</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="editTicketModal" tabindex="-1" aria-labelledby="editTicketLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content gfc-modal">
      <div class="modal-header gfc-modal-header">
        <h2 class="modal-title fs-5" id="editTicketLabel">
          Edit Ticket <span id="editTicketHeadingId"><?= !empty($editFeedback['old']['id']) ? '#' . e((string) $editFeedback['old']['id']) : '' ?></span>
        </h2>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close dialog"></button>
      </div>
      <form method="POST" action="actions/update.php" id="editTicketForm" data-validate-ticket novalidate>
        <div class="modal-body p-4">
          <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
          <input type="hidden" name="id" id="editTicketId" value="<?= e((string) ($editFeedback['old']['id'] ?? '')) ?>">
          <input type="hidden" name="return_search" value="<?= e($search) ?>">
          <input type="hidden" name="return_status" value="<?= e($statusFilter) ?>">
          <input type="hidden" name="return_page" value="<?= $page ?>">

          <div class="alert gfc-alert-danger <?= empty($editFeedback['errors']['form']) ? 'd-none' : '' ?>" role="alert">
            <?= e((string) ($editFeedback['errors']['form'] ?? '')) ?>
          </div>

          <div class="mb-3">
            <label for="editSubject" class="form-label fw-semibold">Subject <span class="text-danger" aria-hidden="true">*</span></label>
            <input type="text" id="editSubject" name="subject" maxlength="255" required data-label="Subject"
              class="form-control gfc-input <?= !empty($editFeedback['errors']['subject']) ? 'is-invalid' : '' ?>"
              value="<?= e((string) ($editFeedback['old']['subject'] ?? '')) ?>"
              aria-describedby="editSubjectError"
              aria-invalid="<?= !empty($editFeedback['errors']['subject']) ? 'true' : 'false' ?>">
            <div id="editSubjectError" class="invalid-feedback" role="alert"><?= e((string) ($editFeedback['errors']['subject'] ?? '')) ?></div>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-12 col-sm-6">
              <label for="editCategory" class="form-label fw-semibold">Category <span class="text-danger" aria-hidden="true">*</span></label>
              <select id="editCategory" name="category" required data-label="Category"
                class="form-select gfc-input <?= !empty($editFeedback['errors']['category']) ? 'is-invalid' : '' ?>"
                aria-describedby="editCategoryError"
                aria-invalid="<?= !empty($editFeedback['errors']['category']) ? 'true' : 'false' ?>">
                <?php foreach (TICKET_CATEGORIES as $cat): ?>
                  <option value="<?= e($cat) ?>" <?= ($editFeedback['old']['category'] ?? '') === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
                <?php endforeach; ?>
              </select>
              <div id="editCategoryError" class="invalid-feedback" role="alert"><?= e((string) ($editFeedback['errors']['category'] ?? '')) ?></div>
            </div>

            <div class="col-12 col-sm-6">
              <label for="editStatus" class="form-label fw-semibold">Status <span class="text-danger" aria-hidden="true">*</span></label>
              <select id="editStatus" name="status" required data-label="Status"
                class="form-select gfc-input <?= !empty($editFeedback['errors']['status']) ? 'is-invalid' : '' ?>"
                aria-describedby="editStatusError"
                aria-invalid="<?= !empty($editFeedback['errors']['status']) ? 'true' : 'false' ?>">
                <?php foreach (TICKET_STATUSES as $st): ?>
                  <option value="<?= e($st) ?>" <?= ($editFeedback['old']['status'] ?? '') === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                <?php endforeach; ?>
              </select>
              <div id="editStatusError" class="invalid-feedback" role="alert"><?= e((string) ($editFeedback['errors']['status'] ?? '')) ?></div>
            </div>
          </div>

          <div class="mb-0">
            <label for="editDescription" class="form-label fw-semibold">Description <span class="text-danger" aria-hidden="true">*</span></label>
            <textarea id="editDescription" name="description" rows="4" required data-label="Description"
              class="form-control gfc-input <?= !empty($editFeedback['errors']['description']) ? 'is-invalid' : '' ?>"
              aria-describedby="editDescriptionError"
              aria-invalid="<?= !empty($editFeedback['errors']['description']) ? 'true' : 'false' ?>"><?= e((string) ($editFeedback['old']['description'] ?? '')) ?></textarea>
            <div id="editDescriptionError" class="invalid-feedback" role="alert"><?= e((string) ($editFeedback['errors']['description'] ?? '')) ?></div>
          </div>
        </div>
        <div class="modal-footer gfc-modal-footer gap-2">
          <button type="button" class="btn gfc-btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn gfc-btn-primary" data-submitting-label="Saving...">Save Changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="viewTicketModal" tabindex="-1" aria-labelledby="viewTicketLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content gfc-modal">
      <div class="modal-header gfc-modal-header">
        <h2 class="modal-title fs-5" id="viewTicketLabel">Ticket <span id="viewTicketId"></span></h2>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close dialog"></button>
      </div>
      <div class="modal-body p-4">
        <h3 id="viewTicketSubject" class="gfc-detail-subject mb-3"></h3>
        <dl class="gfc-detail-meta mb-3">
          <div>
            <dt>Category</dt>
            <dd><span id="viewTicketCategory" class="gfc-category-tag"></span></dd>
          </div>
          <div>
            <dt>Status</dt>
            <dd>
              <span id="viewTicketStatusBadge" class="gfc-status-badge status-open">
                <span class="gfc-status-mark" aria-hidden="true"></span>
                <span id="viewTicketStatusText"></span>
              </span>
            </dd>
          </div>
          <div>
            <dt>Created Date</dt>
            <dd id="viewTicketCreated"></dd>
          </div>
        </dl>
        <h4 class="gfc-detail-label mb-1">Description</h4>
        <p id="viewTicketDescription" class="gfc-detail-desc mb-0"></p>
      </div>
      <div class="modal-footer gfc-modal-footer gap-2">
        <button type="button" class="btn gfc-btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn gfc-btn-primary" id="viewToEditBtn">Edit Ticket</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="deleteTicketModal" tabindex="-1" aria-labelledby="deleteTicketLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content gfc-modal">
      <div class="modal-header gfc-modal-header">
        <h2 class="modal-title fs-5" id="deleteTicketLabel">Delete Ticket</h2>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close dialog"></button>
      </div>
      <form method="POST" action="actions/delete.php" id="deleteTicketForm">
        <div class="modal-body p-4">
          <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
          <input type="hidden" name="id" id="deleteTicketId" value="">
          <input type="hidden" name="return_search" value="<?= e($search) ?>">
          <input type="hidden" name="return_status" value="<?= e($statusFilter) ?>">
          <input type="hidden" name="return_page" value="<?= $page ?>">

          <p class="mb-2">Are you sure you want to delete ticket <strong id="deleteTicketNumber"></strong>?</p>
          <p class="gfc-delete-subject mb-2" id="deleteTicketSubject"></p>
          <p class="gfc-muted small mb-0">This action permanently removes the ticket from the database.</p>
        </div>
        <div class="modal-footer gfc-modal-footer gap-2">
          <button type="button" class="btn gfc-btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn gfc-btn-danger" data-submitting-label="Deleting...">Delete Ticket</button>
        </div>
      </form>
    </div>
  </div>
</div>
