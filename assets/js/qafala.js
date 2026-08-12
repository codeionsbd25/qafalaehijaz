(function () {
  "use strict";

  const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  const focusableSelector = [
    "a[href]",
    "button:not([disabled])",
    "input:not([disabled])",
    "select:not([disabled])",
    "textarea:not([disabled])",
    "[tabindex]:not([tabindex='-1'])"
  ].join(",");

  function focusableWithin(element) {
    return Array.from(element.querySelectorAll(focusableSelector)).filter(function (node) {
      return !node.hidden && node.getAttribute("aria-hidden") !== "true" && node.offsetParent !== null;
    });
  }

  function trapFocus(event, container) {
    if (event.key !== "Tab") return;
    const nodes = focusableWithin(container);
    if (!nodes.length) {
      event.preventDefault();
      return;
    }
    const first = nodes[0];
    const last = nodes[nodes.length - 1];
    if (event.shiftKey && document.activeElement === first) {
      event.preventDefault();
      last.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
      event.preventDefault();
      first.focus();
    }
  }

  /* Dismissible alert. Session storage prevents it reappearing during a visit. */
  const alertBar = document.querySelector("[data-qf-alert]");
  const alertClose = document.querySelector("[data-qf-alert-close]");
  const alertKey = "qafalaAlertDismissed";
  try {
    if (alertBar && window.sessionStorage.getItem(alertKey) === "1") alertBar.hidden = true;
  } catch (error) {
    // Storage may be unavailable in privacy modes; dismissal still works for the page.
  }
  if (alertBar && alertClose) {
    alertClose.addEventListener("click", function () {
      alertBar.hidden = true;
      document.documentElement.style.setProperty("--alert-height", "0px");
      try { window.sessionStorage.setItem(alertKey, "1"); } catch (error) { /* no-op */ }
    });
  }

  /* Sticky header elevation. */
  const header = document.querySelector("[data-qf-header]");
  if (header) {
    const updateHeader = function () { header.classList.toggle("is-scrolled", window.scrollY > 20); };
    updateHeader();
    window.addEventListener("scroll", updateHeader, { passive: true });
  }

  /* Accessible full-screen mobile navigation. */
  const menu = document.querySelector("[data-qf-mobile-menu]");
  const menuOpen = document.querySelector("[data-qf-menu-open]");
  const menuClose = document.querySelector("[data-qf-menu-close]");
  let menuReturnFocus = null;

  function openMenu() {
    if (!menu || !menuOpen) return;
    menuReturnFocus = document.activeElement;
    menu.hidden = false;
    menuOpen.setAttribute("aria-expanded", "true");
    document.body.classList.add("qf-nav-open");
    (menuClose || focusableWithin(menu)[0] || menu).focus();
  }

  function closeMenu(restoreFocus) {
    if (!menu || !menuOpen || menu.hidden) return;
    menu.hidden = true;
    menuOpen.setAttribute("aria-expanded", "false");
    document.body.classList.remove("qf-nav-open");
    if (restoreFocus !== false && menuReturnFocus && typeof menuReturnFocus.focus === "function") {
      menuReturnFocus.focus();
    }
  }

  if (menu && menuOpen) {
    menuOpen.addEventListener("click", openMenu);
    if (menuClose) menuClose.addEventListener("click", function () { closeMenu(true); });
    menu.addEventListener("keydown", function (event) { trapFocus(event, menu); });
    menu.querySelectorAll("a[href]").forEach(function (link) {
      link.addEventListener("click", function () { closeMenu(false); });
    });
  }

  /* Both homepage data hooks and source detail-page FAQ classes. */
  const faqButtons = document.querySelectorAll("[data-qf-faq-button], .faq-item__question");
  faqButtons.forEach(function (button, index) {
    const item = button.closest(".qf-faq-item, .faq-item");
    if (!item) return;
    const answer = item.querySelector("[data-qf-faq-answer], .faq-item__answer");
    if (!answer) return;

    if (!button.id) button.id = "qf-faq-question-auto-" + index;
    if (!answer.id) answer.id = "qf-faq-answer-auto-" + index;
    button.setAttribute("aria-controls", answer.id);
    answer.setAttribute("role", "region");
    answer.setAttribute("aria-labelledby", button.id);

    const initiallyOpen = item.classList.contains("is-open") || button.getAttribute("aria-expanded") === "true";
    button.setAttribute("aria-expanded", initiallyOpen ? "true" : "false");
    answer.hidden = !initiallyOpen;

    button.addEventListener("click", function () {
      const list = item.closest("[data-qf-faq-list], .faq-list");
      const willOpen = button.getAttribute("aria-expanded") !== "true";

      if (list) {
        list.querySelectorAll(".qf-faq-item, .faq-item").forEach(function (otherItem) {
          const otherButton = otherItem.querySelector("[data-qf-faq-button], .faq-item__question");
          const otherAnswer = otherItem.querySelector("[data-qf-faq-answer], .faq-item__answer");
          otherItem.classList.remove("is-open");
          if (otherButton) otherButton.setAttribute("aria-expanded", "false");
          if (otherAnswer) otherAnswer.hidden = true;
        });
      }

      item.classList.toggle("is-open", willOpen);
      button.setAttribute("aria-expanded", willOpen ? "true" : "false");
      answer.hidden = !willOpen;
    });
  });

  /* Accessible mobile filter drawer. */
  const filterDrawer = document.querySelector(".filter-drawer");
  const filterOpen = document.querySelector("[data-filter-open]");
  const filterCloseButtons = document.querySelectorAll("[data-filter-close]");
  let filterReturnFocus = null;

  function openFilterDrawer() {
    if (!filterDrawer) return;
    filterReturnFocus = document.activeElement;
    filterDrawer.classList.add("is-open");
    filterDrawer.setAttribute("aria-hidden", "false");
    if (filterOpen) filterOpen.setAttribute("aria-expanded", "true");
    document.body.classList.add("qf-drawer-open");
    const panel = filterDrawer.querySelector(".filter-drawer__panel");
    (panel || focusableWithin(filterDrawer)[0] || filterDrawer).focus();
  }

  function closeFilterDrawer(restoreFocus) {
    if (!filterDrawer || !filterDrawer.classList.contains("is-open")) return;
    filterDrawer.classList.remove("is-open");
    filterDrawer.setAttribute("aria-hidden", "true");
    if (filterOpen) filterOpen.setAttribute("aria-expanded", "false");
    document.body.classList.remove("qf-drawer-open");
    if (restoreFocus !== false && filterReturnFocus && typeof filterReturnFocus.focus === "function") {
      filterReturnFocus.focus();
    }
  }

  if (filterDrawer) {
    filterDrawer.setAttribute("aria-hidden", "true");
    if (filterOpen) {
      filterOpen.setAttribute("aria-expanded", "false");
      filterOpen.addEventListener("click", openFilterDrawer);
    }
    filterCloseButtons.forEach(function (button) {
      button.addEventListener("click", function () { closeFilterDrawer(true); });
    });
    filterDrawer.addEventListener("click", function (event) {
      if (event.target === filterDrawer) closeFilterDrawer(true);
    });
    filterDrawer.addEventListener("keydown", function (event) { trapFocus(event, filterDrawer); });
  }

  document.addEventListener("keydown", function (event) {
    if (event.key !== "Escape") return;
    if (menu && !menu.hidden) closeMenu(true);
    if (filterDrawer && filterDrawer.classList.contains("is-open")) closeFilterDrawer(true);
  });

  /* Detail navigation, including active state while scrolling. */
  const detailLinks = Array.from(document.querySelectorAll(".detail-nav__link"));
  detailLinks.forEach(function (link) {
    link.addEventListener("click", function (event) {
      const selector = link.getAttribute("href");
      if (!selector || selector.charAt(0) !== "#") return;
      const target = document.querySelector(selector);
      if (!target) return;
      event.preventDefault();
      target.scrollIntoView({ behavior: reducedMotion ? "auto" : "smooth", block: "start" });
      detailLinks.forEach(function (item) { item.classList.remove("is-active"); });
      link.classList.add("is-active");
      window.history.replaceState(null, "", selector);
    });
  });

  if ("IntersectionObserver" in window && detailLinks.length) {
    const linkById = {};
    detailLinks.forEach(function (link) { linkById[link.getAttribute("href").slice(1)] = link; });
    const observer = new IntersectionObserver(function (entries) {
      const visible = entries.filter(function (entry) { return entry.isIntersecting; }).sort(function (a, b) { return b.intersectionRatio - a.intersectionRatio; });
      if (!visible.length) return;
      const active = linkById[visible[0].target.id];
      if (!active) return;
      detailLinks.forEach(function (link) { link.classList.toggle("is-active", link === active); });
    }, { rootMargin: "-25% 0px -60%", threshold: [0.01, 0.25, 0.5] });
    Object.keys(linkById).forEach(function (id) {
      const section = document.getElementById(id);
      if (section) observer.observe(section);
    });
  }

  /* Package comparison state persists across the archive visit. */
  const compareButtons = Array.from(document.querySelectorAll("[data-compare]"));
  const compareTray = document.querySelector(".compare-tray");
  const compareCount = document.querySelector(".compare-tray__count");
  const compareClear = document.querySelector("[data-compare-clear]");
  const compareStorageKey = "qafalaComparedPackages";
  let compared = [];

  try {
    const saved = JSON.parse(window.localStorage.getItem(compareStorageKey) || "[]");
    if (Array.isArray(saved)) compared = saved.map(String).slice(0, 3);
  } catch (error) {
    compared = [];
  }

  function saveCompared() {
    try { window.localStorage.setItem(compareStorageKey, JSON.stringify(compared)); } catch (error) { /* no-op */ }
  }

  function renderCompared() {
    compareButtons.forEach(function (button) {
      const selected = compared.indexOf(String(button.dataset.compare)) !== -1;
      if (!button.dataset.defaultLabel) button.dataset.defaultLabel = button.textContent.trim();
      button.setAttribute("aria-pressed", selected ? "true" : "false");
      button.classList.toggle("is-selected", selected);
      button.textContent = selected ? "✓ Added" : button.dataset.defaultLabel;
    });
    if (compareCount) compareCount.textContent = String(compared.length);
    if (compareTray) compareTray.classList.toggle("is-visible", compared.length > 0);
  }

  compareButtons.forEach(function (button) {
    button.addEventListener("click", function () {
      const id = String(button.dataset.compare || "");
      if (!id) return;
      const index = compared.indexOf(id);
      if (index !== -1) {
        compared.splice(index, 1);
      } else if (compared.length < 3) {
        compared.push(id);
      } else if (compareTray) {
        compareTray.setAttribute("aria-label", "You can compare up to three packages.");
      }
      saveCompared();
      renderCompared();
    });
  });

  if (compareClear) {
    compareClear.addEventListener("click", function () {
      compared = [];
      saveCompared();
      renderCompared();
    });
  }
  renderCompared();

  /* Sorting remains a normal GET form and works without bespoke AJAX. */
  document.querySelectorAll("[data-auto-submit]").forEach(function (control) {
    control.addEventListener("change", function () {
      const form = control.closest("form");
      if (form) form.submit();
    });
  });

  /* Global package currency preference. Prices are entered manually in admin; no exchange-rate conversion is performed. */
  const currencySwitcher = document.querySelector("[data-qf-currency-switcher]");
  const currencyButtons = currencySwitcher ? Array.from(currencySwitcher.querySelectorAll("[data-qf-currency]")) : [];
  const currencyPrices = Array.from(document.querySelectorAll("[data-qf-currency-price]"));
  const currencyStorageKey = "qafalaCurrency";
  const supportedCurrencies = ["PKR", "USD", "GBP"];

  function normaliseCurrency(value) {
    const currency = String(value || "").toUpperCase();
    return supportedCurrencies.indexOf(currency) !== -1 ? currency : "PKR";
  }

  function formatCurrencyAmount(value, currency) {
    const amount = Number(value);
    if (!Number.isFinite(amount)) return "";
    try {
      return new Intl.NumberFormat("en", {
        style: "currency",
        currency: currency,
        currencyDisplay: "code",
        minimumFractionDigits: amount % 1 === 0 ? 0 : 2,
        maximumFractionDigits: 2
      }).format(amount);
    } catch (error) {
      return currency + " " + amount.toLocaleString("en");
    }
  }

  function applyCurrency(currency) {
    const selected = normaliseCurrency(currency);
    currencyPrices.forEach(function (price) {
      const value = price.getAttribute("data-price-" + selected.toLowerCase());
      // const emptyLabel = price.getAttribute("data-empty-label") || "Request quote";
      const emptyLabel = "Price N/A in";
      price.textContent = value !== null && value !== "" ? formatCurrencyAmount(value, selected) : emptyLabel + " (" + selected + ")";
      price.setAttribute("data-active-currency", selected);
    });
    currencyButtons.forEach(function (button) {
      const active = normaliseCurrency(button.getAttribute("data-qf-currency")) === selected;
      button.classList.toggle("is-active", active);
      button.setAttribute("aria-pressed", active ? "true" : "false");
    });
    document.documentElement.setAttribute("data-qf-currency", selected);
    try { window.localStorage.setItem(currencyStorageKey, selected); } catch (error) { /* no-op */ }
  }

  if (currencySwitcher) {
    if (!currencyPrices.length) {
      currencySwitcher.hidden = true;
    } else {
      currencySwitcher.hidden = false;
      let initialCurrency = "PKR";
      try { initialCurrency = normaliseCurrency(window.localStorage.getItem(currencyStorageKey)); } catch (error) { /* no-op */ }
      currencyButtons.forEach(function (button) {
        button.addEventListener("click", function () {
          applyCurrency(button.getAttribute("data-qf-currency"));
        });
      });
      applyCurrency(initialCurrency);
    }
  } else if (currencyPrices.length) {
    let initialCurrency = "PKR";
    try { initialCurrency = normaliseCurrency(window.localStorage.getItem(currencyStorageKey)); } catch (error) { /* no-op */ }
    applyCurrency(initialCurrency);
  }

  /* Interactive filtering for the services page. */
  document.querySelectorAll("[data-qf-services]").forEach(function (servicesSection) {
    const filterButtons = Array.from(servicesSection.querySelectorAll("[data-qf-service-filter]"));
    const serviceCards = Array.from(servicesSection.querySelectorAll("[data-qf-service-card]"));
    if (!filterButtons.length || !serviceCards.length) return;

    filterButtons.forEach(function (button) {
      button.addEventListener("click", function () {
        const filter = String(button.getAttribute("data-qf-service-filter") || "all");
        filterButtons.forEach(function (item) {
          const active = item === button;
          item.classList.toggle("is-active", active);
          item.setAttribute("aria-pressed", active ? "true" : "false");
        });
        serviceCards.forEach(function (card) {
          const visible = filter === "all" || card.getAttribute("data-qf-service-card") === filter;
          card.hidden = !visible;
        });
      });
    });
  });

  /* Progressive enhancement for the homepage package planner. */
  document.querySelectorAll("[data-qf-planner]").forEach(function (planner) {
    const panels = Array.from(planner.querySelectorAll("[data-qf-planner-panel]"));
    const steps = Array.from(planner.querySelectorAll("[data-qf-planner-step]"));
    const error = planner.querySelector("[data-qf-planner-error]");
    let current = 1;
    planner.classList.add("is-enhanced");

    function showStep(step) {
      current = Math.max(1, Math.min(step, panels.length));
      panels.forEach(function (panel) {
        panel.classList.toggle("is-active", Number(panel.dataset.qfPlannerPanel) === current);
      });
      steps.forEach(function (item) {
        const itemStep = Number(item.dataset.qfPlannerStep);
        item.classList.toggle("is-active", itemStep === current);
        item.classList.toggle("is-complete", itemStep < current);
      });
      if (error) error.hidden = true;
      const active = planner.querySelector("[data-qf-planner-panel='" + current + "']");
      const legend = active ? active.querySelector("legend") : null;
      if (legend && current !== 1) {
        legend.setAttribute("tabindex", "-1");
        legend.focus();
      }
    }

    planner.querySelectorAll("[data-qf-planner-next]").forEach(function (button) {
      button.addEventListener("click", function () {
        if (current === 1 && !planner.querySelector("input[name='package_type']:checked")) {
          if (error) error.hidden = false;
          const firstChoice = planner.querySelector("input[name='package_type']");
          if (firstChoice) firstChoice.focus();
          return;
        }
        showStep(current + 1);
      });
    });
    planner.querySelectorAll("[data-qf-planner-back]").forEach(function (button) {
      button.addEventListener("click", function () { showStep(current - 1); });
    });
    showStep(1);
  });
})();






