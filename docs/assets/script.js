(function () {
  var root = document.documentElement;
  root.classList.add("js-enabled");
  var desktopMotion = window.matchMedia("(hover: hover) and (pointer: fine) and (prefers-reduced-motion: no-preference)");

  document.querySelectorAll(".industrial-photo img").forEach(function (image) {
    var markMissing = function () {
      image.hidden = true;
      var frame = image.closest(".industrial-photo");
      if (frame) {
        frame.classList.add("is-missing");
      }
    };

    image.addEventListener("error", markMissing);
    if (image.complete && image.naturalWidth === 0) {
      markMissing();
    }
  });

  var filterButtons = document.querySelectorAll("[data-filter]");
  var serviceCards = document.querySelectorAll("[data-service-card]");

  filterButtons.forEach(function (button) {
    button.addEventListener("click", function () {
      var filter = button.getAttribute("data-filter");

      filterButtons.forEach(function (item) {
        var isActive = item === button;
        item.classList.toggle("is-active", isActive);
        item.setAttribute("aria-pressed", isActive ? "true" : "false");
      });

      serviceCards.forEach(function (card) {
        var shouldShow = filter === "all" || card.getAttribute("data-category") === filter;
        card.hidden = !shouldShow;
      });
    });
  });

  document.querySelectorAll("[data-scroll]").forEach(function (link) {
    link.addEventListener("click", function (event) {
      var targetId = link.getAttribute("href");
      var target = targetId ? document.querySelector(targetId) : null;

      if (!target) {
        return;
      }

      event.preventDefault();
      target.scrollIntoView({ behavior: "smooth", block: "start" });
      target.setAttribute("tabindex", "-1");
      target.focus({ preventScroll: true });
    });
  });

  var phoneInput = document.querySelector("#phone");
  if (phoneInput) {
    phoneInput.addEventListener("input", function () {
      phoneInput.value = phoneInput.value.replace(/[^\d\s()+-]/g, "");
    });
  }

  var leadForm = document.querySelector("#lead-form");
  if (leadForm) {
    leadForm.addEventListener("submit", function () {
      var submitButton = leadForm.querySelector("[data-submit]");
      if (submitButton) {
        submitButton.disabled = true;
        submitButton.textContent = "Отправляем...";
      }
    });
  }

  if (desktopMotion.matches) {
    document.querySelectorAll(".service-card, .risk-card, .step-card, .feature-item").forEach(function (card) {
      card.addEventListener("pointermove", function (event) {
        var rect = card.getBoundingClientRect();
        var x = ((event.clientX - rect.left) / rect.width - 0.5) * 8;
        var y = ((event.clientY - rect.top) / rect.height - 0.5) * -8;
        card.style.setProperty("--tilt-x", y.toFixed(2) + "deg");
        card.style.setProperty("--tilt-y", x.toFixed(2) + "deg");
      });

      card.addEventListener("pointerleave", function () {
        card.style.removeProperty("--tilt-x");
        card.style.removeProperty("--tilt-y");
      });
    });
  }
})();


(function () {
  var staticForm = document.querySelector('#lead-form');
  if (!staticForm) return;
  staticForm.addEventListener('submit', function (event) {
    event.preventDefault();
    var oldAlert = staticForm.querySelector('.form-alert-static');
    if (oldAlert) oldAlert.remove();
    var alert = document.createElement('div');
    alert.className = 'form-alert form-alert-success form-alert-static';
    alert.setAttribute('role', 'status');
    alert.textContent = 'Публичная GitHub Pages-версия не отправляет PHP-заявки. Позвоните в сервис или используйте PHP-версию на хостинге.';
    staticForm.insertBefore(alert, staticForm.firstElementChild);
    var button = staticForm.querySelector('[data-submit]');
    if (button) {
      button.disabled = false;
      button.textContent = 'Отправить заявку';
    }
  }, true);
})();
