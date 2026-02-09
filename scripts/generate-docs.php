<?php
/**
 * Custom docs generator for core-php.
 * Parses docblocks from apps/core-php/src/** and emits Markdown + HTML.
 *
 * Usage: php scripts/generate-docs.php
 */

declare(strict_types=1);

$root = realpath(__DIR__ . '/..');
if ($root === false) {
    fwrite(STDERR, "Failed to resolve project root.\n");
    exit(1);
}

$srcDir = $root . '/src';
$docsDir = $root . '/docs';
$outHtml = $docsDir;
$outMd = $docsDir;

// Version (optional)
$versionFile = $srcDir . '/Version.php';
if (file_exists($versionFile)) {
    require_once $versionFile;
}
$libVersion = defined('Sgnw\\Core\\VERSION') ? constant('Sgnw\\Core\\VERSION') : null;

$githubRepo = getenv('GITHUB_REPOSITORY') ?: '';
$githubUrl = $githubRepo ? ('https://github.com/' . $githubRepo) : '';

$composerName = 'sutton-signwriting/core';
$composerDescription = 'Core utilities for Formal SignWriting (FSW/SWU): conversion, queries, and style strings.';
$composerJson = $root . '/composer.json';
if (is_file($composerJson)) {
    $composerData = json_decode((string)file_get_contents($composerJson), true);
    if (is_array($composerData)) {
        if (isset($composerData['name']) && is_string($composerData['name']) && $composerData['name'] !== '') {
            $composerName = $composerData['name'];
        }
        if (isset($composerData['description']) && is_string($composerData['description']) && $composerData['description'] !== '') {
            $composerDescription = $composerData['description'];
        }
    }
}

$modules = [
    'regex' => [
        'title' => 'Regex',
        'intro' => 'Centralized regex patterns for FSW, FSW Query, Style, SWU, and SWU Query.',
        'paths' => [
            $srcDir . '/regex.php',
        ],
    ],
    'convert' => [
        'title' => 'Convert',
        'intro' => 'Conversions between FSW and SWU, symbol keys/ids, coordinates, and symid helpers.',
        'paths' => [
            $srcDir . '/convert.php',
        ],
    ],
    'fsw' => [
        'title' => 'FSW',
        'intro' => 'Formal SignWriting (FSW) parsing, composition, and helpers.',
        'paths' => [
            $srcDir . '/fsw.php',
        ],
    ],
    'fswquery' => [
        'title' => 'FSW Query',
        'intro' => 'FSW query parsing, composition, and result helpers.',
        'paths' => [
            $srcDir . '/fswquery.php',
        ],
    ],
    'swu' => [
        'title' => 'SWU',
        'intro' => 'SignWriting in Unicode (SWU) parsing, composition, and helpers.',
        'paths' => [
            $srcDir . '/swu.php',
        ],
    ],
    'swuquery' => [
        'title' => 'SWU Query',
        'intro' => 'SWU query parsing, composition, and result helpers.',
        'paths' => [
            $srcDir . '/swuquery.php',
        ],
    ],
    'style' => [
        'title' => 'Style',
        'intro' => 'Style helpers for colors and style strings.',
        'paths' => [
            $srcDir . '/style.php',
        ],
    ],
    'shared' => [
        'title' => 'Shared',
        'intro' => 'Shared utilities used across modules.',
        'paths' => [
            $srcDir . '/Version.php',
            $srcDir . '/Unicode.php',
        ],
    ],
];

@mkdir($docsDir, 0777, true);
@mkdir($outHtml, 0777, true);
@mkdir($outMd, 0777, true);

function rmTree(string $path): void {
    if (!file_exists($path)) {
        return;
    }
    if (is_file($path) || is_link($path)) {
        @unlink($path);
        return;
    }
    $it = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );
    foreach ($it as $file) {
        /** @var SplFileInfo $file */
        if ($file->isDir()) {
            @rmdir($file->getPathname());
        } else {
            @unlink($file->getPathname());
        }
    }
    @rmdir($path);
}

// Legacy output folders (no longer used)
rmTree($docsDir . '/site');
rmTree($docsDir . '/markdown');

function readFileSafe(string $path): string {
    $content = @file_get_contents($path);
    return $content === false ? '' : $content;
}

