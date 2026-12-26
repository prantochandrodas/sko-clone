<section class="md-panel">
    <h2><i class="fa-solid fa-circle-info" aria-hidden="true"></i>{{ ui('Personal information') }}</h2>
    <dl class="md-facts">
        @foreach ($personalFacts as $label => $value)
            @continue(in_array($label, ['Phone', 'Email'], true) && blank($value))
            <div>
                <dt>{{ ui($label) }}</dt>
                <dd>{{ filled($value) ? $value : ui('Not provided') }}</dd>
            </div>
        @endforeach
    </dl>
</section>
