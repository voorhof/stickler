<?php

/** @noinspection PhpUnhandledExceptionInspection */

declare(strict_types=1);

use League\CommonMark\Environment\Environment;
use League\CommonMark\Extension\CommonMark\CommonMarkCoreExtension;
use League\CommonMark\Extension\Table\TableExtension;
use League\CommonMark\MarkdownConverter;
use League\CommonMark\Util\HtmlFilter;

require dirname(__DIR__).'/vendor/autoload.php';

$projectRoot = dirname(__DIR__);
$markdownPath = $projectRoot.DIRECTORY_SEPARATOR.'ADMIN-MANUAL.md';
$stylesheetPath = $projectRoot.DIRECTORY_SEPARATOR.'admin-manual-assets'.DIRECTORY_SEPARATOR.'admin-manual-print.css';
$pdfPath = $projectRoot.DIRECTORY_SEPARATOR.'ADMIN-MANUAL.pdf';
$chromePath = getenv('CHROME_PATH') ?: 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';

foreach ([$markdownPath, $stylesheetPath, $chromePath] as $requiredFile) {
    if (! is_file($requiredFile)) {
        fwrite(STDERR, "Required file not found: $requiredFile\n");
        exit(1);
    }
}

$markdown = file_get_contents($markdownPath);

if ($markdown === false) {
    fwrite(STDERR, "Could not read the Markdown manual: $markdownPath\n");
    exit(1);
}

$environment = new Environment([
    'html_input' => HtmlFilter::ESCAPE,
    'allow_unsafe_links' => false,
]);
$environment->addExtension(new CommonMarkCoreExtension);
$environment->addExtension(new TableExtension);

$renderedMarkdown = (string) new MarkdownConverter($environment)->convert($markdown);
$baseUri = mb_rtrim(pathToFileUri($projectRoot), '/').'/';
$html = <<<HTML
<!doctype html>
<html lang="mul">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Stickler Beheerdershandleiding / Administrator Manual</title>
    <base href="$baseUri">
    <link rel="stylesheet" href="admin-manual-assets/admin-manual-print.css">
</head>
<body>
    <main class="manual">
{$renderedMarkdown}
    </main>
</body>
</html>
HTML;

$temporaryDirectory = mb_rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR.'stickler-admin-manual-'.bin2hex(random_bytes(6));

if (! mkdir($temporaryDirectory, 0700, true) && ! is_dir($temporaryDirectory)) {
    fwrite(STDERR, "Could not create a temporary directory for HTML rendering.\n");
    exit(1);
}

try {
    $temporaryHtmlPath = $temporaryDirectory.DIRECTORY_SEPARATOR.'manual.html';

    if (file_put_contents($temporaryHtmlPath, $html) === false) {
        throw new RuntimeException('Could not write the temporary HTML document.');
    }

    $command = [
        $chromePath,
        '--headless',
        '--disable-gpu',
        '--disable-crash-reporter',
        '--no-first-run',
        '--no-default-browser-check',
        '--disable-extensions',
        '--allow-file-access-from-files',
        '--no-pdf-header-footer',
        '--user-data-dir='.$temporaryDirectory.DIRECTORY_SEPARATOR.'chrome-profile',
        '--print-to-pdf='.$pdfPath,
        pathToFileUri($temporaryHtmlPath),
    ];
    $descriptors = [
        0 => ['pipe', 'r'],
        1 => ['pipe', 'w'],
        2 => ['pipe', 'w'],
    ];
    $process = proc_open($command, $descriptors, $pipes, $projectRoot, null, ['bypass_shell' => true]);

    if (! is_resource($process)) {
        throw new RuntimeException('Could not start Chrome to render the PDF.');
    }

    fclose($pipes[0]);
    $standardOutput = stream_get_contents($pipes[1]);
    fclose($pipes[1]);
    $standardError = stream_get_contents($pipes[2]);
    fclose($pipes[2]);
    $exitCode = proc_close($process);
    clearstatcache(true, $pdfPath);
    $pdfSize = is_file($pdfPath) ? filesize($pdfPath) : false;

    if ($pdfSize === false || $pdfSize === 0) {
        $processOutput = mb_trim(($standardError ?: '')."\n".($standardOutput ?: ''));
        throw new RuntimeException(sprintf('Chrome did not create the PDF successfully (exit code %d).%s', $exitCode, $processOutput !== '' ? "\n$processOutput" : ''));
    }

    $pdfHandle = fopen($pdfPath, 'rb');

    if ($pdfHandle === false) {
        throw new RuntimeException('Could not inspect the generated PDF.');
    }

    $pdfHeader = fread($pdfHandle, 5);
    $pdfTailLength = min(2048, $pdfSize);
    fseek($pdfHandle, -$pdfTailLength, SEEK_END);
    $pdfTail = fread($pdfHandle, $pdfTailLength);
    fclose($pdfHandle);

    if ($pdfHeader !== '%PDF-' || $pdfTail === false || ! str_contains($pdfTail, '%%EOF')) {
        throw new RuntimeException('The generated file does not appear to be a complete PDF.');
    }

    if ($exitCode !== 0) {
        $processOutput = mb_trim(($standardError ?: '')."\n".($standardOutput ?: ''));
        fwrite(STDERR, sprintf('Warning: Chrome exited with status %d after writing a valid PDF.%s'."\n", $exitCode, $processOutput !== '' ? "\n$processOutput" : ''));
    }

    printf("Created %s (%s bytes).\n", $pdfPath, number_format((int) filesize($pdfPath)));
} catch (Throwable $exception) {
    fwrite(STDERR, $exception->getMessage()."\n");
    exit(1);
} finally {
    removeDirectory($temporaryDirectory);
}

function pathToFileUri(string $path): string
{
    $absolutePath = realpath($path) ?: $path;
    $normalizedPath = str_replace('\\', '/', $absolutePath);
    $encodedPath = str_replace(['%2F', '%3A'], ['/', ':'], rawurlencode($normalizedPath));

    return 'file:///'.mb_ltrim($encodedPath, '/');
}

function removeDirectory(string $path): void
{
    for ($attempt = 0; $attempt < 10; $attempt++) {
        if (! is_dir($path)) {
            return;
        }

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST,
        );

        foreach ($iterator as $entry) {
            if ($entry->isDir()) {
                @rmdir($entry->getPathname());
            } else {
                @unlink($entry->getPathname());
            }
        }

        @rmdir($path);

        if (! is_dir($path)) {
            return;
        }

        usleep(100_000);
    }

    throw new RuntimeException("Could not remove the temporary rendering directory: $path");
}
