<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    :root {
        --sp-font-sans: 'Inter', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        --sp-bg: #F8FAFC;
        --sp-surface: #FFFFFF;
        --sp-ink: #0F172A;
        --sp-muted: #64748B;
        --sp-subtle: #94A3B8;
        --sp-border: #E2E8F0;
        --sp-primary: #2563EB;
        --sp-primary-hover: #1D4ED8;
        --sp-primary-soft: #EFF6FF;
        --sp-admin-bg: #0F172A;
        --sp-admin-surface: #1E293B;
        --sp-admin-accent: #7C3AED;
        --sp-admin-accent-hover: #6D28D9;
        --sp-admin-soft: #F5F3FF;
        --sp-danger: #DC2626;
    }

    body {
        font-family: var(--sp-font-sans);
        background-color: var(--sp-bg);
        color: var(--sp-ink);
    }

    dialog.sp-dialog:modal {
        overscroll-behavior: contain;
        margin: auto;
        max-width: calc(100vw - 2rem);
        max-height: calc(100dvh - 2rem);
    }

    dialog.sp-dialog::backdrop {
        overflow: hidden;
        overscroll-behavior: contain;
        background: rgba(15, 23, 42, 0.45);
        backdrop-filter: blur(3px);
    }

    dialog.sp-drawer:modal {
        overscroll-behavior: contain;
        inset: 0 auto 0 0;
        margin: 0;
        height: 100svh;
        max-height: 100svh;
        max-width: min(20rem, 85vw);
        width: 100%;
        border: 0;
        padding: 0;
        background: transparent;
    }

    dialog.sp-drawer::backdrop {
        overflow: hidden;
        overscroll-behavior: contain;
        background: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(3px);
    }
</style>
