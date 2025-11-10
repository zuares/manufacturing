<style>
    :root {
        --bg: #0b1220;
        --card: #0e1525;
        --muted: #9aa4b2;
        --text: #e6ebf1;
        --line: #172133;
        --brand: #60a5fa;
        --topbar-h: 64px;
        --sidebar-w: 280px;
    }

    html,
    body {
        height: 100%
    }

    body {
        background: var(--bg);
        color: var(--text)
    }

    .card {
        background: var(--card);
        border-color: var(--line)
    }

    .topbar {
        background: rgba(14, 21, 37, .9);
        backdrop-filter: blur(8px);
        border-bottom: 1px solid var(--line);
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1030;
        height: var(--topbar-h)
    }

    .with-topbar {
        padding-top: var(--topbar-h)
    }

    .sidebar {
        background: linear-gradient(180deg, #0e1525, #0b1220);
        border-right: 1px solid var(--line);
        width: 260px;
    }

    @media (min-width:992px) {
        .sidebar.desktop-fixed {
            position: fixed;
            top: var(--topbar-h);
            left: 0;
            width: var(--sidebar-w);
            height: calc(100dvh - var(--topbar-h));
            overflow-y: auto
        }

        .content-wrap {
            margin-left: var(--sidebar-w);
            padding: 1rem 1.25rem 2rem
        }
    }

    .brand {
        font-weight: 700;
        letter-spacing: .3px
    }

    .nav-link {
        color: var(--text);
        opacity: .9;
        border-radius: .6rem;
        padding: .55rem .75rem
    }

    .nav-link:hover {
        opacity: 1;
        background: #141d31
    }

    .nav-group-title {
        font-size: .8rem;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: .08em;
        margin: 1rem .25rem .5rem
    }

    .collapse .nav-link {
        padding-left: 2.25rem
    }

    .offcanvas.sidebar {
        width: var(--sidebar-w)
    }

    .active-soft {
        background: rgba(96, 165, 250, .15);
        outline: 1px solid rgba(96, 165, 250, .25)
    }

    .table thead th {
        position: sticky;
        top: 0;
        background: #0f172a;
        z-index: 1
    }

    /* anti-kedip collapse; dikontrol ulang oleh JS saat init */
    .collapse {
        visibility: hidden
    }

    .collapse.show {
        visibility: visible
    }

    /* <- fix typo */

    .sidebar {
        background: var(--panel, #0b1220);
        border-right: 1px solid var(--line, rgba(255, 255, 255, .08))
    }

    .sidebar .brand {
        font-weight: 700;
        letter-spacing: .3px
    }

    .sidebar nav {
        --pad-x: .5rem;
        --radius: 12px
    }

    .sidebar .nav-link {
        display: flex;
        align-items: center;
        gap: .5rem;
        padding: .5rem .6rem;
        border-radius: var(--radius);
        color: var(--text, #dbe8ff);
        opacity: .9
    }

    .sidebar .nav-link:hover {
        background: rgba(255, 255, 255, .04);
        opacity: 1
    }

    .sidebar .nav-link:focus-visible {
        outline: 2px solid var(--brand);
        outline-offset: 2px
    }

    .sidebar .nav-link .chev {
        margin-left: auto;
        transition: transform .2s ease;
        opacity: .7
    }

    .sidebar .nav-link[aria-expanded="true"] .chev {
        transform: rotate(180deg)
    }

    .sidebar .nav-group-title {
        color: var(--muted, #89a3c7);
        font-size: .72rem;
        letter-spacing: .08em;
        text-transform: uppercase;
        padding: .4rem .6rem;
        margin-top: .75rem
    }

    .sidebar .sub {
        padding-left: .25rem
    }

    .sidebar .sub .nav-link {
        padding-left: 2rem
    }

    .sidebar .scroll-area {
        overflow: auto;
        scrollbar-gutter: stable
    }

    .sidebar .scroll-area::-webkit-scrollbar {
        width: 8px
    }

    .sidebar .scroll-area::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, .08);
        border-radius: 999px
    }

    .is-active {
        font-weight: 700
    }

    .divider {
        height: 1px;
        margin: .5rem .6rem;
        background: var(--line, rgba(255, 255, 255, .08))
    }
</style>
