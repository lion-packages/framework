<?php

/**
 * -----------------------------------------------------------------------------
 * Web middleware
 * -----------------------------------------------------------------------------
 * This is where you can register web middleware for your application
 * -----------------------------------------------------------------------------
 */

declare(strict_types=1);

use Lion\Bundle\Middleware\RouteListMiddleware;
use Lion\Bundle\Support\Http\Routes;

Routes::setMiddleware([

    /**
     * Protects the route which provides the list of available routes.
     */

    RouteListMiddleware::NAME => RouteListMiddleware::class,

]);
