(() => {
  // assets/js/components/navbar.js
  document.addEventListener("DOMContentLoaded", () => {
    const menu = document.getElementById("elpis-mobile-menu");
    const toggle = document.querySelector('[aria-controls="elpis-mobile-menu"]');
    if (!menu || !toggle) {
      return;
    }
    const profile = document.querySelector('.elpis-nav-account [data-bs-toggle="dropdown"]');
    const collapse = bootstrap.Collapse.getOrCreateInstance(menu, { toggle: false });
    const desktop = window.matchMedia("(min-width: 992px)");
    let closePending = false;
    function closeMenu() {
      closePending = menu.classList.contains("collapsing");
      collapse.hide();
    }
    profile?.addEventListener("show.bs.dropdown", closeMenu);
    menu.addEventListener("show.bs.collapse", () => {
      if (profile) {
        bootstrap.Dropdown.getInstance(profile)?.hide();
      }
    });
    menu.addEventListener("shown.bs.collapse", () => {
      if (closePending || desktop.matches) {
        closeMenu();
      }
    });
    menu.addEventListener("hidden.bs.collapse", () => {
      closePending = false;
    });
    document.addEventListener("click", (event) => {
      if (!menu.contains(event.target) && !toggle.contains(event.target)) {
        closeMenu();
      }
    });
    document.addEventListener("keydown", (event) => {
      if (event.key === "Escape" && toggle.getAttribute("aria-expanded") === "true") {
        closeMenu();
        toggle.focus();
      }
    });
    desktop.addEventListener("change", (event) => {
      if (event.matches) {
        closeMenu();
      }
    });
  });
})();