/* Interactive guide library and browser-only preparation checklist. */
(function () {
  "use strict";

  document.querySelectorAll("[data-qf-guides]").forEach(function (library) {
    const filterButtons = Array.from(library.querySelectorAll("[data-qf-guide-filter]"));
    const searchInput = library.querySelector("[data-qf-guide-search]");
    const cards = Array.from(library.querySelectorAll("[data-qf-guide-card]"));
    const resultText = library.querySelector("[data-qf-guide-results]");
    const emptyState = library.querySelector("[data-qf-guides-empty]");
    let activeFilter = "all";

    function normaliseSearch(value) {
      return String(value || "").trim().toLowerCase();
    }

    function renderGuides() {
      const query = normaliseSearch(searchInput ? searchInput.value : "");
      let visibleCount = 0;

      cards.forEach(function (card) {
        const categories = String(card.getAttribute("data-guide-categories") || "").split(/\s+/);
        const searchText = normaliseSearch(card.getAttribute("data-guide-search"));
        const matchesFilter = activeFilter === "all" || categories.indexOf(activeFilter) !== -1;
        const matchesSearch = !query || searchText.indexOf(query) !== -1;
        const visible = matchesFilter && matchesSearch;

        card.hidden = !visible;
        if (visible) visibleCount += 1;
      });

      if (resultText) {
        resultText.textContent = visibleCount === 1
          ? "1 guide found"
          : visibleCount + " guides found";
      }
      if (emptyState) emptyState.hidden = visibleCount !== 0;
    }

    filterButtons.forEach(function (button) {
      button.addEventListener("click", function () {
        activeFilter = String(button.getAttribute("data-qf-guide-filter") || "all");
        filterButtons.forEach(function (item) {
          const active = item === button;
          item.classList.toggle("is-active", active);
          item.setAttribute("aria-pressed", active ? "true" : "false");
        });
        renderGuides();
      });
    });

    if (searchInput) {
      searchInput.addEventListener("input", renderGuides);
    }

    renderGuides();
  });

  document.querySelectorAll("[data-qf-guide-checklist]").forEach(function (checklist) {
    const checkboxes = Array.from(checklist.querySelectorAll("input[type='checkbox']"));
    const section = checklist.closest(".qf-guides-checklist-section");
    const progress = section ? section.querySelector("[data-qf-guide-progress]") : null;
    const progressBar = progress ? progress.querySelector("span") : null;
    const progressText = section ? section.querySelector("[data-qf-guide-progress-text]") : null;
    const resetButton = section ? section.querySelector("[data-qf-guide-reset]") : null;
    const storageKey = "qafalaGuideChecklist";
    let completed = [];

    try {
      const saved = JSON.parse(window.localStorage.getItem(storageKey) || "[]");
      if (Array.isArray(saved)) completed = saved.map(String);
    } catch (error) {
      completed = [];
    }

    function saveChecklist() {
      try {
        window.localStorage.setItem(storageKey, JSON.stringify(completed));
      } catch (error) {
        /* Browser storage may be unavailable; the checklist still works for this visit. */
      }
    }

    function renderChecklist() {
      checkboxes.forEach(function (checkbox) {
        const checked = completed.indexOf(String(checkbox.value)) !== -1;
        checkbox.checked = checked;
        const label = checkbox.closest("label");
        if (label) label.classList.toggle("is-complete", checked);
      });

      const count = completed.length;
      const total = checkboxes.length;
      const percentage = total ? Math.round((count / total) * 100) : 0;

      if (progressBar) progressBar.style.width = percentage + "%";
      if (progress) {
        progress.setAttribute("aria-valuemax", String(total));
        progress.setAttribute("aria-valuenow", String(count));
      }
      if (progressText) progressText.textContent = count + " of " + total + " completed";
    }

    checkboxes.forEach(function (checkbox) {
      checkbox.addEventListener("change", function () {
        const value = String(checkbox.value);
        const index = completed.indexOf(value);
        if (checkbox.checked && index === -1) completed.push(value);
        if (!checkbox.checked && index !== -1) completed.splice(index, 1);
        saveChecklist();
        renderChecklist();
      });
    });

    if (resetButton) {
      resetButton.addEventListener("click", function () {
        completed = [];
        saveChecklist();
        renderChecklist();
      });
    }

    renderChecklist();
  });
})();