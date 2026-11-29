import L from "leaflet";
import "leaflet/dist/leaflet.css";

function escapeHtml(value) {
  return String(value ?? "")
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#39;");
}

function safeExternalUrl(url) {
  if (!url) return "";
  try {
    const parsed = new URL(String(url));
    return ["https:", "http:"].includes(parsed.protocol) ? parsed.href : "";
  } catch {
    return "";
  }
}

function createOutletMarkerIcon(properties, isSelected = false) {
  const isPopup = properties.type === "popup";
  const fill = isPopup ? "#F59E0B" : "#F4E4BC";
  const stroke = isPopup ? "#FEF3C7" : "#FFF8E7";
  const inner = "#1F1009";
  const city = escapeHtml(properties.city || "FotoKita");

  const html = `
    <div class="gis-pin ${isPopup ? "is-popup" : "is-permanent"} ${isSelected ? "is-selected" : ""}">
      <span class="gis-pin-pulse" aria-hidden="true"></span>
      <svg class="gis-pin-svg" viewBox="0 0 40 48" aria-hidden="true">
        <path d="M20 2C10.6 2 3 9.6 3 19c0 12.2 14.7 25.2 16.2 26.5a1.2 1.2 0 0 0 1.6 0C22.3 44.2 37 31.2 37 19 37 9.6 29.4 2 20 2Z"
          fill="${fill}" stroke="${stroke}" stroke-width="1.8" />
        <circle cx="20" cy="18.5" r="8.5" fill="${inner}" />
        <circle cx="20" cy="18.5" r="3.6" fill="${fill}" />
      </svg>
      <span class="gis-pin-label">${city}</span>
    </div>
  `;

  return L.divIcon({
    className: "gis-marker-wrapper",
    html,
    iconSize: [76, 66],
    iconAnchor: [38, 52],
    popupAnchor: [0, -48],
  });
}

function buildPopupContent(properties, distanceKm = null) {
  const isPopup = properties.type === "popup";
  const badgeClass = isPopup ? "is-popup" : "is-permanent";
  const typeLabel = escapeHtml(
    properties.type_label || (isPopup ? "Pop-Up Booth" : "Studio Permanen"),
  );
  const city = escapeHtml(properties.city || "");
  const name = escapeHtml(properties.name || "FotoKita Outlet");
  const address = escapeHtml(properties.address || "-");
  const openTime = escapeHtml(properties.open_time || "10.00 WIB");
  const closeTime = escapeHtml(properties.close_time || "21.00 WIB");
  const openDays = escapeHtml(properties.open_days || "Senin – Minggu");
  const closedDays = escapeHtml(properties.closed_days || "Tidak ada");
  const mapsUrl = safeExternalUrl(properties.google_maps_url);
  const waUrl = safeExternalUrl(properties.whatsapp_url);
  const distanceBadge =
    distanceKm !== null
      ? `<span class="gis-popup-city">· ${escapeHtml(distanceKm)} km</span>`
      : "";

  const actionsClass =
    mapsUrl && waUrl ? "gis-popup-actions" : "gis-popup-actions is-single";

  return `
    <div class="gis-popup-card">
      <div class="gis-popup-header">
        <div class="gis-popup-badges">
          <span class="gis-popup-badge ${badgeClass}">${typeLabel}</span>
          <span class="gis-popup-city">${city}</span>
          ${distanceBadge}
        </div>
        <h3 class="gis-popup-title">${name}</h3>
      </div>

      <div class="gis-popup-details">
        <div class="gis-popup-row">
          <svg class="gis-popup-icon" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21Z" />
            <circle cx="12" cy="9.5" r="2.5" />
          </svg>
          <div>
            <span class="gis-popup-label">Alamat Outlet</span>
            <span class="gis-popup-value">${address}</span>
          </div>
        </div>

        <div class="gis-popup-row">
          <svg class="gis-popup-icon" viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="12" cy="12" r="9" />
            <path d="M12 7v5l3.2 2" />
          </svg>
          <div>
            <span class="gis-popup-label">Jam Buka &amp; Tutup</span>
            <span class="gis-popup-value">Buka ${openTime} – Tutup ${closeTime}</span>
          </div>
        </div>

        <div class="gis-popup-row">
          <svg class="gis-popup-icon" viewBox="0 0 24 24" aria-hidden="true">
            <rect x="3" y="4" width="18" height="17" rx="2" />
            <path d="M8 2v4M16 2v4M3 9h18" />
          </svg>
          <div>
            <span class="gis-popup-label">Hari Buka &amp; Libur</span>
            <span class="gis-popup-value">Buka: ${openDays}</span>
            <span class="gis-popup-subvalue">Libur: ${closedDays}</span>
          </div>
        </div>
      </div>

      <div class="${actionsClass}">
        ${
          mapsUrl
            ? `<a href="${escapeHtml(mapsUrl)}" target="_blank" rel="noopener noreferrer" class="gis-btn gis-btn-maps" aria-label="Buka rute Google Maps ke ${name}">
                <svg class="gis-btn-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <polygon points="3 11 22 2 13 21 11 13 3 11" />
                </svg>
                <span>Google Maps</span>
              </a>`
            : ""
        }
        ${
          waUrl
            ? `<a href="${escapeHtml(waUrl)}" target="_blank" rel="noopener noreferrer" class="gis-btn gis-btn-wa" aria-label="Hubungi ${name} melalui WhatsApp">
                <svg class="gis-btn-svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                  <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2Zm5.77 14.01c-.24.68-1.4 1.3-1.95 1.38-.5.08-1.13.11-1.83-.11-.42-.13-.96-.31-1.65-.61-2.9-1.25-4.8-4.18-4.95-4.37-.14-.19-1.18-1.57-1.18-3 0-1.42.75-2.12 1.01-2.41.27-.29.58-.36.77-.36.19 0 .39.01.56.01.18 0 .42-.07.65.5.24.58.82 2 .89 2.15.07.14.12.31.02.5-.1.19-.15.31-.29.48-.15.17-.31.38-.44.51-.15.14-.3.3-.13.59.17.29.75 1.24 1.61 2.01 1.11.99 2.04 1.3 2.33 1.44.29.15.46.12.63-.07.17-.19.72-.84.92-1.13.19-.29.39-.24.65-.14.27.1 1.69.8 1.98.94.29.15.48.22.55.34.07.12.07.7-.17 1.38Z" />
                </svg>
                <span>WhatsApp</span>
              </a>`
            : ""
        }
      </div>
    </div>
  `;
}

