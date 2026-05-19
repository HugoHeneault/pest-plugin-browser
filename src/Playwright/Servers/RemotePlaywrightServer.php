<?php

declare(strict_types=1);

namespace Pest\Browser\Playwright\Servers;

use Pest\Browser\Contracts\PlaywrightServer;
use Pest\Browser\Exceptions\InvalidPlaywrightUrlException;

/**
 * @internal
 *
 * @codeCoverageIgnore Lifecycle is delegated to an externally-managed process.
 */
final readonly class RemotePlaywrightServer implements PlaywrightServer
{
    public function __construct(
        public string $host,
        public int $port,
    ) {
        //
    }

    /**
     * Creates a remote Playwright server from a `ws://host:port` (or `host:port`) URL.
     *
     * @throws InvalidPlaywrightUrlException
     */
    public static function fromUrl(string $url): self
    {
        $normalized = preg_replace('#^wss?://#i', '', $url) ?? $url;
        $normalized = mb_rtrim($normalized, '/');

        $parts = parse_url("tcp://$normalized");

        if (! is_array($parts) || ! isset($parts['host'], $parts['port'])) {
            throw new InvalidPlaywrightUrlException($url);
        }

        return new self($parts['host'], $parts['port']);
    }

    public function start(): void
    {
        AlreadyStartedPlaywrightServer::persist($this->host, $this->port);
    }

    public function stop(): void
    {
        AlreadyStartedPlaywrightServer::markAsStopped();
    }

    public function url(): string
    {
        return sprintf('%s:%d', $this->host, $this->port);
    }
}
