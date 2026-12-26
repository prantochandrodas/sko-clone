<?php

namespace App\Helpers;

use App\Models\Committee;
use App\Models\GeographicArea;
use Illuminate\Support\Collection;

class CommitteeAreas
{
    private Collection $areas;

    private Collection $byName;

    public function __construct()
    {
        $this->areas = GeographicArea::withoutGlobalScope('user-access')->get(['id', 'parent_id', 'type', 'name_bn'])->keyBy('id');
        $this->byName = $this->areas->groupBy(fn (GeographicArea $area): string => $area->type.'|'.trim((string) $area->name_bn));
    }

    /** The committee's own area id followed by its parents; empty when unknown.
     * @return list<int>
     */
    public function chain(Committee $committee): array
    {
        $id = $committee->metropolitan_id ?: $committee->upazila_id ?: $committee->district_id ?: $committee->division_id ?: $this->fromName((string) $committee->name_bn);

        $chain = [];
        while ($id && ! in_array((int) $id, $chain, true)) {
            $chain[] = (int) $id;
            $id = $this->areas->get($id)?->parent_id;
        }

        return $chain;
    }

    /** Generated committees store no area id, only a name such as "বরিশাল জেলা কমিটি". */
    private function fromName(string $name): ?int
    {
        $suffixes = ['district' => ' জেলা কমিটি', 'upazila' => ' উপজেলা/থানা কমিটি', 'division' => ' বিভাগীয় কমিটি', 'metropolitan' => ' কমিটি'];
        foreach ($suffixes as $type => $suffix) {
            if (str_ends_with($name, $suffix)) {
                $matches = $this->byName->get($type.'|'.trim(mb_substr($name, 0, -mb_strlen($suffix))));

                // Two areas with the same name: do not guess
                return $matches?->count() === 1 ? $matches->first()->id : null;
            }
        }

        return null;
    }
}
