<?php

namespace App\Helpers;

use App\Models\Committee;
use App\Models\CommitteeLevel;
use App\Models\CommitteeMemberApplication;
use App\Models\User;
use Illuminate\Support\Collection;

/** Level-wise approval: a committee higher up may approve, the top level approves finally. */
class CommitteeApproval
{
    private Collection $levels;

    private CommitteeAreas $areas;

    public function __construct()
    {
        $this->levels = CommitteeLevel::query()->with('heads')->get()->keyBy('id');
        $this->areas = new CommitteeAreas;
    }

    /** All head levels above the given level.
     * @return list<int>
     */
    public function ancestors(?int $levelId): array
    {
        $found = [];
        $queue = [$levelId];
        while ($queue !== []) {
            foreach ($this->levels->get(array_shift($queue))?->heads ?? [] as $head) {
                if ($head->id !== $levelId && ! in_array($head->id, $found, true)) {
                    $found[] = $head->id;
                    $queue[] = $head->id;
                }
            }
        }

        return $found;
    }

    /** A level with no head that others report to (normally কেন্দ্রীয়). */
    public function isTop(?int $levelId): bool
    {
        $level = $this->levels->get($levelId);

        return $level && $level->heads->isEmpty()
            && ($level->code === 'central' || $this->levels->contains(fn (CommitteeLevel $other): bool => $other->heads->contains('id', $level->id)));
    }

    /** Whether holding committee $held gives approval authority over $target. */
    private function covers(Committee $held, Committee $target): bool
    {
        if ($held->organization_id !== $target->organization_id) {
            return false;
        }
        if ($held->committee_level_id === $target->committee_level_id) {
            return $held->id === $target->id && $this->isTop($held->committee_level_id);
        }
        if (! in_array($held->committee_level_id, $this->ancestors($target->committee_level_id), true)) {
            return false;
        }
        if ($this->isTop($held->committee_level_id)) {
            return true;
        }
        $area = $this->areas->chain($held)[0] ?? null;

        return $area !== null && in_array($area, $this->areas->chain($target), true);
    }

    private function held(User $user): Collection
    {
        return Committee::query()->whereIn('id', UserAccess::committeeIds($user) ?? [])->get();
    }

    /** The level the user decides at, or null when the user has no authority.
     * @return array{level_id: ?int, final: bool}|null
     */
    public function authority(User $user, CommitteeMemberApplication $application): ?array
    {
        if (! UserAccess::restricted($user)) {
            return ['level_id' => null, 'final' => true];
        }
        $target = $application->committee;
        if (! $target) {
            return null;
        }
        $levels = $this->held($user)->filter(fn (Committee $held): bool => $this->covers($held, $target))
            ->pluck('committee_level_id')->unique()->values();
        // Highest of the levels held above this committee
        $best = $levels->first(fn (int $id): bool => $this->isTop($id))
            ?? $levels->first(fn (int $id): bool => $levels->intersect($this->ancestors($id))->isEmpty());

        return $best ? ['level_id' => $best, 'final' => $this->isTop($best)] : null;
    }

    /** Pending, and neither this level nor a higher one has decided yet. */
    public function open(CommitteeMemberApplication $application, array $authority): bool
    {
        if ($application->approval_status !== 'pending') {
            return false;
        }
        if ($authority['final']) {
            return true;
        }
        $blocking = [$authority['level_id'], ...$this->ancestors($authority['level_id'])];

        return ! $application->approvals()->whereIn('committee_level_id', $blocking)->exists();
    }

    /** Committees whose applications the user may see; null means all.
     * @return list<int>|null
     */
    public static function viewableIds(?User $user): ?array
    {
        $assigned = UserAccess::committeeIds($user);
        if ($assigned === null || ! $user->can('committee-applications.approve')) {
            return $assigned;
        }
        $approval = new self;
        $held = $approval->held($user);
        $below = Committee::query()->whereIn('organization_id', $held->pluck('organization_id')->unique())->get()
            ->filter(fn (Committee $target): bool => $held->contains(fn (Committee $committee): bool => $approval->covers($committee, $target)))
            ->modelKeys();

        return array_values(array_unique([...$assigned, ...$below]));
    }
}
