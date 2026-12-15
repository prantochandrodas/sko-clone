<section class="md-panel">
    <h2><i class="fa-solid fa-circle-info" aria-hidden="true"></i>{{ ui('Personal information') }}</h2>
    <dl class="md-facts">
        @foreach ($personalFacts as $label => $value)
            <div>
                <dt>{{ ui($label) }}</dt>
                <dd>{{ filled($value) ? $value : ui('Not provided') }}</dd>
            </div>
        @endforeach
    </dl>
</section>
