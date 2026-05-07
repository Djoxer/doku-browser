<?php
// Scannt ./docs/ nach .html Dateien — relativ zum Script, funktioniert auf USB, IIS, Apache, PHP Built-in
$docsDir = __DIR__ . '/docs';
$docs = [];

if (is_dir($docsDir)) {
    $files = scandir($docsDir);
    foreach ($files as $file) {
        // Nur .html Files, keine versteckten Dateien
        if (pathinfo($file, PATHINFO_EXTENSION) === 'html' && $file[0] !== '.') {
            // Dateiname ohne Extension als Label, Unterstriche → Leerzeichen
            $label = ucwords(str_replace(['_', '-'], ' ', pathinfo($file, PATHINFO_FILENAME)));
            $docs[] = ['file' => $file, 'label' => $label];
        }
    }
}

$count = count($docs);
$firstDoc = $count > 0 ? 'docs/' . $docs[0]['file'] : '';
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doku-Browser</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;600&family=IBM+Plex+Sans:wght@400;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:        #0a0f1a;
            --topbar-bg: #0d1b2a;
            --border:    #1e3a5f;
            --cyan:      #4fc3f7;
            --green:     #43d685;
            --text:      #c9d6e3;
            --muted:     #5a7a9a;
            --topbar-h:  48px;
        }

        html, body {
            height: 100%;
            background: var(--bg);
            color: var(--text);
            font-family: 'IBM Plex Sans', sans-serif;
        }

        /* ── TOPBAR ─────────────────────────────────────────── */
        #topbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            height: var(--topbar-h);
            background: var(--topbar-bg);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 0 20px;
            z-index: 100;
            /* subtle scanline texture */
            background-image: repeating-linear-gradient(
                0deg,
                transparent,
                transparent 2px,
                rgba(79, 195, 247, 0.015) 2px,
                rgba(79, 195, 247, 0.015) 4px
            );
        }

        /* Titel-Block */
        .bar-title {
            font-family: 'IBM Plex Mono', monospace;
            font-size: 13px;
            font-weight: 600;
            color: var(--cyan);
            letter-spacing: 0.12em;
            text-transform: uppercase;
            white-space: nowrap;
            /* Cyan-Glow */
            text-shadow: 0 0 12px rgba(79, 195, 247, 0.5);
        }

        .bar-title span {
            color: var(--green);
            text-shadow: 0 0 12px rgba(67, 214, 133, 0.5);
        }

        /* Divider */
        .bar-divider {
            width: 1px;
            height: 24px;
            background: var(--border);
            flex-shrink: 0;
        }

        /* Zähler */
        .bar-count {
            font-family: 'IBM Plex Mono', monospace;
            font-size: 11px;
            color: var(--muted);
            white-space: nowrap;
        }

        .bar-count strong {
            color: var(--green);
            font-weight: 600;
        }

        /* Dropdown-Wrapper */
        .bar-select-wrap {
            position: relative;
            flex: 1;
            max-width: 480px;
        }

        /* Custom Select */
        .bar-select-wrap select {
            width: 100%;
            appearance: none;
            -webkit-appearance: none;
            background: rgba(13, 27, 42, 0.9);
            border: 1px solid var(--border);
            border-radius: 3px;
            color: var(--text);
            font-family: 'IBM Plex Mono', monospace;
            font-size: 12px;
            padding: 6px 32px 6px 10px;
            cursor: pointer;
            outline: none;
            transition: border-color 0.15s;
        }

        .bar-select-wrap select:hover,
        .bar-select-wrap select:focus {
            border-color: var(--cyan);
        }

        /* Chevron Icon */
        .bar-select-wrap::after {
            content: '▾';
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--cyan);
            font-size: 12px;
            pointer-events: none;
        }

        /* Empty-State Message */
        .bar-empty {
            font-family: 'IBM Plex Mono', monospace;
            font-size: 12px;
            color: var(--muted);
        }

        /* ── IFRAME ─────────────────────────────────────────── */
        #viewer {
            position: fixed;
            top: var(--topbar-h);
            left: 0; right: 0; bottom: 0;
            width: 100%;
            height: calc(100vh - var(--topbar-h));
            border: none;
            background: var(--bg);
        }

        /* Empty-State Overlay (wenn keine Docs) */
        #empty-overlay {
            position: fixed;
            top: var(--topbar-h);
            left: 0; right: 0; bottom: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 12px;
            color: var(--muted);
            font-family: 'IBM Plex Mono', monospace;
            font-size: 13px;
        }

        #empty-overlay .icon { font-size: 32px; opacity: 0.4; }
    </style>
</head>
<body>

<div id="topbar">
    <div class="bar-title">DOKU<span>://</span>BROWSER</div>
    <div class="bar-divider"></div>
    <div class="bar-count">
        <strong><?= $count ?></strong> <?= $count === 1 ? 'Doc' : 'Docs' ?>
    </div>

    <?php if ($count > 0): ?>
        <div class="bar-divider"></div>
        <div class="bar-select-wrap">
            <select id="docSelect" onchange="loadDoc(this.value)">
                <?php foreach ($docs as $doc): ?>
                    <option value="docs/<?= htmlspecialchars($doc['file']) ?>">
                        <?= htmlspecialchars($doc['label']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    <?php else: ?>
        <div class="bar-empty">— keine Dateien in /docs/ gefunden —</div>
    <?php endif; ?>
</div>

<?php if ($count > 0): ?>
    <iframe
        id="viewer"
        src="<?= htmlspecialchars($firstDoc) ?>"
        title="Dokumentation Viewer"
    ></iframe>
<?php else: ?>
    <div id="empty-overlay">
        <div class="icon">📂</div>
        <div>Lege .html Dateien in den <code>docs/</code> Ordner</div>
    </div>
<?php endif; ?>

<script>
    // Lädt die gewählte Datei in den Iframe — kein Seitenneuladen
    function loadDoc(path) {
        const iframe = document.getElementById('viewer');
        if (iframe) iframe.src = path;
    }
</script>

</body>
</html>