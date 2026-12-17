<?php

namespace App\Support;

use App\Models\Business;

class CurrentBusiness
{
    private ?Business $business = null;

    public function set(Business $business): void
    {
        $this->business = $business;
    }

    public function get(): ?Business
    {
        return $this->business;
    }

    public function id(): ?int
    {
        return $this->business?->id;
    }

    public function check(): bool
    {
        return $this->business !== null;
    }

    public function clear(): void
    {
        $this->business = null;
    }
}
