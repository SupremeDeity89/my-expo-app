<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Flashcards')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #1F3A5F;
            --muted: #5F7390;
            --desk: #E4ECF5;
            --paper: #FFFFFF;
            --rule: #CBD9EA;
            --margin: #D64545;
            --ok: #2E7D5B;
            --radius: 6px;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; background: var(--desk); color: var(--ink);
            font-family: 'Instrument Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
            line-height: 1.5;
        }
        h1, h2, h3 { margin: 0; line-height: 1.2; }
        a { color: var(--ink); font-weight: 600; }
        :focus-visible { outline: 3px solid var(--ink); outline-offset: 2px; }

        /* The index card: red rule under the title row, like the real thing. */
        .sheet {
            background: var(--paper); border: 1px solid var(--rule); border-radius: var(--radius);
            box-shadow: 0 6px 0 -1px var(--paper), 0 7px 0 0 var(--rule);
        }
        .sheet-head { padding: 22px 28px 14px; border-bottom: 2px solid var(--margin); }
        .sheet-head h1, .sheet-head h2 { font-size: 1.5rem; font-weight: 700; }
        .sheet-head p { margin: 4px 0 0; color: var(--muted); font-size: .95rem; }
        .sheet-body { padding: 22px 28px 28px; }

        label { display: block; font-weight: 600; font-size: .92rem; margin: 0 0 6px; }
        input, textarea {
            width: 100%; font: inherit; color: var(--ink); background: #fff;
            border: 1px solid var(--rule); border-radius: var(--radius); padding: 10px 12px;
            margin-bottom: 16px;
        }
        textarea { min-height: 84px; resize: vertical; }
        input:focus, textarea:focus { border-color: var(--ink); outline: none; box-shadow: 0 0 0 3px #1F3A5F26; }
        .field-error { color: var(--margin); font-size: .88rem; margin: -10px 0 14px; }

        button, .btn {
            font: inherit; font-weight: 600; cursor: pointer; border-radius: var(--radius);
            border: 1px solid var(--ink); background: var(--ink); color: #fff; padding: 10px 18px;
        }
        button:disabled { opacity: .55; cursor: not-allowed; }
        .btn-ghost { background: transparent; color: var(--ink); }
        .btn-small { padding: 5px 10px; font-size: .85rem; }
        .btn-danger { background: transparent; color: var(--margin); border-color: var(--margin); }
        .btn-block { width: 100%; }

        .notice {
            background: #E9F5EF; border: 1px solid #B8DCC8; color: var(--ok);
            padding: 10px 14px; border-radius: var(--radius); margin-bottom: 18px; font-weight: 500;
        }
        .alt { margin: 18px 0 0; text-align: center; color: var(--muted); font-size: .95rem; }

        /* Auth pages */
        .auth { min-height: 100vh; display: grid; place-items: center; padding: 24px 16px; }
        .auth .sheet { width: min(440px, 100%); }

        /* Dashboard */
        .topbar {
            display: flex; justify-content: space-between; align-items: center; gap: 12px;
            padding: 16px clamp(16px, 4vw, 40px); border-bottom: 1px solid var(--rule); background: var(--paper);
        }
        .topbar strong { font-size: 1.15rem; }
        .topbar form { margin: 0; display: flex; align-items: center; gap: 14px; }
        .layout {
            display: grid; grid-template-columns: minmax(280px, 360px) 1fr; gap: 32px;
            padding: 32px clamp(16px, 4vw, 40px); max-width: 1180px; margin: 0 auto; align-items: start;
        }
        @media (max-width: 800px) { .layout { grid-template-columns: 1fr; } }
        .summary { margin: 0 0 24px; color: var(--muted); }
        .deck { margin-bottom: 34px; }
        .deck-tab {
            display: inline-block; background: var(--paper); border: 1px solid var(--rule); border-bottom: 0;
            border-radius: var(--radius) var(--radius) 0 0; padding: 6px 16px; font-weight: 700; margin-left: 16px;
        }
        .deck-tab span { color: var(--muted); font-weight: 500; margin-left: 8px; }
        .deck-cards { background: var(--paper); border: 1px solid var(--rule); border-radius: var(--radius); }
        .card { padding: 16px 20px; border-bottom: 1px solid var(--rule); }
        .card:last-child { border-bottom: 0; }
        .card.done .q { text-decoration: line-through; text-decoration-color: var(--ok); }
        .q { font-weight: 600; margin: 0 0 4px; white-space: pre-wrap; }
        .a { margin: 0 0 12px; color: var(--muted); white-space: pre-wrap; }
        .actions { display: flex; gap: 8px; align-items: center; }
        .actions form { margin: 0; }
        .badge { color: var(--ok); font-weight: 600; font-size: .85rem; }
        .empty { padding: 36px 28px; text-align: center; color: var(--muted); }
    </style>
</head>
<body>
    @yield('content')

    <script>
        // Restore buttons if the page is ever shown from the back/forward cache.
        window.addEventListener('pageshow', function (e) {
            if (e.persisted) {
                document.querySelectorAll('button[type=submit]').forEach(function (b) { b.disabled = false; });
            }
        });
    </script>
</body>
</html>