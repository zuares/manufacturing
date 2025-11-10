<script>
    (function() {
        const nextEl = document.getElementById('nextPageUrl');
        const bodyEl = document.getElementById('itemBody');
        const trigger = document.getElementById('loadTrigger');

        if (!trigger || !nextEl) return;

        const io = new IntersectionObserver(async entries => {
            if (!entries[0].isIntersecting) return;
            const url = nextEl.dataset.url;
            if (!url) return;

            // hentikan dulu supaya tidak double load
            nextEl.dataset.url = '';

            try {
                const res = await fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                const html = await res.text();
                // ambil hanya <tr> dari response (render blade index yang sama)
                const tmp = document.createElement('div');
                tmp.innerHTML = html;

                const newRows = tmp.querySelectorAll('#itemBody > tr');
                newRows.forEach(tr => bodyEl.appendChild(tr));

                const next = tmp.querySelector('#nextPageUrl')?.dataset.url || '';
                nextEl.dataset.url = next;

                if (!next) trigger.remove();
            } catch (e) {
                console.error(e);
            }
        }, {
            rootMargin: '400px'
        });

        io.observe(trigger);
    })();
</script>
