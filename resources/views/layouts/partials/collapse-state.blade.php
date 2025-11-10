<script>
    (function() {
        const ATTR = 'data-persist-collapse';
        const KEY = (id) => 'collapse:' + id;

        // default awal opsional — tambah sesuai kebutuhan id collapsible kamu
        const DEFAULTS = {
            navPesanan: 'show',
            navPembelian: 'hide',
            navProduksi: 'hide',
            mPesanan: 'show',
            mPembelian: 'hide',
            mProduksi: 'hide',
        };

        function ensureBootstrap() {
            if (!window.bootstrap || !bootstrap.Collapse || !bootstrap.Offcanvas) {
                console.warn('[persist-collapse] Bootstrap Collapse/Offcanvas not found.');
                return false;
            }
            return true;
        }

        function desiredState(id) {
            const saved = localStorage.getItem(KEY(id));
            return saved || DEFAULTS[id] || 'hide';
        }

        function setAriaExpanded(id, isOpen) {
            const sel =
                `[data-bs-toggle="collapse"][href="#${id}"],[data-bs-toggle="collapse"][data-bs-target="#${id}"]`;
            document.querySelectorAll(sel).forEach((t) => t.setAttribute('aria-expanded', isOpen ? 'true' :
                'false'));
        }

        function initOneCollapse(el) {
            const id = el.id;
            if (!id) return;

            // pastikan class collapse ada
            el.classList.add('collapse');

            const wantShow = desiredState(id) === 'show';
            el.classList.toggle('show', wantShow);
            setAriaExpanded(id, wantShow);

            // buat instance tanpa auto-toggle
            bootstrap.Collapse.getOrCreateInstance(el, {
                toggle: false
            });

            // simpan state saat berubah
            el.addEventListener('shown.bs.collapse', () => {
                localStorage.setItem(KEY(id), 'show');
                setAriaExpanded(id, true);
            });
            el.addEventListener('hidden.bs.collapse', () => {
                localStorage.setItem(KEY(id), 'hide');
                setAriaExpanded(id, false);
            });

            // tampilkan setelah init biar nggak flicker
            el.style.visibility = 'visible';
        }

        // --- NEW: handler klik link offcanvas (mobile) ---
        function initOffcanvasLinkNavigation() {
            document.addEventListener('click', function(e) {
                const a = e.target.closest('.offcanvas a.nav-link[href]');
                if (!a) return;

                const href = a.getAttribute('href') || '';
                // Abaikan link toggle collapse (#id) / kosong
                if (!href || href.startsWith('#')) return;

                // Kalau ini link ke halaman lain: tutup offcanvas dulu, baru navigate
                e.preventDefault();

                const off = e.target.closest('.offcanvas');
                if (off) {
                    const inst = bootstrap.Offcanvas.getOrCreateInstance(off);
                    off.addEventListener('hidden.bs.offcanvas', () => {
                        // gunakan assign agar masuk ke history (bisa back)
                        window.location.assign(href);
                    }, {
                        once: true
                    });
                    inst.hide();
                } else {
                    // fallback kalau tidak dalam offcanvas
                    window.location.assign(href);
                }
            }, true);
        }

        document.addEventListener('DOMContentLoaded', () => {
            if (!ensureBootstrap()) return;

            // target semua collapse yang ingin dipersist
            const targets = document.querySelectorAll('.collapse[' + ATTR + '], [' + ATTR +
                '].collapse, [' + ATTR + ']');

            // anti-flicker: sembunyikan dulu
            targets.forEach((el) => {
                el.style.visibility = 'hidden';
            });

            // init collapses
            targets.forEach(initOneCollapse);

            // init offcanvas link navigation (mobile)
            initOffcanvasLinkNavigation();
        });
    })();
</script>
