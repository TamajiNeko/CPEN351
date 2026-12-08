<?php
declare(strict_types=1);

$rootDir = __DIR__;
$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');

$ignoredDirs = ['.git', '.github', '.vscode', '.idea', 'node_modules', 'vendor', 'HW1'];
$allowedExts = ['php', 'html', 'htm'];

$directory = new RecursiveDirectoryIterator(
    $rootDir,
    FilesystemIterator::SKIP_DOTS | FilesystemIterator::FOLLOW_SYMLINKS
);

$filter = new RecursiveCallbackFilterIterator(
    $directory,
    static function (SplFileInfo $current) use ($ignoredDirs): bool {
        $name = $current->getFilename();
        if ($name === '' || $name[0] === '.') {
            return false;
        }
        if ($current->isDir()) {
            return !in_array($name, $ignoredDirs, true);
        }
        return true;
    }
);

$iterator = new RecursiveIteratorIterator($filter);
$pages = [];

foreach ($iterator as $fileInfo) {
    if (!$fileInfo->isFile()) {
        continue;
    }

    $ext = strtolower($fileInfo->getExtension());
    if (!in_array($ext, $allowedExts, true)) {
        continue;
    }

    $fullPath = $fileInfo->getPathname();
    $relPath = ltrim(str_replace('\\', '/', substr($fullPath, strlen($rootDir))), '/');

    // Skip the root index itself
    if ($relPath === 'index.php') {
        continue;
    }

    $head = @file_get_contents($fullPath, false, null, 0, 4096);
    $title = '';
    if (is_string($head) && preg_match('/<title[^>]*>(.*?)<\/title>/is', $head, $matches)) {
        $title = trim(html_entity_decode(strip_tags($matches[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }
    if ($title === '') {
        $title = $fileInfo->getBasename('.' . $fileInfo->getExtension());
    }

    $parts = explode('/', $relPath);
    $group = count($parts) > 1 ? $parts[0] : 'Root';
    $encodedPath = implode('/', array_map('rawurlencode', $parts));
    $href = ($basePath !== '' ? $basePath : '') . '/' . $encodedPath;

    $pages[] = [
        'title' => $title,
        'relPath' => $relPath,
        'href' => $href,
        'ext' => strtoupper($ext),
        'group' => $group,
        'mtime' => $fileInfo->getMTime(),
    ];
}

usort($pages, static function (array $a, array $b): int {
    return strnatcasecmp($a['relPath'], $b['relPath']);
});

$grouped = [];
foreach ($pages as $page) {
    $grouped[$page['group']][] = $page;
}

$totalPages = count($pages);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workspace Index</title>
    <link rel="icon" href="<?= htmlspecialchars(($basePath !== '' ? $basePath : '') . '/favicon.ico', ENT_QUOTES, 'UTF-8') ?>">
    <style>
        :root {
            --bg: #ffffff;
            --surface: #f8fafc;
            --border: #e2e8f0;
            --border-hover: #94a3b8;
            --text: #0f172a;
            --muted: #64748b;
            --badge-php-bg: #eef2ff;
            --badge-php-text: #4338ca;
            --badge-html-bg: #ecfdf5;
            --badge-html-text: #047857;
            --accent: #0f172a;
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --bg: #09090b;
                --surface: #18181b;
                --border: #27272a;
                --border-hover: #52525b;
                --text: #fafafa;
                --muted: #a1a1aa;
                --badge-php-bg: rgba(99, 102, 241, 0.16);
                --badge-php-text: #a5b4fc;
                --badge-html-bg: rgba(16, 185, 129, 0.16);
                --badge-html-text: #6ee7b7;
                --accent: #fafafa;
            }
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100dvh;
            background: var(--bg);
            color: var(--text);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Inter, sans-serif;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        .container {
            max-width: 820px;
            margin: 0 auto;
            padding: 3rem 1.25rem 4rem;
        }

        header {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1rem;
            padding-bottom: 1.25rem;
            border-bottom: 1px solid var(--border);
        }

        h1 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 600;
            letter-spacing: -0.02em;
        }

        .subtitle {
            margin: 0.25rem 0 0;
            font-size: 0.875rem;
            color: var(--muted);
        }

        .search-wrap {
            margin-top: 1.25rem;
        }

        .search-input {
            width: 100%;
            padding: 0.625rem 0.875rem;
            border: 1px solid var(--border);
            border-radius: 0.5rem;
            background: var(--surface);
            color: var(--text);
            font-size: 0.875rem;
            outline: none;
            transition: border-color 0.15s ease;
        }

        .search-input:focus {
            border-color: var(--accent);
        }

        .group {
            margin-top: 2rem;
        }

        .group-title {
            margin: 0 0 0.75rem;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--muted);
        }

        .list {
            display: grid;
            gap: 0.625rem;
        }

        .card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 0.875rem 1rem;
            border: 1px solid var(--border);
            border-radius: 0.625rem;
            background: var(--surface);
            text-decoration: none;
            color: inherit;
            transition: border-color 0.15s ease, transform 0.15s ease;
        }

        .card:hover {
            border-color: var(--border-hover);
            transform: translateY(-1px);
        }

        .card-main {
            min-width: 0;
        }

        .card-title {
            font-size: 0.9375rem;
            font-weight: 500;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .card-path {
            margin-top: 0.15rem;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.75rem;
            color: var(--muted);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .card-meta {
            display: flex;
            align-items: center;
            gap: 0.625rem;
            flex-shrink: 0;
        }

        .badge {
            padding: 0.15rem 0.5rem;
            border-radius: 9999px;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.6875rem;
            font-weight: 600;
        }

        .badge-php {
            background: var(--badge-php-bg);
            color: var(--badge-php-text);
        }

        .badge-html,
        .badge-htm {
            background: var(--badge-html-bg);
            color: var(--badge-html-text);
        }

        .date {
            font-size: 0.75rem;
            color: var(--muted);
            font-variant-numeric: tabular-nums;
        }

        .empty {
            margin-top: 2rem;
            padding: 2rem;
            text-align: center;
            border: 1px dashed var(--border);
            border-radius: 0.625rem;
            color: var(--muted);
            font-size: 0.875rem;
        }

        @media (max-width: 520px) {
            .date {
                display: none;
            }
        }
    </style>
</head>
<body>
    <main class="container">
        <header>
            <div>
                <h1>Workspace Index</h1>
                <p class="subtitle">Auto-mapped <?= $totalPages ?> <?= $totalPages === 1 ? 'page' : 'pages' ?> from root directory</p>
            </div>
        </header>

        <?php if ($totalPages > 0): ?>
            <div class="search-wrap">
                <input
                    type="search"
                    id="filter"
                    class="search-input"
                    placeholder="Filter by title or path..."
                    aria-label="Filter pages"
                >
            </div>

            <div id="groups">
                <?php foreach ($grouped as $groupName => $items): ?>
                    <section class="group" data-group>
                        <h2 class="group-title"><?= htmlspecialchars($groupName, ENT_QUOTES, 'UTF-8') ?></h2>
                        <div class="list">
                            <?php foreach ($items as $item): ?>
                                <?php $badgeClass = 'badge-' . strtolower($item['ext']); ?>
                                <a
                                    class="card"
                                    href="<?= htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-search="<?= htmlspecialchars(strtolower($item['title'] . ' ' . $item['relPath']), ENT_QUOTES, 'UTF-8') ?>"
                                >
                                    <div class="card-main">
                                        <div class="card-title"><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></div>
                                        <div class="card-path"><?= htmlspecialchars($item['relPath'], ENT_QUOTES, 'UTF-8') ?></div>
                                    </div>
                                    <div class="card-meta">
                                        <span class="date"><?= date('Y-m-d', $item['mtime']) ?></span>
                                        <span class="badge <?= htmlspecialchars($badgeClass, ENT_QUOTES, 'UTF-8') ?>">
                                            <?= htmlspecialchars($item['ext'], ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endforeach; ?>
            </div>
            <div id="no-results" class="empty" hidden>No matching pages found.</div>
        <?php else: ?>
            <div class="empty">No HTML or PHP pages found in this workspace.</div>
        <?php endif; ?>
    </main>

    <script>
        const filterInput = document.getElementById('filter');
        if (filterInput) {
            const cards = Array.from(document.querySelectorAll('.card'));
            const groups = Array.from(document.querySelectorAll('[data-group]'));
            const noResults = document.getElementById('no-results');

            filterInput.addEventListener('input', () => {
                const query = filterInput.value.trim().toLowerCase();
                let visibleCount = 0;

                for (const card of cards) {
                    const match = query === '' || card.dataset.search.includes(query);
                    card.hidden = !match;
                    if (match) visibleCount++;
                }

                for (const group of groups) {
                    const hasVisible = group.querySelector('.card:not([hidden])') !== null;
                    group.hidden = !hasVisible;
                }

                if (noResults) {
                    noResults.hidden = visibleCount > 0;
                }
            });
        }
    </script>
</body>
</html>
