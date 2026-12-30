<?php

declare(strict_types=1);

/**
 * Sentry Techplanner — privacy strict.
 *
 * DSN solo in env server/zorin (SENTRY_LARAVEL_DSN), mai in repo/chat.
 * PII off non basta: query, header, cookie, body e breadcrumb SQL possono
 * uscire, quindi sono spenti/filtrati esplicitamente qui.
 *
 * @see docs/wiki/sentry-mcp.md
 */
return [
    'dsn' => env('SENTRY_LARAVEL_DSN', env('SENTRY_DSN')),
    'release' => env('SENTRY_RELEASE'),
    'environment' => env('SENTRY_ENVIRONMENT', env('APP_ENV')),
    'send_default_pii' => false,
    'traces_sample_rate' => 0.0,
    'profiles_sample_rate' => 0.0,
    'max_request_body_size' => 'never',
    'breadcrumbs' => [
        'logs' => false,
        'sql_queries' => false,
        'sql_bindings' => false,
        'queue_info' => false,
        'command_info' => false,
        'http_client_requests' => false,
        'cache' => false,
        'livewire' => false,
        'notifications' => false,
    ],
    'tracing' => [
        'queue_job_transactions' => false,
        'queue_jobs' => false,
        'sql_queries' => false,
        'sql_origin' => false,
        'views' => false,
        'livewire' => false,
        'http_client_requests' => false,
        'cache' => false,
        'redis_commands' => false,
    ],
    'before_send' => static function (\Sentry\Event $event): ?\Sentry\Event {
        $request = $event->getRequest();
        unset(
            $request['query_string'],
            $request['headers'],
            $request['cookies'],
            $request['data'],
            $request['env'],
        );
        $event->setRequest($request);
        $event->setUser(null);

        return $event;
    },
];
