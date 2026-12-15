{{-- $compact = true on the Overview tab (short list), false on the Education tab (full list) --}}
<section class="md-panel">
    <h2><i class="fa-solid fa-briefcase" aria-hidden="true"></i>{{ ui('Professional information') }}</h2>
    <dl class="md-facts">
        <div>
            <dt>{{ ui('Profession') }}</dt>
            <dd>{{ $member->profession?->displayName() ?: ui('Not provided') }}</dd>
        </div>
        <div>
            <dt>{{ ui('Designation') }}</dt>
            <dd>{{ $member->designation?->displayName() ?: ui('Not provided') }}</dd>
        </div>
        <div>
            <dt>{{ ui('Workplace') }}</dt>
            <dd>{{ $member->workplace ?: ui('Not provided') }}</dd>
        </div>
        @if ($compact ?? false)
            <div>
                <dt>{{ ui('Experience') }}</dt>
                <dd>{{ $member->work_experience ?: ui('Not provided') }}</dd>
            </div>
        @else
            <div>
                <dt>{{ ui('Work Experience') }}</dt>
                <dd>{{ $member->work_experience ?: ui('Not provided') }}</dd>
            </div>
            <div>
                <dt>{{ ui('Index number') }}</dt>
                <dd>{{ $member->index_number ?: ui('Not provided') }}</dd>
            </div>
            <div>
                <dt>{{ ui('Job status') }}</dt>
                <dd>{{ $member->job_status ? ui(ucfirst($member->job_status)) : ui('Not provided') }}</dd>
            </div>
        @endif
    </dl>
</section>