function parseReadmeBadges(string $readmePath): array {
    $text = readFileSafe($readmePath);
    if ($text === '') {
        return [];
    }
    $lines = preg_split("/\\r?\\n/", $text);
    if (!is_array($lines)) {
        return [];
    }

    $count = count($lines);
    $i = 0;
    while ($i < $count && !preg_match('/^#\\s+/', $lines[$i])) {
        $i++;
    }
    if ($i >= $count) {
        return [];
    }
    $i++;
    while ($i < $count && trim($lines[$i]) === '') {
        $i++;
    }

    $badges = [];
    for (; $i < $count; $i++) {
        $line = trim($lines[$i]);
        if ($line === '') {
            continue;
        }
        if (!preg_match_all('/\\[!\\[([^\\]]+)\\]\\(([^)]+)\\)\\]\\(([^)]+)\\)/', $line, $m, PREG_SET_ORDER)) {
            break;
        }
        foreach ($m as $match) {
            $badges[] = ['alt' => $match[1], 'img' => $match[2], 'href' => $match[3]];
        }
    }
    return $badges;
}

function normalizeBadgeUrl(string $url, string $githubUrl): string {
    if ($githubUrl !== '' && strncmp($url, '../../', 6) === 0) {
        $rest = ltrim(substr($url, 6), '/');
        return $rest === '' ? $githubUrl : ($githubUrl . '/' . $rest);
    }
    if (strncmp($url, 'docs/', 5) === 0) {
        return substr($url, 5);
    }
    return $url;
}

function isGithubRelativeBadgeUrl(string $url): bool {
    return strncmp($url, '../../', 6) === 0;
}

function inferGithubUrlFromBadges(array $badges): string {
    foreach ($badges as $b) {
        if (!is_array($b)) {
            continue;
        }
        $href = isset($b['href']) && is_string($b['href']) ? $b['href'] : '';
        if ($href === '') {
            continue;
        }
        if (preg_match('~^https?://github\\.com/[^/]+/[^/]+~', $href, $m)) {
            return rtrim($m[0], '/');
        }
    }
    return '';
}

function parseDocblock(string $doc): array {
    $doc = preg_replace('/^\/\*\*|\*\/$/', '', trim($doc));
    $lines = preg_split("/\R/", $doc);
    $clean = [];
    foreach ($lines as $line) {
        $line = preg_replace('/^\s*\*\s?/', '', $line);
        $clean[] = rtrim($line);
    }

    $summary = '';
    $description = [];
    $params = [];
    $returns = null;
    $examples = [];
    $currentExample = null;

    foreach ($clean as $line) {
        if ($line === '') {
            if ($summary !== '' && $currentExample === null) {
                $description[] = '';
            }
            continue;
        }
        if (strpos($line, '@') === 0) {
            if (strpos($line, '@param') === 0) {
                if (preg_match('/^@param\s+(\S+)\s+\$?(\S+)\s*(.*)$/', $line, $m)) {
                    $params[] = [
                        'type' => $m[1],
                        'name' => $m[2],
                        'desc' => trim($m[3]),
                    ];
                }
                $currentExample = null;
                continue;
            }
            if (strpos($line, '@return') === 0) {
                if (preg_match('/^@return\s+(\S+)\s*(.*)$/', $line, $m)) {
                    $returns = ['type' => $m[1], 'desc' => trim($m[2])];
                }
                $currentExample = null;
                continue;
            }
            if (strpos($line, '@example') === 0) {
                $currentExample = [];
                $rest = trim(substr($line, strlen('@example')));
                if ($rest !== '') {
                    $currentExample[] = $rest;
                }
                $examples[] = &$currentExample;
                continue;
            }
            $currentExample = null;
            continue;
        }

        if ($currentExample !== null) {
            $currentExample[] = $line;
            continue;
        }

        if ($summary === '') {
            $summary = $line;
        } else {
            $description[] = $line;
        }
    }

    return [
        'summary' => $summary,
        'description' => trim(implode("\n", $description)),
        'params' => $params,
        'returns' => $returns,
        'examples' => array_map(function ($ex) {
            return trim(implode("\n", $ex));
        }, $examples),
    ];
}

