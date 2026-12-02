<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\ApiResponse\Support;

use Illuminate\Container\Container as ContainerInstance;
use Illuminate\Contracts\Container\Container;
use Illuminate\Http\Request;

/**
 * A Monolog processor that adds the request ID to extra.request_id. It reads
 * the current request of the current container instance when a record is
 * written, so a long-running worker, or Octane's per-request application
 * clone, never logs the ID of an earlier request.
 *
 * @internal
 */
final class RequestIdLogProcessor
{
    /**
     * Add the processor to the default log channel, once per Monolog instance.
     */
    public static function register(Container $container): void
    {
        if (! $container->bound('log')) {
            return;
        }

        $log = $container->make('log');
        $driver = is_object($log) && method_exists($log, 'driver') ? $log->driver() : $log;
        $monolog = is_object($driver) && method_exists($driver, 'getLogger') ? $driver->getLogger() : $driver;

        if (! is_object($monolog) || ! method_exists($monolog, 'pushProcessor') || ! method_exists($monolog, 'getProcessors')) {
            return;
        }

        $processors = $monolog->getProcessors();

        foreach (is_array($processors) ? $processors : [] as $processor) {
            if ($processor instanceof self) {
                return;
            }
        }

        $monolog->pushProcessor(new self);
    }

    /**
     * Monolog 1 and 2 pass an array, Monolog 3 a LogRecord.
     */
    public function __invoke(mixed $record): mixed
    {
        $container = ContainerInstance::getInstance();
        $request = $container->bound('request') ? $container->make('request') : null;
        $id = $request instanceof Request ? RequestIdExtractor::extract($request) : null;

        if ($id === null) {
            return $record;
        }

        if (is_array($record)) {
            $record['extra'] = array_merge(is_array($record['extra'] ?? null) ? $record['extra'] : [], ['request_id' => $id]);
        } elseif (is_object($record) && property_exists($record, 'extra') && is_array($record->extra)) {
            $record->extra = array_merge($record->extra, ['request_id' => $id]);
        }

        return $record;
    }
}
