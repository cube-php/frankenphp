<?php

use Cube\App\App;
use Cube\Interfaces\RequestInterface;
use Cube\Misc\EventManager;

EventManager::on(App::EVENT_BEFORE_RUN, function () {

    $is_frankenphp = isset($_SERVER['FRANKENPHP_WORKER']);

    if (!$is_frankenphp) {
        return null;
    }

    return function (App $app, ?RequestInterface $request = null) {
        $handler = static function () use ($app, $request) {
            $app->runApp($request);
        };

        $maxRequests = (int) ($_SERVER['MAX_REQUESTS'] ?? 0);
        for ($nbRequests = 0; !$maxRequests || $nbRequests < $maxRequests; ++$nbRequests) {
            app()->resetScoped();
            $keepRunning = frankenphp_handle_request($handler);
            $app->terminate();

            gc_collect_cycles();

            if (!$keepRunning) {
                break;
            }
        }
    };
});
