<section class="md-panel">
    <h2><i class="fa-solid fa-sitemap" aria-hidden="true"></i>{{ ui('Committee & responsibilities') }}
    </h2>
    <dl class="md-facts">
        <div>
            <dt>{{ ui('Current organizational post') }}</dt>
            <dd>{{ $member->current_organizational_post ?: ui('Not provided') }}</dd>
        </div>
        <div>
            <dt>{{ ui('Previous organizational post') }}</dt>
            <dd>{{ $member->previous_organizational_post ?: ui('Not provided') }}</dd>
        </div>
        <div>
            <dt>{{ ui('Index number') }}</dt>
            <dd>{{ $member->index_number ?: ui('Not provided') }}</dd>
        </div>
        <div>
            <dt>{{ ui('Job status') }}</dt>
            <dd>{{ $member->job_status ? ui(ucfirst($member->job_status)) : ui('Not provided') }}</dd>
        </div>
    </dl>
</section>
