<?php
$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');

$currencies = [
    'THB' => ['rate' => '1',     'name' => 'Thai Baht'],
    'USD' => ['rate' => '0.03',  'name' => 'US Dollar'],
    'JPY' => ['rate' => '4.5',   'name' => 'Japanese Yen'],
    'EUR' => ['rate' => '0.027', 'name' => 'Euro'],
    'GBP' => ['rate' => '0.023', 'name' => 'British Pound'],
    'HKD' => ['rate' => '0.23',  'name' => 'Hong Kong Dollar'],
    'SGD' => ['rate' => '0.04',  'name' => 'Singapore Dollar'],
    'CNY' => ['rate' => '0.21',  'name' => 'Chinese Yuan'],
];

$amountRaw = trim((string)($_POST['amount'] ?? ''));
$fromRaw = (string)($_POST['from_currency'] ?? '1');
$toRaw = (string)($_POST['to_currency'] ?? '0.03');

// Single-line math formula relative to THB = 1 (no if-else / switch-case)
$ans = ($amountRaw !== '' && is_numeric($amountRaw))
    ? number_format((float)$amountRaw * ((float)$toRaw / (float)$fromRaw), 2, '.', ',')
    : '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Currency Converter — Lab 02</title>
    <link rel="icon" href="../favicon.ico">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                },
            },
        };
    </script>
</head>