export async function initLocationPage() {
  const section = document.querySelector("[data-location-section]");
  const mapEl = document.getElementById("branch-map");
  if (!section || !mapEl || section.dataset.initialized) return;
  section.dataset.initialized = "true";

  const loadingEl = document.getElementById("gis-map-loading");
  const statusEl = document.getElementById("gis-status");
  const locateBtn = document.getElementById("gis-locate-btn");
  const resetBtn = section.querySelector("[data-branch-reset]");
  const focusButtons = [...section.querySelectorAll("[data-branch-focus]")];
  const basemapButtons = [...section.querySelectorAll("[data-basemap]")];
  const prefersReducedMotion = () =>
    window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  function showStatus(message, tone = "info") {
    if (!statusEl) return;
    statusEl.textContent = message;
    statusEl.dataset.tone = tone;
    statusEl.hidden = !message;
  }

  const cartoApiKey = (import.meta.env.VITE_CARTO_API_KEY || "").trim();
  mapEl.dataset.theme = "dark";
  mapEl.dataset.darkSource = cartoApiKey ? "carto" : "osm";

  // OpenStreetMap resmi: 100% gratis tanpa API Key.
  // Pada mode "dark" (tanpa VITE_CARTO_API_KEY), tile OSM ditransformasi lewat filter CSS
  // khusus pada .leaflet-tile-pane agar bernuansa Dark Espresso tanpa memengaruhi pin/popup.
  const osmTiles = L.tileLayer(
    "https://tile.openstreetmap.org/{z}/{x}/{y}.png",
    {
      maxZoom: 19,
      attribution:
        '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer">OpenStreetMap</a>',
    },
  );

  const cartoDarkTiles = cartoApiKey
    ? L.tileLayer(
        `https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png?key=${encodeURIComponent(cartoApiKey)}`,
        {
          subdomains: "abcd",
          maxZoom: 19,
          attribution:
            '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer">OSM</a> &copy; <a href="https://carto.com/attributions" target="_blank" rel="noopener noreferrer">CARTO</a>',
        },
      )
    : null;

  // Titik tengah awal Jawa Timur (antara Ponorogo & Jember)
  const map = L.map(mapEl, {
    center: [-8.02, 112.58],
    zoom: 8,
    zoomControl: false,
    scrollWheelZoom: false,
  });

  L.control.zoom({ position: "topright" }).addTo(map);
  if (cartoDarkTiles) {
    cartoDarkTiles.addTo(map);
  } else {
    osmTiles.addTo(map);
  }

  // Aktifkan scroll zoom setelah pengguna mengklik/menyentuh peta agar halaman tetap nyaman di-scroll
  map.on("click", () => map.scrollWheelZoom.enable());
  mapEl.addEventListener("mouseleave", () => map.scrollWheelZoom.disable());

  const markersById = new Map();
  const distancesById = new Map();
  let allBounds = null;
  let userMarker = null;
  let activeBranchId = null;

  function syncActiveButtons(selectedId = null) {
    activeBranchId = selectedId ? String(selectedId) : null;
    if (resetBtn) {
      const isAll = activeBranchId === null;
      resetBtn.classList.toggle("is-active", isAll);
      resetBtn.setAttribute("aria-pressed", String(isAll));
    }
    focusButtons.forEach((btn) => {
      const isMatch = btn.dataset.branchFocus === activeBranchId;
      btn.classList.toggle("is-active", isMatch);
      btn.setAttribute("aria-pressed", String(isMatch));
    });
    markersById.forEach(({ marker, properties }, id) => {
      marker.setIcon(
        createOutletMarkerIcon(properties, id === activeBranchId),
      );
    });
  }

  function fitAllBranches(animate = false) {
    map.closePopup();
    syncActiveButtons(null);
    if (!allBounds || !allBounds.isValid()) return;
    map.fitBounds(allBounds, {
      padding: [64, 64],
      maxZoom: 12,
      animate: animate && !prefersReducedMotion(),
    });
  }

  function focusBranch(id, zoomLevel = 15) {
    const entry = markersById.get(String(id));
    if (!entry) return;
    syncActiveButtons(id);
    const targetLatLng = entry.marker.getLatLng();
    const alreadyNear =
      map.getCenter().distanceTo(targetLatLng) < 15 &&
      Math.abs(map.getZoom() - zoomLevel) < 0.2;

    if (prefersReducedMotion() || alreadyNear) {
      map.setView(targetLatLng, zoomLevel, { animate: false });
      entry.marker.openPopup();
    } else {
      map.once("moveend", () => {
        entry.marker.openPopup();
      });
      map.flyTo(targetLatLng, zoomLevel, {
        duration: 1.05,
      });
    }
  }

  function parseInitialGeoJson() {
    const raw = document.getElementById("gis-initial-geojson")?.textContent;
    if (!raw) return null;
    try {
      return JSON.parse(raw);
    } catch {
      return null;
    }
  }

  async function fetchGeoJson() {
    const url = section.dataset.geojsonUrl;
    if (url) {
      try {
        const response = await fetch(url, {
          headers: { Accept: "application/json" },
          credentials: "same-origin",
        });
        if (response.ok) {
          return await response.json();
        }
      } catch {
        // Gunakan fallback data awal halaman bila jaringan terputus sementara
      }
    }
    return parseInitialGeoJson();
  }

  const geoJsonData = await fetchGeoJson();
  if (loadingEl) loadingEl.hidden = true;

  if (
    geoJsonData &&
    geoJsonData.type === "FeatureCollection" &&
    Array.isArray(geoJsonData.features) &&
    geoJsonData.features.length > 0
  ) {
    const geoJsonLayer = L.geoJSON(geoJsonData, {
      pointToLayer(feature, latlng) {
        const props = feature.properties || {};
        return L.marker(latlng, {
          icon: createOutletMarkerIcon(props, false),
          title: props.name || "FotoKita Outlet",
          alt: `Penanda lokasi ${props.name || "FotoKita"}`,
          riseOnHover: true,
        });
      },
      onEachFeature(feature, layer) {
        const props = feature.properties || {};
        const id = String(props.id ?? "");

        layer.bindPopup(() => buildPopupContent(props, distancesById.get(id) ?? null), {
          maxWidth: 332,
          minWidth: 252,
          autoPan: true,
          autoPanPaddingTopLeft: L.point(20, 36),
          autoPanPaddingBottomRight: L.point(20, 24),
          closeButton: true,
        });

        layer.on("popupopen", () => {
          syncActiveButtons(id);
        });

        layer.on("popupclose", () => {
          if (activeBranchId === id) {
            syncActiveButtons(null);
          }
        });

        if (id) {
          markersById.set(id, { marker: layer, properties: props });
        }
      },
    }).addTo(map);

    allBounds = geoJsonLayer.getBounds();
    fitAllBranches(false);
  } else {
    showStatus("Belum ada titik lokasi outlet aktif untuk ditampilkan.", "info");
  }

  resetBtn?.addEventListener("click", () => {
    showStatus("");
    fitAllBranches(true);
  });

  focusButtons.forEach((btn) => {
    btn.addEventListener("click", () => {
      focusBranch(btn.dataset.branchFocus);
    });
  });

  basemapButtons.forEach((btn) => {
    btn.addEventListener("click", () => {
      const mode = btn.dataset.basemap;
      mapEl.dataset.theme = mode;
      basemapButtons.forEach((b) => {
        const active = b === btn;
        b.classList.toggle("is-active", active);
        b.setAttribute("aria-pressed", String(active));
      });

      // Jika menggunakan OSM murni, pergantian Dark <-> Street cukup melalui filter CSS .leaflet-tile-pane
      // sehingga instan tanpa request tile baru. Jika VITE_CARTO_API_KEY diisi, tukar layer ke CARTO.
      if (cartoDarkTiles) {
        if (mode === "street") {
          if (map.hasLayer(cartoDarkTiles)) map.removeLayer(cartoDarkTiles);
          if (!map.hasLayer(osmTiles)) osmTiles.addTo(map);
        } else {
          if (map.hasLayer(osmTiles)) map.removeLayer(osmTiles);
          if (!map.hasLayer(cartoDarkTiles)) cartoDarkTiles.addTo(map);
        }
      }
    });
  });

  locateBtn?.addEventListener("click", () => {
    if (!navigator.geolocation) {
      showStatus("Browser perangkatmu belum mendukung fitur deteksi lokasi.", "error");
      return;
    }
    if (markersById.size === 0) return;

    locateBtn.disabled = true;
    showStatus("Mendeteksi lokasimu untuk mencari outlet FotoKita terdekat…");

    navigator.geolocation.getCurrentPosition(
      (pos) => {
        locateBtn.disabled = false;
        const userLatLng = L.latLng(pos.coords.latitude, pos.coords.longitude);

        if (userMarker) {
          userMarker.setLatLng(userLatLng);
        } else {
          userMarker = L.marker(userLatLng, {
            icon: L.divIcon({
              className: "gis-marker-wrapper",
              html: '<div class="gis-user-dot" title="Lokasi kamu saat ini"></div>',
              iconSize: [16, 16],
              iconAnchor: [8, 8],
            }),
          })
            .addTo(map)
            .bindTooltip("Lokasi kamu saat ini", { direction: "top", offset: [0, -8] });
        }

        let nearestId = null;
        let minMeters = Infinity;

        markersById.forEach(({ marker }, id) => {
          const meters = userLatLng.distanceTo(marker.getLatLng());
          const km = (meters / 1000).toFixed(1);
          distancesById.set(id, km);

          const distBadge = section.querySelector(`[data-branch-distance="${id}"]`);
          if (distBadge) {
            distBadge.textContent = `${km} km`;
            distBadge.hidden = false;
          }

          if (meters < minMeters) {
            minMeters = meters;
            nearestId = id;
          }
        });

        if (nearestId) {
          const nearest = markersById.get(nearestId);
          const nearestKm = (minMeters / 1000).toFixed(1);
          showStatus(
            `Outlet terdekat dari lokasimu: ${nearest.properties.name} (sekitar ${nearestKm} km).`,
          );
          focusBranch(nearestId, 14);
        }
      },
      () => {
        locateBtn.disabled = false;
        showStatus(
          "Akses lokasi tidak diizinkan oleh browser. Kamu tetap bisa memilih outlet secara manual pada peta.",
          "error",
        );
      },
      { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 },
    );
  });

  new ResizeObserver(() => {
    map.invalidateSize();
  }).observe(mapEl);
}
