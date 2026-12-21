(() => {
    'use strict';

    const root = document.querySelector('.tm-page-orders');
    if (!root) return;

    const scope = root.closest('.tm-redesign') || document;
    const dialog = scope.querySelector('#tmPickupMapDialog');
    const canvas = scope.querySelector('#tmPickupMapCanvas');
    if (!dialog || !canvas) return;

    const dataEl = scope.querySelector('#tmPickupPointsData');
    let points = [];
    try {
        points = JSON.parse(dataEl?.textContent || '[]');
    } catch (error) {
        points = [];
    }
    if (!Array.isArray(points) || points.length === 0) return;

    const infoName = dialog.querySelector('[data-pickup-map-name]');
    const infoAddress = dialog.querySelector('[data-pickup-map-address]');
    const infoHours = dialog.querySelector('[data-pickup-map-hours]');

    let map = null;
    let markerLayer = null;

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, (char) => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;',
        }[char]));
    }

    function createIcon(active) {
        if (!window.L) return null;
        return window.L.divIcon({
            className: `tm-pickup-pin${active ? ' tm-pickup-pin--active' : ''}`,
            html: '<span class="tm-pickup-pin__inner"></span>',
            iconSize: [30, 38],
            iconAnchor: [15, 36],
            popupAnchor: [0, -32],
        });
    }

    function ensureMap() {
        if (!window.L) return null;
        if (map) return map;

        map = window.L.map(canvas, {
            scrollWheelZoom: false,
        });

        window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a> contributors',
        }).addTo(map);

        return map;
    }

    function renderMap(activePoint) {
        const currentMap = ensureMap();
        if (!currentMap) {
            canvas.innerHTML = '<div class="tm-pickup-map__fallback">Карта временно недоступна. Адрес пункта выдачи указан выше.</div>';
            return;
        }

        currentMap.invalidateSize();
        if (markerLayer) markerLayer.remove();

        let activeMarker = null;
        const markers = points.map((point) => {
            const lat = Number(point.lat);
            const lng = Number(point.lng);
            if (!Number.isFinite(lat) || !Number.isFinite(lng)) return null;

            const active = String(point.id) === String(activePoint.id);
            const marker = window.L.marker([lat, lng], {
                icon: createIcon(active),
                title: `${point.name} — ${point.district}`,
                zIndexOffset: active ? 1000 : 0,
            });

            marker.bindPopup(
                `<div class="tm-pickup-popup">` +
                    `<strong>${escapeHtml(point.name)}</strong>` +
                    `<span>${escapeHtml(point.district)}</span>` +
                    `<span>${escapeHtml(point.address)}</span>` +
                    `<span>${escapeHtml(point.hours)}</span>` +
                `</div>`
            );

            if (active) activeMarker = marker;
            return marker;
        }).filter(Boolean);

        markerLayer = window.L.layerGroup(markers).addTo(currentMap);

        const sameRegion = points.filter((point) => (
            Number(point.region_id) === Number(activePoint.region_id)
            && Number.isFinite(Number(point.lat))
            && Number.isFinite(Number(point.lng))
        ));

        if (sameRegion.length > 1) {
            const bounds = window.L.latLngBounds(
                sameRegion.map((point) => [Number(point.lat), Number(point.lng)])
            );
            currentMap.fitBounds(bounds.pad(0.35), { maxZoom: 14, animate: false });
        } else {
            currentMap.setView([Number(activePoint.lat), Number(activePoint.lng)], 14, { animate: false });
        }

        if (activeMarker) activeMarker.openPopup();
    }

    function fillInfo(point) {
        if (infoName) infoName.textContent = point.name || '';
        if (infoAddress) infoAddress.textContent = [point.district, point.address].filter(Boolean).join(' · ');
        if (infoHours) infoHours.textContent = [point.hours, point.phone].filter(Boolean).join(' · ');
    }

    function openMap(pointId) {
        const point = points.find((item) => String(item.id) === String(pointId)) || points[0];
        if (!point) return;

        fillInfo(point);
        if (!dialog.open) {
            if (typeof dialog.showModal === 'function') {
                dialog.showModal();
            } else {
                dialog.setAttribute('open', '');
            }
        }

        window.requestAnimationFrame(() => {
            window.requestAnimationFrame(() => renderMap(point));
        });
    }

    root.querySelectorAll('[data-pickup-map-open]').forEach((button) => {
        button.addEventListener('click', (event) => {
            event.preventDefault();
            openMap(button.dataset.pointId);
        });
    });
})();