<body class="min-h-dvh bg-white text-slate-950 font-sans antialiased">
    <div class="min-h-dvh lg:h-dvh lg:overflow-hidden grid lg:grid-cols-[1.15fr_1fr]">
        <!-- Left: Editorial Visual Panel -->
        <aside class="hidden lg:block relative h-dvh overflow-hidden bg-stone-100">
            <img
                src="<?= htmlspecialchars($basePath . '/hero.jpg', ENT_QUOTES, 'UTF-8') ?>"
                alt="Architectural travertine stone and brushed brass sculptural discs in warm sunlight"
                class="absolute inset-0 h-full w-full object-cover"
            >
        </aside>

        <!-- Right: Input Panel -->
        <main class="flex flex-col justify-center px-6 py-6 sm:px-10 lg:px-14 xl:px-20 lg:h-dvh lg:overflow-y-auto">
            <div class="w-full max-w-md mx-auto">
                <header class="pb-3.5 border-b border-slate-200">
                    <h1 class="text-2xl font-semibold tracking-tight text-slate-950">Currency Converter</h1>
                    <p class="text-xs text-slate-500 mt-1">Convert between 8 currencies using THB = 1 base rate.</p>
                </header>

                <form action="" method="post" class="mt-4 space-y-3.5">
                    <div>
                        <label for="amount" class="block text-xs font-medium text-slate-700 mb-1.5">
                            Amount
                        </label>
                        <input
                            type="number"
                            step="any"
                            min="0"
                            name="amount"
                            id="amount"
                            value="<?= htmlspecialchars($amountRaw, ENT_QUOTES, 'UTF-8') ?>"
                            placeholder="0.00"
                            required
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 font-mono text-base tabular-nums text-slate-950 placeholder:text-slate-400 focus:border-slate-950 focus:outline-none focus:ring-4 focus:ring-slate-950/10 transition"
                        >
                    </div>

                    <fieldset>
                        <legend class="block text-xs font-medium text-slate-700 mb-1.5">
                            From currency
                        </legend>
                        <div class="grid grid-cols-4 gap-1 rounded-lg bg-slate-100 p-1">
                            <?php foreach ($currencies as $code => $info): ?>
                                <label class="cursor-pointer block" title="<?= htmlspecialchars($info['name'], ENT_QUOTES, 'UTF-8') ?>">
                                    <input
                                        type="radio"
                                        name="from_currency"
                                        value="<?= htmlspecialchars($info['rate'], ENT_QUOTES, 'UTF-8') ?>"
                                        class="sr-only peer"
                                        <?= $fromRaw === $info['rate'] ? 'checked' : '' ?>
                                    >
                                    <div class="rounded-md py-1.5 px-1 text-center text-xs font-medium text-slate-600 transition peer-checked:bg-white peer-checked:text-slate-950 peer-checked:shadow-sm peer-focus-visible:ring-2 peer-focus-visible:ring-slate-950 hover:text-slate-950">
                                        <?= htmlspecialchars($code, ENT_QUOTES, 'UTF-8') ?>
                                    </div>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </fieldset>

                    <fieldset>
                        <legend class="block text-xs font-medium text-slate-700 mb-1.5">
                            To currency
                        </legend>
                        <div class="grid grid-cols-4 gap-1 rounded-lg bg-slate-100 p-1">
                            <?php foreach ($currencies as $code => $info): ?>
                                <label class="cursor-pointer block" title="<?= htmlspecialchars($info['name'], ENT_QUOTES, 'UTF-8') ?>">
                                    <input
                                        type="radio"
                                        name="to_currency"
                                        value="<?= htmlspecialchars($info['rate'], ENT_QUOTES, 'UTF-8') ?>"
                                        class="sr-only peer"
                                        <?= $toRaw === $info['rate'] ? 'checked' : '' ?>
                                    >
                                    <div class="rounded-md py-1.5 px-1 text-center text-xs font-medium text-slate-600 transition peer-checked:bg-white peer-checked:text-slate-950 peer-checked:shadow-sm peer-focus-visible:ring-2 peer-focus-visible:ring-slate-950 hover:text-slate-950">
                                        <?= htmlspecialchars($code, ENT_QUOTES, 'UTF-8') ?>
                                    </div>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </fieldset>

                    <div class="grid grid-cols-[1fr_auto] gap-2.5 pt-0.5">
                        <button
                            type="submit"
                            class="rounded-lg bg-slate-950 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800 active:bg-slate-900 focus:outline-none focus:ring-4 focus:ring-slate-950/15 transition cursor-pointer"
                        >
                            Convert
                        </button>
                        <button
                            type="reset"
                            onclick="window.location.href = window.location.pathname;"
                            class="rounded-lg border border-slate-300 bg-white px-5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 active:bg-slate-100 focus:outline-none focus:ring-4 focus:ring-slate-950/10 transition cursor-pointer"
                        >
                            Reset
                        </button>
                    </div>

                    <div class="pt-3.5 border-t border-slate-200">
                        <label for="ans" class="block text-xs font-medium text-slate-700 mb-0.5">
                            Converted amount
                        </label>
                        <input
                            type="text"
                            name="ans"
                            id="ans"
                            value="<?= htmlspecialchars($ans, ENT_QUOTES, 'UTF-8') ?>"
                            placeholder="0.00"
                            readonly
                            class="w-full border-b border-slate-200 bg-transparent pb-1.5 font-mono text-2xl font-semibold tabular-nums text-slate-950 placeholder:text-slate-300 focus:outline-none"
                        >
                    </div>
                </form>

                <section class="mt-4" aria-label="Reference exchange rates">
                    <h2 class="text-xs font-medium text-slate-400 mb-1.5">Reference rates (THB = 1)</h2>
                    <dl class="grid grid-cols-2 gap-x-6 border-y border-slate-200 divide-y divide-slate-100 text-xs">
                        <?php foreach ($currencies as $code => $info): ?>
                            <div class="flex items-center justify-between py-1.5">
                                <dt class="font-medium text-slate-700"><?= htmlspecialchars($code, ENT_QUOTES, 'UTF-8') ?></dt>
                                <dd class="font-mono text-slate-500 tabular-nums"><?= htmlspecialchars($info['rate'], ENT_QUOTES, 'UTF-8') ?></dd>
                            </div>
                        <?php endforeach; ?>
                    </dl>
                </section>
            </div>
        </main>
    </div>
</body>

</html>
