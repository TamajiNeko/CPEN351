<?php
$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');

$currencies = [
    'USD' => ['rate' => '.03', 'label' => 'USD', 'name' => 'US Dollar',        'hint' => '×0.03', 'perThb' => '0.03 USD'],
    'JPY' => ['rate' => '5',   'label' => 'JPY', 'name' => 'Japanese Yen',     'hint' => '×5',    'perThb' => '5.00 JPY'],
    'HKD' => ['rate' => '.23', 'label' => 'HKD', 'name' => 'Hong Kong Dollar', 'hint' => '×0.23', 'perThb' => '0.23 HKD'],
];

$bathRaw = '';
$selectedRate = '.03';
$selectedCode = 'USD';
$ans = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bathRaw = trim((string)($_POST['bath'] ?? ''));
    $postedRate = (string)($_POST['currency'] ?? '');

    $matchedCode = null;
    foreach ($currencies as $code => $info) {
        if ($info['rate'] === $postedRate) {
            $matchedCode = $code;
            $selectedRate = $info['rate'];
            $selectedCode = $code;
            break;
        }
    }

    if ($bathRaw === '' || !is_numeric($bathRaw)) {
        $error = 'Please enter a valid numeric amount in THB.';
    } elseif ((float)$bathRaw < 0) {
        $error = 'Amount cannot be negative.';
    } elseif ($matchedCode === null) {
        $error = 'Please select a valid target currency.';
    } else {
        $result = (float)$bathRaw * (float)$selectedRate;
        $ans = number_format($result, 2, '.', ',');
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>THB Currency Converter</title>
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
    <div class="min-h-dvh grid lg:grid-cols-[1.2fr_1fr]">
        <!-- Left: Editorial Visual Panel -->
        <aside class="hidden lg:block relative overflow-hidden bg-stone-100">
            <img
                src="<?= htmlspecialchars($basePath . '/hero.jpg', ENT_QUOTES, 'UTF-8') ?>"
                alt="Architectural travertine stone and brushed brass sculptural discs in warm sunlight"
                class="absolute inset-0 h-full w-full object-cover"
            >
        </aside>

        <!-- Right: Input Panel -->
        <main class="flex flex-col justify-center px-6 py-12 sm:px-12 lg:px-16 xl:px-20">
            <div class="w-full max-w-md mx-auto">
                <header class="pb-6 border-b border-slate-200">
                    <h1 class="text-3xl font-semibold tracking-tight text-slate-950">THB Converter</h1>
                    <p class="text-sm text-slate-500 mt-1.5">Convert Thai Baht to USD, JPY, or HKD.</p>
                </header>

                <form action="" method="post" class="mt-7 space-y-6" novalidate>
                    <div>
                        <label for="bath" class="block text-sm font-medium text-slate-700 mb-2">
                            Amount
                        </label>
                        <div class="relative flex items-center">
                            <span class="absolute left-4 text-slate-400 font-mono text-lg select-none pointer-events-none">฿</span>
                            <input
                                type="number"
                                step="any"
                                min="0"
                                name="bath"
                                id="bath"
                                value="<?= htmlspecialchars($bathRaw, ENT_QUOTES, 'UTF-8') ?>"
                                placeholder="0.00"
                                required
                                class="w-full rounded-lg border <?= $error !== '' ? 'border-rose-500 focus:border-rose-500 focus:ring-rose-500/15' : 'border-slate-300 focus:border-slate-950 focus:ring-slate-950/10' ?> bg-white pl-10 pr-16 py-3 font-mono text-lg tabular-nums text-slate-950 placeholder:text-slate-400 focus:outline-none focus:ring-4 transition"
                            >
                            <span class="absolute right-4 text-xs font-mono font-medium text-slate-400 select-none pointer-events-none">THB</span>
                        </div>
                        <?php if ($error !== ''): ?>
                            <p class="mt-1.5 text-xs font-medium text-rose-600" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
                        <?php endif; ?>
                    </div>

                    <fieldset>
                        <legend class="block text-sm font-medium text-slate-700 mb-2">
                            Target currency
                        </legend>
                        <div class="grid grid-cols-3 gap-1 rounded-lg bg-slate-100 p-1">
                            <?php foreach ($currencies as $code => $info): ?>
                                <?php $isChecked = ($selectedRate === $info['rate']); ?>
                                <label class="cursor-pointer block">
                                    <input
                                        type="radio"
                                        name="currency"
                                        value="<?= htmlspecialchars($info['rate'], ENT_QUOTES, 'UTF-8') ?>"
                                        class="sr-only peer"
                                        <?= $isChecked ? 'checked' : '' ?>
                                    >
                                    <div class="rounded-md py-2.5 px-2 text-center text-sm font-medium text-slate-600 transition peer-checked:bg-white peer-checked:text-slate-950 peer-checked:shadow-sm peer-focus-visible:ring-2 peer-focus-visible:ring-slate-950 hover:text-slate-950">
                                        <span><?= htmlspecialchars($info['label'], ENT_QUOTES, 'UTF-8') ?></span>
                                        <span class="ml-1 font-mono text-xs text-slate-400"><?= htmlspecialchars($info['hint'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </div>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </fieldset>

                    <button
                        type="submit"
                        class="w-full rounded-lg bg-slate-950 px-4 py-3 text-sm font-medium text-white hover:bg-slate-800 active:bg-slate-900 focus:outline-none focus:ring-4 focus:ring-slate-950/15 transition cursor-pointer"
                    >
                        Convert
                    </button>

                    <div class="pt-6 border-t border-slate-200">
                        <label for="ans" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Converted amount
                        </label>
                        <div class="flex items-baseline justify-between gap-3 border-b border-slate-200 pb-2.5">
                            <input
                                type="text"
                                name="ans"
                                id="ans"
                                value="<?= htmlspecialchars($ans, ENT_QUOTES, 'UTF-8') ?>"
                                placeholder="0.00"
                                readonly
                                class="w-full bg-transparent font-mono text-3xl font-semibold tabular-nums text-slate-950 placeholder:text-slate-300 focus:outline-none"
                            >
                            <span class="font-mono text-sm font-medium text-slate-500 shrink-0 select-none">
                                <?= $ans !== '' ? htmlspecialchars($selectedCode, ENT_QUOTES, 'UTF-8') : '—' ?>
                            </span>
                        </div>
                    </div>
                </form>

                <section class="mt-8" aria-label="Reference exchange rates">
                    <h2 class="text-xs font-medium text-slate-400 mb-2.5">Reference rates (per 1 THB)</h2>
                    <dl class="divide-y divide-slate-100 border-y border-slate-200 text-sm">
                        <?php foreach ($currencies as $code => $info): ?>
                            <div class="flex items-center justify-between py-2.5">
                                <dt class="text-slate-600">
                                    <span class="font-medium text-slate-900"><?= htmlspecialchars($info['label'], ENT_QUOTES, 'UTF-8') ?></span>
                                    <span class="text-slate-400 ml-1.5"><?= htmlspecialchars($info['name'], ENT_QUOTES, 'UTF-8') ?></span>
                                </dt>
                                <dd class="font-mono text-slate-900 tabular-nums"><?= htmlspecialchars($info['perThb'], ENT_QUOTES, 'UTF-8') ?></dd>
                            </div>
                        <?php endforeach; ?>
                    </dl>
                </section>
            </div>
        </main>
    </div>
</body>

</html>
