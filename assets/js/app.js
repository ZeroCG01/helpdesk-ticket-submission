document.addEventListener('DOMContentLoaded', () => {
  const srStatus = document.getElementById('sr-status');
  const loadingBar = document.getElementById('tableLoadingBar');

  const announce = (msg) => {
    if (!srStatus) return;
    srStatus.textContent = '';
    requestAnimationFrame(() => { srStatus.textContent = msg; });
  };

  const showLoading = () => {
    if (loadingBar) loadingBar.hidden = false;
    announce('Loading tickets');
  };

  const setFieldError = (field, message) => {
    const errorEl = document.getElementById(field.getAttribute('aria-describedby'));
    field.classList.toggle('is-invalid', Boolean(message));
    field.setAttribute('aria-invalid', message ? 'true' : 'false');
    if (errorEl) errorEl.textContent = message;
  };

  document.querySelectorAll('form[data-validate-ticket]').forEach((form) => {
    const fields = [...form.querySelectorAll('[required]')];

    fields.forEach((field) => {
      field.addEventListener('input', () => {
        if (field.value.trim() !== '') setFieldError(field, '');
      });
    });

    form.addEventListener('submit', (event) => {
      let firstInvalid = null;

      fields.forEach((field) => {
        const value = field.value.trim();
        const label = field.dataset.label || 'Field';
        let message = '';

        if (value === '') {
          message = `${label} is required.`;
        } else if (field.maxLength > 0 && value.length > field.maxLength) {
          message = `${label} must be ${field.maxLength} characters or fewer.`;
        }

        setFieldError(field, message);
        if (message && !firstInvalid) firstInvalid = field;
      });

      if (firstInvalid) {
        event.preventDefault();
        firstInvalid.focus();
        announce('Please complete all required ticket fields.');
        return;
      }

      const btn = form.querySelector('button[type="submit"]');
      if (btn) {
        btn.disabled = true;
        btn.textContent = btn.dataset.submittingLabel || 'Saving...';
      }
      showLoading();
    });
  });

  document.getElementById('deleteTicketForm')?.addEventListener('submit', (e) => {
    const btn = e.currentTarget.querySelector('button[type="submit"]');
    if (btn) {
      btn.disabled = true;
      btn.textContent = btn.dataset.submittingLabel || 'Deleting...';
    }
    showLoading();
  });

  document.getElementById('ticketSearchForm')?.addEventListener('submit', showLoading);
  document.querySelectorAll('[data-loading-trigger]').forEach((el) => el.addEventListener('click', showLoading));

  const createModal = document.getElementById('createTicketModal');
  createModal?.addEventListener('shown.bs.modal', () => document.getElementById('createSubject')?.focus());

  const editModal = document.getElementById('editTicketModal');
  const editForm = document.getElementById('editTicketForm');

  function fillEditModal(data) {
    editForm.querySelectorAll('[required]').forEach((f) => setFieldError(f, ''));
    editForm.querySelector('.gfc-alert-danger')?.classList.add('d-none');
    document.getElementById('editTicketId').value = data.id || '';
    document.getElementById('editTicketHeadingId').textContent = data.id ? `#${data.id}` : '';
    document.getElementById('editSubject').value = data.subject || '';
    document.getElementById('editCategory').value = data.category || 'Hardware';
    document.getElementById('editStatus').value = data.status || 'Open';
    document.getElementById('editDescription').value = data.description || '';
  }

  editModal?.addEventListener('show.bs.modal', (e) => {
    if (e.relatedTarget?.dataset.id) fillEditModal(e.relatedTarget.dataset);
  });
  editModal?.addEventListener('shown.bs.modal', () => document.getElementById('editSubject')?.focus());

  let viewedTicket = null;
  const viewModal = document.getElementById('viewTicketModal');
  viewModal?.addEventListener('show.bs.modal', (e) => {
    if (!e.relatedTarget) return;
    viewedTicket = { ...e.relatedTarget.dataset };
    document.getElementById('viewTicketId').textContent = `#${viewedTicket.id}`;
    document.getElementById('viewTicketSubject').textContent = viewedTicket.subject || '';
    document.getElementById('viewTicketCategory').textContent = viewedTicket.category || '';
    document.getElementById('viewTicketCreated').textContent = viewedTicket.created || '';
    document.getElementById('viewTicketDescription').textContent = viewedTicket.description || '';

    const statusClass = viewedTicket.status === 'In Progress' ? 'status-progress'
      : (viewedTicket.status === 'Closed' ? 'status-closed' : 'status-open');
    document.getElementById('viewTicketStatusBadge').className = `gfc-status-badge ${statusClass}`;
    document.getElementById('viewTicketStatusText').textContent = viewedTicket.status || 'Open';
  });

  document.getElementById('viewToEditBtn')?.addEventListener('click', () => {
    if (!viewedTicket) return;
    viewModal.addEventListener('hidden.bs.modal', () => {
      fillEditModal(viewedTicket);
      bootstrap.Modal.getOrCreateInstance(editModal).show();
    }, { once: true });
    bootstrap.Modal.getOrCreateInstance(viewModal).hide();
  });

  document.getElementById('deleteTicketModal')?.addEventListener('show.bs.modal', (e) => {
    if (!e.relatedTarget) return;
    document.getElementById('deleteTicketId').value = e.relatedTarget.dataset.id || '';
    document.getElementById('deleteTicketNumber').textContent = `#${e.relatedTarget.dataset.id}`;
    document.getElementById('deleteTicketSubject').textContent = e.relatedTarget.dataset.subject || '';
  });

  const autoOpenId = document.body.dataset.autoOpenModal;
  if (autoOpenId && typeof bootstrap !== 'undefined') {
    const el = document.getElementById(autoOpenId);
    if (el) bootstrap.Modal.getOrCreateInstance(el).show();
  }
});
