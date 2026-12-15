<section class="md-panel">
    <h2><i class="fa-solid fa-graduation-cap" aria-hidden="true"></i>{{ ui('Education') }}</h2>
    <dl class="md-facts">
        <div>
            <dt>{{ ui('Highest qualification') }}</dt>
            <dd>{{ $member->qualification ?: ui('Not provided') }}</dd>
        </div>
        <div>
            <dt>{{ ui('Institution') }}</dt>
            <dd>{{ $member->institution ?: ui('Not provided') }}</dd>
        </div>
    </dl>
</section>
