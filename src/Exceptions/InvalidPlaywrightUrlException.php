<?php

declare(strict_types=1);

namespace Pest\Browser\Exceptions;

use RuntimeException;

/**
 * @internal
 */
final class InvalidPlaywrightUrlException extends RuntimeException
{
    public function __construct(string $url)
    {
        parent::__construct(sprintf(
            'The Playwright server URL [%s] is not valid. Expected format: "ws://host:port" or "host:port".',
            $url,
        ));
    }
}
