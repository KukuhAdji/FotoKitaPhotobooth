/**
 * Mengatur tab pengalih antara jalur Pemesanan (WhatsApp) dan Kerja Sama (Email) di halaman /contact.
 */
export function initContactPage() {
  const section = document.querySelector("[data-contact-section]");
  if (!section || section.dataset.initialized) return;

  const tabs = Array.from(document.querySelectorAll("[data-contact-tab]"));
  const panels = Array.from(document.querySelectorAll("[data-contact-panel]"));
  if (tabs.length === 0 || panels.length === 0) return;

  section.dataset.initialized = "true";

  const setActiveTab = (target) => {
    tabs.forEach((tab) => {
      const active = tab.dataset.contactTab === target;
      tab.setAttribute("aria-selected", String(active));
      tab.classList.toggle("pill-outline", !active);
    });

    panels.forEach((panel) => {
      panel.hidden = panel.dataset.contactPanel !== target;
    });
  };

  tabs.forEach((tab, index) => {
    tab.addEventListener("click", () => {
      setActiveTab(tab.dataset.contactTab);
    });

    tab.addEventListener("keydown", (event) => {
      if (event.key !== "ArrowLeft" && event.key !== "ArrowRight") return;
      event.preventDefault();
      const step = event.key === "ArrowRight" ? 1 : -1;
      const next = tabs[(index + step + tabs.length) % tabs.length];
      setActiveTab(next.dataset.contactTab);
      next.focus();
    });
  });
}
