<?php

namespace App\Base\Core\Interfaces;

use App\Base\Core\DataContainer;

/**
 * Interface for middleware classes.
 */
interface MiddlewareInterface
{
    /**
     * Handles the processing of middleware.
     *
     * @param callable $next The next middleware function.
     * @return bool The result of middleware processing.
     */
    public function handle(callable $next): bool;
}
