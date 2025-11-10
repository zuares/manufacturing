<script>
    document.addEventListener('DOMContentLoaded', () => {
        const tableBody = document.querySelector('#itemBody');
        const loaderBox = document.querySelector('#scrollLoader');
        let nextPageEl = document.querySelector('#nextPageUrl');
        let nextPage = nextPageEl ? nextPageEl.dataset.url : null;
        let isLoading = false;

        const getTrigger = () => document.querySelector('#loadTrigger');
        if (!getTrigger()) return;

        const observer = new IntersectionObserver(async (entries) => {
            if (!entries[0].isIntersecting || isLoading || !nextPage) return;
            isLoading = true;

            loaderBox.innerHTML =
                '<div class="spinner-border text-light" role="status" style="width:1.5rem;height:1.5rem"></div>';

            try {
                const res = await fetch(nextPage, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                const html = await res.text();

                const temp = document.createElement('div');
                temp.innerHTML = html;

                const newBody = temp.querySelector('#itemBody');
                const newNext = temp.querySelector('#nextPageUrl');

                if (newBody) {
                    newBody.querySelectorAll('tr').forEach(tr => tableBody.appendChild(tr));
                }

                nextPage = newNext && newNext.dataset.url ? newNext.dataset.url : null;

                if (!nextPage) {
                    loaderBox.innerHTML =
                        '<span class="text-muted small">Semua data sudah ditampilkan.</span>';
                    observer.disconnect();
                } else {
                    loaderBox.innerHTML = '<div id="loadTrigger">Memuat data berikutnya...</div>';
                    observer.observe(getTrigger());
                }
            } catch (e) {
                loaderBox.innerHTML = '<div class="text-danger small">Gagal memuat data.</div>';
            } finally {
                isLoading = false;
            }
        }, {
            threshold: 1.0
        });

        observer.observe(getTrigger());
    });
</script>
