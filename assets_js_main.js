// main.js - currently minimal. Add front-end validation here if needed.
document.addEventListener('DOMContentLoaded', function () {
  const form = document.getElementById('feedbackForm');
  if (!form) return;

  form.addEventListener('submit', function (e) {

    // ---------------------------
    // FRONT-END VALIDATION
    // ---------------------------
    let valid = true;
    let errorMessages = [];

    // required text inputs
    form.querySelectorAll("[data-required='true']").forEach(input => {
      if (input.value.trim() === "") {
        valid = false;
        errorMessages.push(`${input.dataset.label || 'Field'} is required.`);
        input.classList.add("input-error");
      } else {
        input.classList.remove("input-error");
      }
    });

    // required radio groups
    form.querySelectorAll("[data-radio-group]").forEach(group => {
      const groupName = group.dataset.radioGroup;
      const checked = form.querySelector(`input[name="${groupName}"]:checked`);
      if (!checked) {
        valid = false;
        errorMessages.push(`${group.dataset.label || 'Question'} must be answered.`);
        group.classList.add("input-error");
      } else {
        group.classList.remove("input-error");
      }
    });

    // if not valid -> stop submit
    if (!valid) {
      e.preventDefault();
      alert(errorMessages.join("\n"));
      return; 
    }

    // ---------------------------
    // ORIGINAL BEHAVIOR (untouched)
    // ---------------------------
    const btn = form.querySelector('button[type="submit"]');
    if (btn) {
      btn.disabled = true;
      btn.textContent = 'Submitting...';
    }
  });
});
