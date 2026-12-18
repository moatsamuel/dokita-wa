/**
 * dokita wa — Minimal UI Helpers (<40 lines)
 * Flowbite handles all modals, drawers, dropdowns, and tabs via data-* attributes.
 */

document.addEventListener('DOMContentLoaded', () => {
  // 1. Bind record IDs to shared Flowbite modal hidden inputs
  // Usage on trigger button: data-record-id="12" data-target-input="#cancel-appointment-id"
  document.querySelectorAll('[data-record-id][data-target-input]').forEach((trigger) => {
    trigger.addEventListener('click', () => {
      const targetInput = document.querySelector(trigger.dataset.targetInput);
      if (targetInput) {
        targetInput.value = trigger.dataset.recordId;
      }
    });
  });

  // 2. Display selected filename for custom file upload dropzones
  // Usage on <input type="file" data-filename-target="#selected-file-label">
  document.querySelectorAll('input[type="file"][data-filename-target]').forEach((input) => {
    input.addEventListener('change', () => {
      const label = document.querySelector(input.dataset.filenameTarget);
      if (label && input.files.length > 0) {
        label.textContent = input.files[0].name;
      }
    });
  });
});
