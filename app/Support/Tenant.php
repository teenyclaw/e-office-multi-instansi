<?php

namespace App\Support;

/**
 * Holds the current tenant (instansi) context for the request lifecycle.
 * Bound as a singleton in the container.
 */
class Tenant
{
    protected ?int $instansiId = null;

    protected bool $bypass = false;

    public function setId(?int $id): void
    {
        $this->instansiId = $id;
        $this->bypass = false;
    }

    public function id(): ?int
    {
        return $this->instansiId;
    }

    public function check(): bool
    {
        return ! is_null($this->instansiId);
    }

    /**
     * When bypass is enabled (e.g. Super Admin global view) the
     * instansi global scope is skipped entirely.
     */
    public function enableBypass(): void
    {
        $this->bypass = true;
        $this->instansiId = null;
    }

    public function bypassed(): bool
    {
        return $this->bypass;
    }

    /**
     * Execute a callback ignoring the tenant scope, then restore state.
     */
    public function ignoreScope(callable $callback): mixed
    {
        $prevId = $this->instansiId;
        $prevBypass = $this->bypass;

        $this->enableBypass();

        try {
            return $callback();
        } finally {
            $this->instansiId = $prevId;
            $this->bypass = $prevBypass;
        }
    }
}
