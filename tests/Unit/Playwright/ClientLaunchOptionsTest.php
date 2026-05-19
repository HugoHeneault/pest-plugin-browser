<?php

declare(strict_types=1);

use Pest\Browser\Playwright\Client;
use Pest\Browser\Playwright\Playwright;

beforeEach(function (): void {
    Playwright::setExecutablePath(null);
});

afterAll(function (): void {
    Playwright::setExecutablePath(null);
});

/**
 * @return array<string, mixed>
 */
function buildLaunchOptionsViaReflection(): array
{
    $method = new ReflectionMethod(Client::instance(), 'buildLaunchOptions');

    /** @var array<string, mixed> $result */
    $result = $method->invoke(Client::instance());

    return $result;
}

it('omits executablePath from launch options by default', function (): void {
    $options = buildLaunchOptionsViaReflection();

    expect($options)->not->toHaveKey('executablePath');
});

it('includes executablePath in launch options when set', function (): void {
    Playwright::setExecutablePath('/usr/local/bin/obscura');

    $options = buildLaunchOptionsViaReflection();

    expect($options)->toHaveKey('executablePath');
    expect($options['executablePath'])->toBe('/usr/local/bin/obscura');
});

it('keeps the existing headless / ignoreHTTPSErrors / bypassCSP defaults', function (): void {
    $options = buildLaunchOptionsViaReflection();

    expect($options)->toHaveKeys(['headless', 'ignoreHTTPSErrors', 'bypassCSP']);
});
