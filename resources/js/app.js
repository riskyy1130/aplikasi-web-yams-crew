document.addEventListener('DOMContentLoaded', () => {
    // 1. Mobile sidebar drawer
    const drawer = document.getElementById('mobile-drawer');
    const openBtns = document.querySelectorAll('[data-drawer-open]');
    const closeBtns = document.querySelectorAll('[data-drawer-close]');

    const setDrawer = (open) => {
        if (!drawer) return;
        drawer.classList.toggle('hidden', !open);
        document.body.classList.toggle('overflow-hidden', open);
    };

    openBtns.forEach((btn) => btn.addEventListener('click', () => setDrawer(true)));
    closeBtns.forEach((btn) => btn.addEventListener('click', () => setDrawer(false)));

    // 2. Dismissible alerts
    document.querySelectorAll('[data-dismiss]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = btn.closest('[data-alert]');
            if (target) target.remove();
        });
    });

    // 3. Password visibility toggles
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-toggle-password');
            const input = targetId ? document.getElementById(targetId) : null;
            if (!input) return;

            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';

            const eyeOpen = btn.querySelector('[data-eye-open]');
            const eyeOff = btn.querySelector('[data-eye-off]');
            if (eyeOpen && eyeOff) {
                eyeOpen.classList.toggle('hidden', isPassword);
                eyeOff.classList.toggle('hidden', !isPassword);
            }
            btn.setAttribute('aria-pressed', String(isPassword));
        });
    });

    // 4. Generic modal controls (e.g., D04 Tolak Pengajuan modal)
    const openModal = (id) => {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        const focusable = modal.querySelector('textarea, input, button');
        if (focusable) focusable.focus();
    };

    const closeModal = (modal) => {
        if (!modal) return;
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    };

    document.querySelectorAll('[data-modal-open]').forEach((btn) => {
        btn.addEventListener('click', () => openModal(btn.getAttribute('data-modal-open')));
    });

    document.querySelectorAll('[data-modal-close]').forEach((btn) => {
        btn.addEventListener('click', () => closeModal(btn.closest('[data-modal]')));
    });

    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        setDrawer(false);
        document.querySelectorAll('[data-modal]:not(.hidden)').forEach((modal) => closeModal(modal));
    });

    // 5. Room index Card / Table view switcher
    const roomGrid = document.getElementById('rooms-view-grid');
    const roomTable = document.getElementById('rooms-view-table');
    const viewButtons = document.querySelectorAll('[data-room-view]');

    if (roomGrid && roomTable && viewButtons.length) {
        const applyRoomView = (mode) => {
            const isTable = mode === 'table';
            roomGrid.classList.toggle('hidden', isTable);
            roomTable.classList.toggle('hidden', !isTable);

            viewButtons.forEach((btn) => {
                const active = btn.getAttribute('data-room-view') === mode;
                btn.classList.toggle('bg-[#2563EB]', active);
                btn.classList.toggle('text-white', active);
                btn.classList.toggle('shadow-sm', active);
                btn.classList.toggle('text-[#64748B]', !active);
                btn.classList.toggle('hover:text-[#0F172A]', !active);
                btn.setAttribute('aria-pressed', String(active));
            });

            try {
                localStorage.setItem('sipinjam_room_view', mode);
            } catch {
                // Ignore storage errors in private browsing
            }
        };

        let initialView = 'grid';
        try {
            const saved = localStorage.getItem('sipinjam_room_view');
            if (saved === 'table' || saved === 'grid') initialView = saved;
        } catch {
            // Ignore storage errors
        }
        applyRoomView(initialView);

        viewButtons.forEach((btn) => {
            btn.addEventListener('click', () => applyRoomView(btn.getAttribute('data-room-view')));
        });
    }

    // 6. Bookings index quick client-side search (complements backend status filter)
    const bookingSearch = document.querySelector('[data-booking-search]');
    if (bookingSearch) {
        const items = document.querySelectorAll('[data-booking-item]');
        const emptySearch = document.getElementById('booking-search-empty');
        const countEl = document.getElementById('booking-visible-count');

        bookingSearch.addEventListener('input', () => {
            const q = bookingSearch.value.trim().toLowerCase();
            const seenIds = new Set();

            items.forEach((el) => {
                const haystack = (el.getAttribute('data-search-text') || '').toLowerCase();
                const match = !q || haystack.includes(q);
                el.classList.toggle('hidden', !match);
                if (match) {
                    const id = el.getAttribute('data-booking-id');
                    if (id) seenIds.add(id);
                }
            });

            if (countEl) countEl.textContent = String(seenIds.size);
            if (emptySearch) {
                emptySearch.classList.toggle('hidden', seenIds.size > 0 || items.length === 0);
            }
        });
    }

    // 7. Live summary panel on booking create / edit form
    const bookingForm = document.querySelector('[data-booking-form]');
    if (bookingForm) {
        const roomSelect = bookingForm.querySelector('#room_id');
        const dateInput = bookingForm.querySelector('#booking_date');
        const startInput = bookingForm.querySelector('#start_time');
        const endInput = bookingForm.querySelector('#end_time');
        const participantsInput = bookingForm.querySelector('#participants');

        const sumRoom = document.getElementById('summary-room-name');
        const sumCap = document.getElementById('summary-room-capacity');
        const sumLoc = document.getElementById('summary-room-location');
        const sumDate = document.getElementById('summary-booking-date');
        const sumTime = document.getElementById('summary-booking-time');
        const sumPart = document.getElementById('summary-booking-participants');

        const updateSummary = () => {
            if (roomSelect) {
                const opt = roomSelect.options[roomSelect.selectedIndex];
                if (opt && opt.value) {
                    if (sumRoom) sumRoom.textContent = opt.dataset.name || opt.textContent.trim();
                    if (sumCap) sumCap.textContent = opt.dataset.capacity ? `${opt.dataset.capacity} orang` : '-';
                    if (sumLoc) sumLoc.textContent = opt.dataset.location || '-';
                } else {
                    if (sumRoom) sumRoom.textContent = 'Belum dipilih';
                    if (sumCap) sumCap.textContent = '-';
                    if (sumLoc) sumLoc.textContent = '-';
                }
            }
            if (sumDate && dateInput) {
                sumDate.textContent = dateInput.value || '-';
            }
            if (sumTime && startInput && endInput) {
                const s = startInput.value ? startInput.value.slice(0, 5) : '';
                const e = endInput.value ? endInput.value.slice(0, 5) : '';
                sumTime.textContent = s && e ? `${s} – ${e}` : (s || e || '-');
            }
            if (sumPart && participantsInput) {
                sumPart.textContent = participantsInput.value ? `${participantsInput.value} orang` : '-';
            }
        };

        [roomSelect, dateInput, startInput, endInput, participantsInput].forEach((el) => {
            if (el) {
                el.addEventListener('change', updateSummary);
                el.addEventListener('input', updateSummary);
            }
        });
        updateSummary();
    }
});
