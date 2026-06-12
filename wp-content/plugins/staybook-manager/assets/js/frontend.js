document.addEventListener('DOMContentLoaded', function () {
  var paymentSelect = document.querySelector('[data-sbm-payment-select]');
  var bankNote = document.querySelector('[data-sbm-bank-note]');
  var checkInInput = document.querySelector('input[name="check_in"]');
  var checkOutInput = document.querySelector('input[name="check_out"]');
  var accordions = document.querySelectorAll('[data-sbm-accordion]');

  function syncCheckoutMin() {
    if (!checkInInput || !checkOutInput) {
      return;
    }

    if (checkInInput.value) {
      checkOutInput.min = checkInInput.value;
    }
  }

  function syncBankNote() {
    if (!paymentSelect || !bankNote) {
      return;
    }

    bankNote.hidden = paymentSelect.value !== 'bank_transfer';
  }

  if (checkInInput) {
    checkInInput.addEventListener('change', syncCheckoutMin);
    syncCheckoutMin();
  }

  if (paymentSelect) {
    paymentSelect.addEventListener('change', syncBankNote);
    syncBankNote();
  }

  accordions.forEach(function (accordion) {
    var button = accordion.querySelector('[data-sbm-accordion-button]');
    var panel = accordion.querySelector('[data-sbm-accordion-panel]');

    if (!button || !panel) {
      return;
    }

    function setState(expanded) {
      button.setAttribute('aria-expanded', expanded ? 'true' : 'false');
      accordion.classList.toggle('is-open', expanded);

      if (expanded) {
        panel.hidden = false;
        panel.style.maxHeight = panel.scrollHeight + 'px';
        return;
      }

      panel.style.maxHeight = panel.scrollHeight + 'px';
      window.requestAnimationFrame(function () {
        panel.style.maxHeight = '0px';
      });
      window.setTimeout(function () {
        if (button.getAttribute('aria-expanded') === 'false') {
          panel.hidden = true;
        }
      }, 260);
    }

    button.addEventListener('click', function () {
      setState(button.getAttribute('aria-expanded') !== 'true');
    });

    setState(button.getAttribute('aria-expanded') === 'true');
  });
});