function parsePhpFile(string $path): array {
    $code = readFileSafe($path);
    if ($code === '') {
        return ['namespace' => '', 'constants' => [], 'functions' => [], 'classes' => []];
    }
    $tokens = token_get_all($code);
    $nameTokenTypes = [T_STRING, T_NS_SEPARATOR];
    foreach (['T_NAME_QUALIFIED', 'T_NAME_FULLY_QUALIFIED', 'T_NAME_RELATIVE'] as $tokenName) {
        if (defined($tokenName)) {
            $nameTokenTypes[] = constant($tokenName);
        }
    }
    $namespace = '';
    $currentDoc = null;
    $currentClass = null;
    $currentClassBraceDepth = null;
    $braceDepth = 0;
    $classes = [];
    $constants = [];
    $functions = [];

    $count = count($tokens);
    for ($i = 0; $i < $count; $i++) {
        $t = $tokens[$i];
        if (is_array($t)) {
            if ($t[0] === T_NAMESPACE) {
                $ns = '';
                $j = $i + 1;
                while ($j < $count) {
                    $tt = $tokens[$j];
                    if (is_array($tt) && in_array($tt[0], $nameTokenTypes, true)) {
                        $ns .= $tt[1];
                        $j++;
                        continue;
                    }
                    if ($tt === ';') {
                        break;
                    }
                    $j++;
                }
                $namespace = $ns;
            }
            if ($t[0] === T_DOC_COMMENT) {
                $currentDoc = $t[1];
                continue;
            }
            if ($t[0] === T_CLASS) {
                $j = $i + 1;
                $className = null;
                while ($j < $count) {
                    if (is_array($tokens[$j]) && $tokens[$j][0] === T_STRING) {
                        $className = $tokens[$j][1];
                        break;
                    }
                    $j++;
                }
                if ($className) {
                    $classes[$className] = [
                        'name' => $className,
                        'namespace' => $namespace,
                        'doc' => $currentDoc ? parseDocblock($currentDoc) : null,
                        'methods' => [],
                    ];
                    $currentClass = $className;
                    $currentClassBraceDepth = null; // set on the opening '{'
                }
                $currentDoc = null;
                continue;
            }
            if ($t[0] === T_CONST && $currentClass === null) {
                $j = $i + 1;
                while ($j < $count) {
                    while ($j < $count && !(is_array($tokens[$j]) && $tokens[$j][0] === T_STRING)) {
                        $j++;
                    }
                    if ($j >= $count) {
                        break;
                    }
                    $name = $tokens[$j][1];

                    $j++;
                    while ($j < $count && $tokens[$j] !== '=') {
                        $j++;
                    }
                    if ($j >= $count) {
                        break;
                    }
                    $j++; // '='

                    $expr = '';
                    $depth = 0;
                    while ($j < $count) {
                        $tt = $tokens[$j];
                        if ($tt === '(' || $tt === '[' || $tt === '{') {
                            $depth++;
                        } elseif ($tt === ')' || $tt === ']' || $tt === '}') {
                            $depth = max(0, $depth - 1);
                        }
                        if ($depth === 0 && ($tt === ',' || $tt === ';')) {
                            break;
                        }
                        $expr .= is_array($tt) ? $tt[1] : $tt;
                        $j++;
                    }

                    $constants[] = [
                        'name' => $name,
                        'namespace' => $namespace,
                        'value_expr' => trim(preg_replace('/\s+/', ' ', $expr)),
                        'doc' => $currentDoc ? parseDocblock($currentDoc) : null,
                    ];
                    $currentDoc = null;

                    if ($j < $count && $tokens[$j] === ',') {
                        $j++;
                        continue;
                    }
                    break;
                }
                $i = $j;
                continue;
            }
            if ($t[0] === T_FUNCTION) {
                $j = $i + 1;
                $name = null;
                while ($j < $count) {
                    $tt = $tokens[$j];
                    if (is_array($tt) && $tt[0] === T_STRING) {
                        $name = $tt[1];
                        break;
                    }
                    $j++;
                }
                $params = '';
                $k = $j + 1;
                while ($k < $count && $tokens[$k] !== '(') {
                    $k++;
                }
                if ($k < $count && $tokens[$k] === '(') {
                    $depth = 0;
                    $k++;
                    while ($k < $count) {
                        $tt = $tokens[$k];
                        if ($tt === '(') {
                            $depth++;
                        } elseif ($tt === ')') {
                            if ($depth === 0) {
                                break;
                            }
                            $depth--;
                        }
                        $params .= is_array($tt) ? $tt[1] : $tt;
                        $k++;
                    }
                    $params = trim(preg_replace('/\s+/', ' ', $params));
                }

                $entry = [
                    'name' => $name ?: '',
                    'namespace' => $namespace,
                    'params' => $params,
                    'doc' => $currentDoc ? parseDocblock($currentDoc) : null,
                ];

                if ($currentClass !== null) {
                    $classes[$currentClass]['methods'][] = $entry;
                } else {
                    $functions[] = $entry;
                }
                $currentDoc = null;
            }
        } else {
            if ($t === '{') {
                $braceDepth++;
                if ($currentClass !== null && $currentClassBraceDepth === null) {
                    $currentClassBraceDepth = $braceDepth;
                }
            } elseif ($t === '}') {
                $braceDepth = max(0, $braceDepth - 1);
                if ($currentClass !== null && $currentClassBraceDepth !== null && $braceDepth < $currentClassBraceDepth) {
                    $currentClass = null;
                    $currentClassBraceDepth = null;
                }
            }
        }
    }

    return ['namespace' => $namespace, 'constants' => $constants, 'functions' => $functions, 'classes' => $classes];
}

