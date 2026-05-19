<?php

declare(strict_types=1);

use Pest\Browser\Configuration;
use Pest\Browser\Playwright\Playwright;

beforeEach(function (): void {
    Playwright::setExecutablePath(null);
});

afterAll(function (): void {
    Playwright::setExecutablePath(null);
});

it('stores executable path in global state', function (): void {
    expect(Playwright::executablePath())->toBeNull();

    Playwright::setExecutablePath('/usr/local/bin/obscura');

    expect(Playwright::executablePath())->toBe('/usr/local/bin/obscura');
});

it('exposes executable path via fluent configuration', function (): void {
    $config = new Configuration();

    $result = $config->withExecutablePath('/opt/obscura');

    expect($result)->toBeInstanceOf(Configuration::class);
    expect(Playwright::executablePath())->toBe('/opt/obscura');
});

it('clears executable path when set to null', function (): void {
    Playwright::setExecutablePath('/tmp/browser');
    Playwright::setExecutablePath(null);

    expect(Playwright::executablePath())->toBeNull();
});

it('handles a variety of path formats', function (string $path): void {
    Playwright::setExecutablePath($path);

    expect(Playwright::executablePath())->toBe($path);
})->with([
    '/usr/local/bin/obscura',
    '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',
    'C:\\Program Files\\ungoogled-chromium\\chrome.exe',
    '/snap/bin/chromium',
]);
