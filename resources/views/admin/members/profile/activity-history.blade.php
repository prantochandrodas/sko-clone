<section class="md-panel">
    <h2><i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i>{{ ui('Activity history') }}</h2>
    @if ($activityEvents->isNotEmpty())
        <ol class="md-timeline">
            @foreach ($activityEvents as $event)
                <li>
                    <i class="fa-solid {{ $event['icon'] }}" aria-hidden="true"></i>
                    <div>
                        <b>{{ $event['title'] }}</b>
                        <small>{{ system_datetime($event['at']) }}</small>
                        <span>{{ $event['subtitle'] }}</span>
                        @if (!empty($event['remarks']))
                            <span>{{ $event['remarks'] }}</span>
                        @endif
                    </div>
                </li>
            @endforeach
        </ol>
    @else
        <p class="md-empty">{{ ui('No records found') }}</p>
    @endif
</section>
