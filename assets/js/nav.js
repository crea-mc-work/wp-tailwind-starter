(function () {
  document.addEventListener("DOMContentLoaded", () => {
    const btn = document.getElementById("menuToggle");
    const menu = document.getElementById("mobileMenu");
    const panel = document.getElementById("mobilePanel");
    const backdrop = document.getElementById("mobileBackdrop");
    const iconOpen = document.getElementById("iconOpen");
    const iconClose = document.getElementById("iconClose");
    if (!btn || !menu || !panel || !backdrop) return;

    const lock = (on) => document.body.classList.toggle("overflow-hidden", on);

    const open = () => {
      menu.classList.remove("hidden");
      requestAnimationFrame(() => {
        panel.classList.remove("translate-x-full");
        backdrop.classList.remove("opacity-0");
      });
      btn.setAttribute("aria-expanded", "true");
      btn.setAttribute("aria-label", "Cerrar menú");
      iconOpen?.classList.add("hidden");
      iconClose?.classList.remove("hidden");
      lock(true);
    };

    const close = () => {
      panel.classList.add("translate-x-full");
      backdrop.classList.add("opacity-0");
      btn.setAttribute("aria-expanded", "false");
      btn.setAttribute("aria-label", "Abrir menú");
      iconOpen?.classList.remove("hidden");
      iconClose?.classList.add("hidden");
      lock(false);
      setTimeout(() => menu.classList.add("hidden"), 200);
    };

    btn.addEventListener("click", () =>
      btn.getAttribute("aria-expanded") === "true" ? close() : open()
    );
    backdrop.addEventListener("click", close);
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape") close();
    });
    menu
      .querySelectorAll("a")
      .forEach((a) => a.addEventListener("click", close));
  });
})();
