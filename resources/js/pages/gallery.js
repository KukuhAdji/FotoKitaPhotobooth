export function initGalleryPage() {
  const section = document.querySelector("[data-gallery-section]");
  if (!section || section.dataset.initialized) return;
  section.dataset.initialized = "true";

  const filterButtons = [...section.querySelectorAll("[data-gallery-filter]")];
  const tiles = [...section.querySelectorAll("[data-gallery-tile]")];
  const dialog = document.getElementById("gallery-lightbox");
  const lightboxImg = document.getElementById("gallery-lightbox-img");
  const lightboxTag = document.getElementById("gallery-lightbox-tag");
  const lightboxCaption = document.getElementById("gallery-lightbox-caption");
  const lightboxCount = document.getElementById("gallery-lightbox-count");
  const closeBtn = document.getElementById("gallery-lightbox-close");
  const prevBtn = document.getElementById("gallery-lightbox-prev");
  const nextBtn = document.getElementById("gallery-lightbox-next");

  let activeIndex = 0;

  function visibleTiles() {
    return tiles.filter((tile) => !tile.hidden);
  }

  filterButtons.forEach((btn) => {
    btn.addEventListener("click", () => {
      const category = btn.dataset.galleryFilter || "all";
      filterButtons.forEach((b) => {
        b.setAttribute("aria-pressed", String(b === btn));
      });

      tiles.forEach((tile) => {
        const match =
          category === "all" || tile.dataset.category === category;
        tile.hidden = !match;
      });
    });
  });

  if (!dialog || typeof dialog.showModal !== "function") return;

  function showSlide(index) {
    const currentList = visibleTiles();
    if (!currentList.length) return;
    activeIndex =
      ((index % currentList.length) + currentList.length) % currentList.length;
    const tile = currentList[activeIndex];
    const img = tile.querySelector("img");
    if (!img) return;

    lightboxImg.src = tile.dataset.fullSrc || img.src;
    lightboxImg.alt = img.alt || "";
    if (lightboxTag) lightboxTag.textContent = tile.dataset.tag || "FotoKita";
    if (lightboxCaption) lightboxCaption.textContent = img.alt || "";
    if (lightboxCount) {
      lightboxCount.textContent = `${String(activeIndex + 1).padStart(2, "0")} / ${String(currentList.length).padStart(2, "0")}`;
    }
  }

  tiles.forEach((tile) => {
    tile.addEventListener("click", (event) => {
      event.preventDefault();
      const currentList = visibleTiles();
      const idx = currentList.indexOf(tile);
      showSlide(idx >= 0 ? idx : 0);
      if (!dialog.open) dialog.showModal();
    });
  });

  prevBtn?.addEventListener("click", () => showSlide(activeIndex - 1));
  nextBtn?.addEventListener("click", () => showSlide(activeIndex + 1));
  closeBtn?.addEventListener("click", () => dialog.close());

  dialog.addEventListener("keydown", (event) => {
    if (event.key === "ArrowLeft") {
      event.preventDefault();
      showSlide(activeIndex - 1);
    } else if (event.key === "ArrowRight") {
      event.preventDefault();
      showSlide(activeIndex + 1);
    }
  });

  dialog.addEventListener("click", (event) => {
    if (event.target === dialog) {
      const rect = dialog.getBoundingClientRect();
      if (
        event.clientX < rect.left ||
        event.clientX > rect.right ||
        event.clientY < rect.top ||
        event.clientY > rect.bottom
      ) {
        dialog.close();
      }
    }
  });
}
