<?php

namespace App\Helpers;

use App\Models\MembershipType;
use Illuminate\Database\Eloquent\Collection;

class MembershipTypes
{
    private ?Collection $types = null;

    /** @return Collection<int, MembershipType> */
    public function all(): Collection
    {
        return $this->types ??= MembershipType::query()->orderBy('name_en')->get();
    }

    public function name(?string $code): string
    {
        return $code ? ($this->all()->firstWhere('code', $code)?->displayName() ?? ui(ucfirst($code))) : '';
    }

    public function forget(): void
    {
        $this->types = null;
    }
}
