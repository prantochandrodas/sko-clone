<?php

namespace App\Models;

use App\Helpers\UserAccess;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Member extends Model
{
    public const STATUSES = ['pending', 'correction', 'active', 'inactive', 'suspended', 'cancelled', 'rejected'];

    public function canCorrectInformation(): bool
    {
        if (in_array($this->status, ['inactive', 'suspended', 'cancelled', 'rejected'], true)) {
            return false;
        }

        return $this->status === 'correction' || MembershipApplication::where('member_id', $this->id)->where('application_status', 'correction')->exists();
    }

    public function syncApplicationStatus(): void
    {
        if (in_array($this->status, ['inactive', 'suspended', 'cancelled'], true)) {
            return;
        }
        $statuses = MembershipApplication::where('member_id', $this->id)->pluck('application_status');
        $this->status = match (true) {
            $statuses->contains('correction') => 'correction',
            // Approving a membership never activates a member; that is done on the member page
            $statuses->contains('approved') => $this->status === 'active' ? 'active' : 'pending',
            $statuses->isNotEmpty() && $statuses->every(fn(string $status): bool => $status === 'rejected') => 'rejected',
            default => 'pending',
        };
        $this->save();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    use HasFactory;

    public const FORM_FIELDS = ['name_bn', 'name_en', 'gender', 'birth_date', 'blood_group', 'father_name', 'mother_name', 'nid', 'phone', 'whatsapp', 'email', 'division_id', 'district_id', 'upazila_id', 'metropolitan_id', 'address', 'permanent_address', 'qualification', 'institution', 'profession_id', 'designation_id', 'workplace', 'work_experience', 'organization_id', 'member_type', 'index_number', 'job_status', 'current_organizational_post', 'previous_organizational_post', 'present_village', 'present_post_office', 'permanent_village', 'permanent_post_office', 'permanent_division_id', 'permanent_district_id', 'permanent_upazila_id', 'permanent_metropolitan_id', 'status'];

    protected $fillable = self::FORM_FIELDS;

    protected $attributes = ['status' => 'active'];

    protected function casts(): array
    {
        return ['birth_date' => 'date', 'declaration_accepted_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::creating(function (Member $member): void {
            $member->member_code = 'SKO-M-' . Str::upper((string) Str::ulid());
        });
        static::created(function (Member $member): void {
            $member->member_code = self::codeFor($member->id);
            $member->saveQuietly();
            if ($member->organization_id) {
                $member->organizations()->attach($member->organization_id, ['member_type' => $member->member_type, 'application_status' => MembershipApplication::initialStatus()]);
            }
        });
        static::addGlobalScope('user-access', function (Builder $query): void {
            $user = auth()->user();
            if (! UserAccess::restricted($user)) {
                return;
            }
            $ids = UserAccess::identifiers($user);
            $query->where(function (Builder $access) use ($user, $ids): void {
                $access->where('created_by', $user->id)->orWhere(function (Builder $assigned) use ($ids): void {
                    if ($ids['organizations'] === [] && $ids['areas'] === []) {
                        $assigned->whereRaw('1 = 0');

                        return;
                    }
                    if ($ids['organizations'] !== []) {
                        $assigned->where(function (Builder $organizations) use ($ids): void {
                            $organizations->whereIn('organization_id', $ids['organizations'])
                                ->orWhereHas('organizations', fn(Builder $query) => $query->whereIn('organizations.id', $ids['organizations']));
                        });
                    }
                    if ($ids['areas'] !== []) {
                        $assigned->where(function (Builder $areas) use ($ids): void {
                            foreach (['division_id', 'district_id', 'upazila_id', 'metropolitan_id'] as $field) {
                                $areas->orWhereIn($field, $ids['areas']);
                            }
                        });
                    }
                });
            });
        });
    }

    public static function codeFor(int $id): string
    {
        return 'SKO-M-' . str_pad((string) $id, 6, '0', STR_PAD_LEFT);
    }

    public function displayName(): string
    {
        return app()->getLocale() === 'en' ? $this->name_en : $this->name_bn;
    }

    public function organizationNames(): string
    {
        return $this->organizations->isNotEmpty() ? $this->organizations->map->displayName()->join(', ') : ($this->organization?->displayName() ?? '');
    }

    public function membershipSummary(): string
    {
        if ($this->organizations->isEmpty()) {
            return $this->organization?->displayName() ?? '';
        }

        return $this->organizations->map(fn(Organization $organization): string => $organization->displayName() . ($organization->pivot->member_type ? ' (' . membership_type_name($organization->pivot->member_type) . ')' : ''))->join('; ');
    }

    public function profession(): BelongsTo
    {
        return $this->belongsTo(Profession::class, 'profession_id');
    }

    public function designation(): BelongsTo
    {
        return $this->belongsTo(Designation::class, 'designation_id');
    }

    public function organizations(): BelongsToMany
    {
        return $this->belongsToMany(Organization::class)
            ->withoutGlobalScope('user-access')
            ->withPivot([
                'id',
                'member_type',
                'application_status',
                'starts_at',
                'expires_at',
                'review_note',
                'reviewed_by',
                'reviewed_at',
                'review_history',
            ])
            ->withTimestamps();
    }

    public function membershipApplications(): HasMany
    {
        return $this->hasMany(MembershipApplication::class, 'member_id')->orderBy('id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(MembershipPayment::class);
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'organization_id');
    }

    public function permanentDivision(): BelongsTo
    {
        return $this->belongsTo(GeographicArea::class, 'permanent_division_id');
    }

    public function permanentDistrict(): BelongsTo
    {
        return $this->belongsTo(GeographicArea::class, 'permanent_district_id');
    }

    public function permanentUpazila(): BelongsTo
    {
        return $this->belongsTo(GeographicArea::class, 'permanent_upazila_id');
    }

    public function permanentMetropolitan(): BelongsTo
    {
        return $this->belongsTo(GeographicArea::class, 'permanent_metropolitan_id');
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(GeographicArea::class, 'division_id');
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(GeographicArea::class, 'district_id');
    }

    public function upazila(): BelongsTo
    {
        return $this->belongsTo(GeographicArea::class, 'upazila_id');
    }

    public function metropolitan(): BelongsTo
    {
        return $this->belongsTo(GeographicArea::class, 'metropolitan_id');
    }
}
