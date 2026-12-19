<section class="md-panel" id="details-applications">
    <h2><i class="fa-solid fa-circle-check" aria-hidden="true"></i>{{ ui('Application & approval history') }}</h2>
    @if ($applicationEvents->isNotEmpty())
        <ol class="md-timeline">
            @foreach ($applicationEvents as $event)
                <li>
                    <i class="fa-solid {{ $event['icon'] }}" aria-hidden="true"></i>
                    <div>
                        <b>{{ $event['title'] }}</b>
                        <small>{{ system_datetime($event['at']) }}</small>
                    </div>
                </li>
            @endforeach
        </ol>
    @else
        <p class="md-empty">{{ ui('No records found') }}</p>
    @endif
</section>
