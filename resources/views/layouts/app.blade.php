<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIPINJAM — Sistem Peminjaman Ruang & Fasilitas Kampus')</title>
    @include('layouts._design-tokens')
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="min-h-screen bg-[#F8FAFC] text-[#0F172A] antialiased">
    @hasSection('fullbleed')
        @yield('content')
    @elseif (auth()->check() && auth()->user()->isAdmin())
        <x-layouts.admin-shell :user="auth()->user()">
            @yield('content')
        </x-layouts.admin-shell>
    @else
        <x-layouts.borrower-shell :user="auth()->user()">
            @yield('content')
        </x-layouts.borrower-shell>
    @endif

    <script>
        // Progressive fallback for browsers without <dialog closedby="any">
        if (typeof HTMLDialogElement !== 'undefined' && !('closedBy' in HTMLDialogElement.prototype)) {
            const isOutsideDialog = (e, dialog) => {
                const r = dialog.getBoundingClientRect();
                return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
            };
            document.querySelectorAll('dialog[closedby="any"]').forEach((dialog) => {
                let pressedOutside = false;
                dialog.addEventListener('pointerdown', (e) => { pressedOutside = isOutsideDialog(e, dialog); });
                dialog.addEventListener('pointerup', (e) => {
                    if (pressedOutside && isOutsideDialog(e, dialog)) dialog.close();
                });
            });
        }

        // Loading feedback on mutating form submissions
        document.addEventListener('submit', (event) => {
            const form = event.target;
            if (!(form instanceof HTMLFormElement)) return;
            const method = (form.getAttribute('method') || 'GET').toUpperCase();
            if (method === 'GET') return;

            const submitBtn = event.submitter || form.querySelector('button[type="submit"]');
            if (submitBtn instanceof HTMLButtonElement && !submitBtn.disabled) {
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-75', 'cursor-wait');
                if (!submitBtn.dataset.loadingApplied) {
                    submitBtn.dataset.loadingApplied = '1';
                    submitBtn.innerHTML = '<span class="inline-block w-3.5 h-3.5 border-2 border-current border-t-transparent rounded-full animate-spin mr-1.5 align-middle"></span>' + submitBtn.textContent.trim();
                }
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
