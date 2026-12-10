<?php

declare(strict_types=1);

namespace Vitamin2\Sync\Commands\Concerns;

use Closure;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Vitamin2\Sync\Data\Remote;
use Vitamin2\Sync\Exceptions\SyncException;
use Vitamin2\Sync\Sync;

use function Laravel\Prompts\select;

/**
 * Remote resolution, split out of `ResolvesSyncInput` (which composes this) for commands
 * that resolve only a remote, like `sync:test-connection`. Larastan validates a trait's
 * option/argument references against each using command's own `$signature`, so mixing in
 * the full trait there would fail analysis over options that command doesn't declare.
 *
 * @mixin Command
 */
trait ResolvesRemote
{
    protected function syncService(): Sync
    {
        return resolve(Sync::class);
    }

    /**
     * `$candidates` narrows only the prompt; a remote passed as an argument is looked up among
     * all remotes, so a disallowed one reaches its guard and gets the specific error.
     *
     * @param  Collection<string, Remote>|null  $candidates
     */
    protected function resolveRemote(string $label = 'Which remote do you want to sync with?', ?Collection $candidates = null): Remote
    {
        $sync = $this->syncService();

        $value = $this->resolveArgumentOrPrompt(
            argument: 'remote',
            label: $label,
            options: ($candidates ?? $sync->remotes())->keys()->all(),
            missingException: fn () => SyncException::remoteRequired(),
        );

        return $sync->remote($value);
    }

    /**
     * Read an argument, prompting when it's missing and failing with `$missingException`
     * when it's still not a non-empty string.
     *
     * @param  array<int|string, string>  $options
     * @param  Closure(): SyncException  $missingException
     */
    private function resolveArgumentOrPrompt(string $argument, string $label, array $options, Closure $missingException): string
    {
        $value = $this->argument($argument);

        if (! is_string($value) && $this->input->isInteractive()) {
            $value = select(label: $label, options: $options);
        }

        if (! is_string($value) || $value === '') {
            throw $missingException();
        }

        return $value;
    }
}
