<?php

declare(strict_types=1);

use Pest\Browser\Configuration;
use Pest\Browser\Exceptions\InvalidPlaywrightUrlException;
use Pest\Browser\Playwright\Playwright;
use Pest\Browser\Playwright\Servers\RemotePlaywrightServer;

beforeEach(function (): void {
    Playwright::setPlaywrightUrl(null);
});

afterAll(function (): void {
    Playwright::setPlaywrightUrl(null);
});

it('stores playwright url in global state', function (): void {
    expect(Playwright::playwrightUrl())->toBeNull();

    Playwright::setPlaywrightUrl('ws://127.0.0.1:3000');

    expect(Playwright::playwrightUrl())->toBe('ws://127.0.0.1:3000');
});

it('exposes playwright url via fluent configuration', function (): void {
    $config = new Configuration();

    $result = $config->withPlaywrightUrl('ws://playwright:3000');

    expect($result)->toBeInstanceOf(Configuration::class);
    expect(Playwright::playwrightUrl())->toBe('ws://playwright:3000');
});

it('clears playwright url when set to null', function (): void {
    Playwright::setPlaywrightUrl('ws://127.0.0.1:3000');
    Playwright::setPlaywrightUrl(null);

    expect(Playwright::playwrightUrl())->toBeNull();
});

it('parses ws:// urls into host and port', function (): void {
    $server = RemotePlaywrightServer::fromUrl('ws://playwright:3000');

    expect($server->host)->toBe('playwright');
    expect($server->port)->toBe(3000);
    expect($server->url())->toBe('playwright:3000');
});

it('parses wss:// urls into host and port', function (): void {
    $server = RemotePlaywrightServer::fromUrl('wss://remote.example.com:9222');

    expect($server->host)->toBe('remote.example.com');
    expect($server->port)->toBe(9222);
});

it('parses bare host:port pairs', function (): void {
    $server = RemotePlaywrightServer::fromUrl('127.0.0.1:3000');

    expect($server->host)->toBe('127.0.0.1');
    expect($server->port)->toBe(3000);
});

it('rejects urls without an explicit port', function (): void {
    expect(fn (): RemotePlaywrightServer => RemotePlaywrightServer::fromUrl('ws://playwright'))
        ->toThrow(InvalidPlaywrightUrlException::class);
});

it('rejects empty urls', function (): void {
    expect(fn (): RemotePlaywrightServer => RemotePlaywrightServer::fromUrl(''))
        ->toThrow(InvalidPlaywrightUrlException::class);
});