function h(string $text): string {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function renderParamsHtml(array $params): string {
    if (!$params) {
        return '<p>No parameters.</p>';
    }
    $hasDesc = false;
    foreach ($params as $p) {
        if (isset($p['desc']) && trim($p['desc']) !== '') {
            $hasDesc = true;
            break;
        }
    }
    $rows = '';
    foreach ($params as $p) {
        $rows .= '<tr><td><code>' . h($p['name']) . '</code></td><td><code>' . h($p['type']) . '</code></td>';
        if ($hasDesc) {
            $rows .= '<td>' . h($p['desc']) . '</td>';
        }
        $rows .= '</tr>';
    }
    $head = $hasDesc
        ? '<tr><th>Parameter</th><th>Type</th><th>Description</th></tr>'
        : '<tr><th>Parameter</th><th>Type</th></tr>';
    return '<table><thead>' . $head . '</thead><tbody>' . $rows . '</tbody></table>';
}

function renderReturnsHtml(?array $returns): string {
    if (!$returns) {
        return '<p>No return value documented.</p>';
    }
    $desc = $returns['desc'] !== '' ? ' — ' . h($returns['desc']) : '';
    return '<p><code>' . h($returns['type']) . '</code>' . $desc . '</p>';
}

function renderExamplesHtml(array $examples): string {
    if (!$examples) {
        return '<p>No examples.</p>';
    }
    $out = '';
    foreach ($examples as $ex) {
        $out .= '<pre><code>' . h($ex) . "</code></pre>";
    }
    return $out;
}

function renderParamsMd(array $params): string {
    if (!$params) {
        return "No parameters.\n";
    }
    $hasDesc = false;
    foreach ($params as $p) {
        if (isset($p['desc']) && trim($p['desc']) !== '') {
            $hasDesc = true;
            break;
        }
    }
    $out = $hasDesc
        ? "| Parameter | Type | Description |\n| --- | --- | --- |\n"
        : "| Parameter | Type |\n| --- | --- |\n";
    foreach ($params as $p) {
        if ($hasDesc) {
            $out .= '| `' . $p['name'] . '` | `' . $p['type'] . '` | ' . ($p['desc'] !== '' ? $p['desc'] : '-') . " |\n";
        } else {
            $out .= '| `' . $p['name'] . '` | `' . $p['type'] . "` |\n";
        }
    }
    return $out . "\n";
}

function renderReturnsMd(?array $returns): string {
    if (!$returns) {
        return "No return value documented.\n";
    }
    $desc = $returns['desc'] !== '' ? ' — ' . $returns['desc'] : '';
    return '`' . $returns['type'] . '`' . $desc . "\n";
}

function renderExamplesMd(array $examples): string {
    if (!$examples) {
        return "No examples.\n";
    }
    $out = '';
    foreach ($examples as $ex) {
        $out .= "```php\n" . $ex . "\n```\n\n";
    }
    return $out;
}

function writeFile(string $path, string $content): void {
    $dir = dirname($path);
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
    file_put_contents($path, $content);
}

function renderNavHtml(array $modules): string {
    $items = '';
    foreach ($modules as $id => $m) {
        $items .= '<li><a href="module-' . h($id) . '.html">' . h($m['title']) . '</a></li>';
    }
    return '<nav><div class="nav-title"><a href="index.html">Sutton-SignWriting/Core</a></div><ul>' . $items . '</ul></nav>';
}

$navHtml = renderNavHtml($modules);

$css = <<<CSS
@font-face{font-family:"SuttonSignWritingOneD";src:local('SuttonSignWritingOneD'),url('./SuttonSignWritingOneD.ttf') format('truetype'),url('https://unpkg.com/@sutton-signwriting/font-ttf@1.0.0/font/SuttonSignWritingOneD.ttf') format('truetype');}
:root{--bg:#f7f6f3;--ink:#1a1a1a;--muted:#5a5a5a;--accent:#b33a2b;--card:#ffffff;--border:#dedad3;--mono:ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono","Courier New", monospace;}
*{box-sizing:border-box;}
body{margin:0;background:var(--bg);color:var(--ink);font:16px/1.5 "Iowan Old Style","Palatino Linotype",Palatino,Times,serif,"SuttonSignWritingOneD";}
main{max-width:1100px;margin:0 auto;padding:32px 24px 80px;}
nav{position:sticky;top:0;background:var(--card);border-bottom:1px solid var(--border);padding:12px 24px;display:flex;gap:16px;align-items:center;}
nav ul{list-style:none;margin:0;padding:0;display:flex;flex-wrap:wrap;gap:12px;}
nav a{color:var(--ink);text-decoration:none;padding:4px 8px;border-radius:6px;}
nav a:hover{background:#efece6;}
.nav-title{font-weight:700;margin-right:12px;}
h1,h2,h3{margin:0 0 12px;}
h1{font-size:32px;}
h2{font-size:22px;margin-top:28px;}
h3{font-size:18px;margin-top:24px;}
section{background:var(--card);border:1px solid var(--border);border-radius:10px;padding:20px;margin:16px 0;}
code,pre{font-family:var(--mono), "SuttonSignWritingOneD";}
pre{background:#f0eee9;border:1px solid var(--border);padding:12px;border-radius:8px;overflow:auto;}
table{width:100%;border-collapse:collapse;margin:8px 0;}
th,td{border:1px solid var(--border);padding:6px 8px;text-align:left;vertical-align:top;}
.muted{color:var(--muted);}
.actions{display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin:12px 0 4px;}
.badges{display:flex;gap:8px;align-items:center;flex-wrap:wrap;margin:8px 0 8px;}
.badges img{height:20px;}
.btn{display:inline-flex;align-items:center;gap:6px;padding:6px 10px;border-radius:999px;border:1px solid var(--border);background:#fff;color:var(--ink);text-decoration:none;font:14px/1 var(--mono), "SuttonSignWritingOneD";}
.btn:hover{border-color:#cfc9c0;background:#f7f6f3;}
.btn.secondary{background:#f0eee9;}
CSS;

writeFile($outHtml . '/assets/style.css', $css);

// Index / intro
$versionHtml = $libVersion ? '  <p class="muted">Version: ' . h($libVersion) . "</p>\n" : '';
$readmeBadges = parseReadmeBadges($root . '/README.md');
$githubUrlForBadges = $githubUrl !== '' ? $githubUrl : inferGithubUrlFromBadges($readmeBadges);
$badgesHtml = '';
foreach ($readmeBadges as $b) {
    if (!is_array($b)) {
        continue;
    }
    $alt = isset($b['alt']) && is_string($b['alt']) ? $b['alt'] : '';
    $img = isset($b['img']) && is_string($b['img']) ? $b['img'] : '';
    $href = isset($b['href']) && is_string($b['href']) ? $b['href'] : '';
    if ($alt === '' || $img === '' || $href === '') {
        continue;
    }
    if (($githubUrlForBadges === '') && (isGithubRelativeBadgeUrl($img) || isGithubRelativeBadgeUrl($href))) {
        continue;
    }
    $img = normalizeBadgeUrl($img, $githubUrlForBadges);
    $href = normalizeBadgeUrl($href, $githubUrlForBadges);
    $badgesHtml .= '<a href="' . h($href) . '" target="_blank" rel="noopener"><img alt="' . h($alt) . '" src="' . h($img) . '" /></a>' . "\n";
}
$badgesHtml = $badgesHtml ? ("  <div class=\"badges\">\n" . $badgesHtml . "  </div>\n") : '';
$composerNameHtml = h($composerName);
$composerDescriptionHtml = h($composerDescription);
$introHtml = <<<HTML
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Sutton-SignWriting/Core</title>
  <link rel="stylesheet" href="assets/style.css" />
</head>
<body>
$navHtml
<main>
  <h1>Sutton-SignWriting/Core</h1>
$versionHtml
$badgesHtml
  <p class="muted">Package: <code>{$composerNameHtml}</code> — PHP 7.3+ and PHP 8.x (requires <code>ext-mbstring</code>).</p>
  <div class="actions">
    <a class="btn" href="index.md" target="_blank" rel="noopener">Source</a>
  </div>
  <section>
    <h2>Getting Started</h2>
    <h3>1) Install (Composer)</h3>
    <pre><code>composer require {$composerNameHtml}</code></pre>
    <p>{$composerDescriptionHtml}</p>
    <h3>2) Source Modules + Functions (src/)</h3>
    <p>Use the namespaced modules directly, or explicitly include the optional global wrappers from <code>src/Functions</code>.</p>
    <pre><code>use Sgnw\\Core\\Convert;
	Convert\\swu_to_fsw(\$swuText);
	
	// Optional global wrappers (explicit require)
	require_once 'src/Functions/convert.php';
	swu_to_fsw(\$swuText);</code></pre>
  </section>
  <section>
    <h2>Modules</h2>
    <p class="muted">Each module page includes summaries, parameters, return values, and examples.</p>
    <ul>
HTML;

foreach ($modules as $id => $m) {
    $introHtml .= '<li><a href="module-' . h($id) . '.html">' . h($m['title']) . '</a> — ' . h($m['intro']) . "</li>\n";
}

$introHtml .= <<<HTML
    </ul>
  </section>
</main>
</body>
</html>
HTML;

writeFile($outHtml . '/index.html', $introHtml);

$introMd = "# Sutton-SignWriting/Core\n\n";
$introMd .= $libVersion ? "_Version: {$libVersion}_\n\n" : "";
$badgeLines = [];
foreach ($readmeBadges as $b) {
    if (!is_array($b)) {
        continue;
    }
    $alt = isset($b['alt']) && is_string($b['alt']) ? $b['alt'] : '';
    $img = isset($b['img']) && is_string($b['img']) ? $b['img'] : '';
    $href = isset($b['href']) && is_string($b['href']) ? $b['href'] : '';
    if ($alt === '' || $img === '' || $href === '') {
        continue;
    }
    if (($githubUrlForBadges === '') && (isGithubRelativeBadgeUrl($img) || isGithubRelativeBadgeUrl($href))) {
        continue;
    }
    $img = normalizeBadgeUrl($img, $githubUrlForBadges);
    $href = normalizeBadgeUrl($href, $githubUrlForBadges);
    $badgeLines[] = '[![' . $alt . '](' . $img . ')](' . $href . ')';
}
if ($badgeLines) {
    $introMd .= implode("\n", $badgeLines) . "\n\n";
}
$introMd .= "_Package: `{$composerName}` — PHP 7.3+ and PHP 8.x (requires `ext-mbstring`)._\n\n";
$introMd .= "## Getting Started\n\n";
$introMd .= "### 1) Install (Composer)\n\n";
$introMd .= "```bash\ncomposer require {$composerName}\n```\n\n";
$introMd .= $composerDescription . "\n\n";
$introMd .= "### 2) Source Modules + Functions (src/)\n";
$introMd .= "Use the namespaced modules directly, or explicitly include the optional global wrappers from `src/Functions`.\n\n";
$introMd .= "```php\nuse Sgnw\\Core\\Convert;\nConvert\\swu_to_fsw(\$swuText);\n\n// Optional global wrappers (explicit require)\nrequire_once 'src/Functions/convert.php';\nswu_to_fsw(\$swuText);\n```\n\n";
$introMd .= "## Modules\n\n";
foreach ($modules as $id => $m) {
    $introMd .= "- **" . $m['title'] . "** — " . $m['intro'] . " ([HTML](module-$id.html), [MD]($id.md))\n";
}
writeFile($outMd . '/index.md', $introMd);

// Module pages
foreach ($modules as $id => $module) {
    $entries = [];
    foreach ((array)$module['paths'] as $path) {
        if (!is_string($path) || $path === '' || !file_exists($path)) {
            continue;
        }
        $entries[] = parsePhpFile($path);
    }

    // Load the module source so constant values can be resolved.
    foreach ((array)$module['paths'] as $path) {
        if (is_string($path) && $path !== '' && file_exists($path)) {
            require_once $path;
        }
    }

    $constants = [];
    $functions = [];
    $classes = [];
    foreach ($entries as $entry) {
        foreach ($entry['constants'] as $c) {
            $constants[] = $c;
        }
        foreach ($entry['functions'] as $fn) {
            $functions[] = $fn;
        }
        foreach ($entry['classes'] as $className => $class) {
            $classes[$className] = $class;
        }
    }

$html = <<<HTML
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>{$module['title']} — Sutton-SignWriting/Core Docs</title>
  <link rel="stylesheet" href="assets/style.css" />
</head>
<body>
$navHtml
<main>
  <h1>{$module['title']}</h1>
  <p class="muted">{$module['intro']}</p>
  <div class="actions">
    <a class="btn" href="{$id}.md" target="_blank" rel="noopener">Source</a>
  </div>
HTML;

    if ($constants) {
        $html .= "<h2>Constants</h2>\n";
        foreach ($constants as $c) {
            $doc = $c['doc'] ?: ['summary' => '', 'description' => '', 'params' => [], 'returns' => null, 'examples' => []];
            $fq = ($c['namespace'] ? $c['namespace'] . '\\' : '') . $c['name'];
            $anchor = 'const-' . strtolower($c['name']);
            $signature = 'const ' . $c['name'] . ' = ' . ($c['value_expr'] !== '' ? $c['value_expr'] : '...') . ';';
            $html .= "<section id=\"" . h($anchor) . "\">\n";
            $html .= "<h3>" . h($fq) . "</h3>\n";
            $html .= "<pre><code>" . h($signature) . "</code></pre>\n";
            if ($doc['summary'] !== '') {
                $html .= "<p>" . h($doc['summary']) . "</p>\n";
            }
            if ($doc['description'] !== '') {
                $html .= "<p>" . nl2br(h($doc['description'])) . "</p>\n";
            }
            if (defined($fq)) {
                $value = constant($fq);
                if (is_scalar($value) || $value === null) {
                    $html .= "<h4>Value</h4>\n";
                    $html .= "<pre><code>" . h((string)$value) . "</code></pre>\n";
                }
            }
            if (!empty($doc['examples'])) {
                $html .= "<h4>Examples</h4>\n" . renderExamplesHtml($doc['examples']);
            }
            $html .= "</section>\n";
        }
    }

    if ($functions) {
        $html .= "<h2>Functions</h2>\n";
        foreach ($functions as $fn) {
            $doc = $fn['doc'] ?: ['summary' => '', 'description' => '', 'params' => [], 'returns' => null, 'examples' => []];
            $signature = 'function ' . $fn['name'] . '(' . $fn['params'] . ')';
            $fq = ($fn['namespace'] ? $fn['namespace'] . '\\' : '') . $fn['name'];
            $anchor = 'function-' . strtolower($fn['name']);
            $html .= "<section id=\"" . h($anchor) . "\">\n";
            $html .= "<h3>" . h($fq) . "</h3>\n";
            $html .= "<pre><code>" . h($signature) . "</code></pre>\n";
            if ($doc['summary'] !== '') {
                $html .= "<p>" . h($doc['summary']) . "</p>\n";
            }
            if ($doc['description'] !== '') {
                $html .= "<p>" . nl2br(h($doc['description'])) . "</p>\n";
            }
            if (!empty($doc['params'])) {
                $html .= "<h4>Parameters</h4>\n" . renderParamsHtml($doc['params']);
            }
            if (!empty($doc['returns'])) {
                $html .= "<h4>Returns</h4>\n" . renderReturnsHtml($doc['returns']);
            }
            if (!empty($doc['examples'])) {
                $html .= "<h4>Examples</h4>\n" . renderExamplesHtml($doc['examples']);
            }
            $html .= "</section>\n";
        }
    }

    if ($classes) {
        $html .= "<h2>Classes</h2>\n";
        foreach ($classes as $class) {
            $doc = $class['doc'] ?: ['summary' => '', 'description' => '', 'params' => [], 'returns' => null, 'examples' => []];
            $fq = ($class['namespace'] ? $class['namespace'] . '\\' : '') . $class['name'];
            $html .= "<section>\n";
            $html .= "<h3>" . h($fq) . "</h3>\n";
            if ($doc['summary'] !== '') {
                $html .= "<p>" . h($doc['summary']) . "</p>\n";
            }
            if ($doc['description'] !== '') {
                $html .= "<p>" . nl2br(h($doc['description'])) . "</p>\n";
            }
            if (!empty($class['methods'])) {
                $html .= "<h4>Methods</h4>\n";
                foreach ($class['methods'] as $method) {
                    $mdoc = $method['doc'] ?: ['summary' => '', 'description' => '', 'params' => [], 'returns' => null, 'examples' => []];
                    $signature = 'function ' . $method['name'] . '(' . $method['params'] . ')';
                    $html .= "<section>\n";
                    $html .= "<h5>" . h($class['name'] . '::' . $method['name']) . "</h5>\n";
                    $html .= "<pre><code>" . h($signature) . "</code></pre>\n";
                    if ($mdoc['summary'] !== '') {
                        $html .= "<p>" . h($mdoc['summary']) . "</p>\n";
                    }
                    if ($mdoc['description'] !== '') {
                        $html .= "<p>" . nl2br(h($mdoc['description'])) . "</p>\n";
                    }
                    if (!empty($mdoc['params'])) {
                        $html .= "<h6>Parameters</h6>\n" . renderParamsHtml($mdoc['params']);
                    }
                    if (!empty($mdoc['returns'])) {
                        $html .= "<h6>Returns</h6>\n" . renderReturnsHtml($mdoc['returns']);
                    }
                    if (!empty($mdoc['examples'])) {
                        $html .= "<h6>Examples</h6>\n" . renderExamplesHtml($mdoc['examples']);
                    }
                    $html .= "</section>\n";
                }
            }
            $html .= "</section>\n";
        }
    }

    $html .= "</main>\n</body>\n</html>\n";
    writeFile($outHtml . '/module-' . $id . '.html', $html);

    $md = '# ' . $module['title'] . "\n\n";
    $md .= $module['intro'] . "\n\n";
    $md .= "[View HTML](module-$id.html)\n\n";
    if ($constants) {
        $md .= "## Constants\n\n";
        foreach ($constants as $c) {
            $doc = $c['doc'] ?: ['summary' => '', 'description' => '', 'params' => [], 'returns' => null, 'examples' => []];
            $fq = ($c['namespace'] ? $c['namespace'] . '\\' : '') . $c['name'];
            $signature = 'const ' . $c['name'] . ' = ' . ($c['value_expr'] !== '' ? $c['value_expr'] : '...') . ';';
            $md .= "### `$fq`\n\n";
            $md .= "```php\n" . $signature . "\n```\n\n";
            if ($doc['summary'] !== '') {
                $md .= $doc['summary'] . "\n\n";
            }
            if ($doc['description'] !== '') {
                $md .= $doc['description'] . "\n\n";
            }
            if (defined($fq)) {
                $value = constant($fq);
                if (is_scalar($value) || $value === null) {
                    $md .= "#### Value\n\n```text\n" . (string)$value . "\n```\n\n";
                }
            }
            if (!empty($doc['examples'])) {
                $md .= "#### Examples\n\n" . renderExamplesMd($doc['examples']);
            }
        }
    }
    if ($functions) {
        $md .= "## Functions\n\n";
        foreach ($functions as $fn) {
            $doc = $fn['doc'] ?: ['summary' => '', 'description' => '', 'params' => [], 'returns' => null, 'examples' => []];
            $fq = ($fn['namespace'] ? $fn['namespace'] . '\\' : '') . $fn['name'];
            $signature = 'function ' . $fn['name'] . '(' . $fn['params'] . ')';
            $md .= "### `$fq`\n\n";
            $md .= "```php\n" . $signature . "\n```\n\n";
            if ($doc['summary'] !== '') {
                $md .= $doc['summary'] . "\n\n";
            }
            if ($doc['description'] !== '') {
                $md .= $doc['description'] . "\n\n";
            }
            if (!empty($doc['params'])) {
                $md .= "#### Parameters\n\n" . renderParamsMd($doc['params']);
            }
            if (!empty($doc['returns'])) {
                $md .= "#### Returns\n\n" . renderReturnsMd($doc['returns']) . "\n";
            }
            if (!empty($doc['examples'])) {
                $md .= "#### Examples\n\n" . renderExamplesMd($doc['examples']);
            }
        }
    }
    if ($classes) {
        $md .= "## Classes\n\n";
        foreach ($classes as $class) {
            $doc = $class['doc'] ?: ['summary' => '', 'description' => '', 'params' => [], 'returns' => null, 'examples' => []];
            $fq = ($class['namespace'] ? $class['namespace'] . '\\' : '') . $class['name'];
            $md .= "### `$fq`\n\n";
            if ($doc['summary'] !== '') {
                $md .= $doc['summary'] . "\n\n";
            }
            if ($doc['description'] !== '') {
                $md .= $doc['description'] . "\n\n";
            }
            if (!empty($class['methods'])) {
                $md .= "#### Methods\n\n";
                foreach ($class['methods'] as $method) {
                    $mdoc = $method['doc'] ?: ['summary' => '', 'description' => '', 'params' => [], 'returns' => null, 'examples' => []];
                    $signature = 'function ' . $method['name'] . '(' . $method['params'] . ')';
                    $md .= "##### `{$class['name']}::{$method['name']}`\n\n";
                    $md .= "```php\n" . $signature . "\n```\n\n";
                    if ($mdoc['summary'] !== '') {
                        $md .= $mdoc['summary'] . "\n\n";
                    }
                    if ($mdoc['description'] !== '') {
                        $md .= $mdoc['description'] . "\n\n";
                    }
                    if (!empty($mdoc['params'])) {
                        $md .= "###### Parameters\n\n" . renderParamsMd($mdoc['params']);
                    }
                    if (!empty($mdoc['returns'])) {
                        $md .= "###### Returns\n\n" . renderReturnsMd($mdoc['returns']) . "\n";
                    }
                    if (!empty($mdoc['examples'])) {
                        $md .= "###### Examples\n\n" . renderExamplesMd($mdoc['examples']);
                    }
                }
            }
        }
    }
    writeFile($outMd . '/' . $id . '.md', $md);
}

echo "Docs generated:\n- HTML: {$outHtml}\n- Markdown: {$outMd}\n";
