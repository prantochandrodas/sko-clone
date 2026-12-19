<section class="md-panel" id="details-activity">
    <h2><i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i>{{ ui('Activity history') }}</h2>
    @if ($activityEvents->isNotEmpty())
        {{-- Latest 5 events, newest first --}}
        <ol class="md-timeline">
            @foreach ($activityEvents->sortByDesc('at')->take(5) as $event)
                <li>
                    <i class="fa-solid {{ $event['icon'] }}" aria-hidden="true"></i>
                    <div>
                        <b>{{ $event['title'] }}</b>
                        <small>{{ system_datetime($event['at']) }}</small>
                        <span>{{ $event['subtitle'] }}</span>
                    </div>
                </li>
            @endforeach
        </ol>
        @canany(['persons.view', 'members.view'])
            <a class="md-view-all" href="{{ route('admin.member.show', ['person' => $member->id, 'tab' => 'history']) }}#profile-content">
                {{ ui('View full activity history') }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </a>
        @endcanany
    @else
        <p class="md-empty">{{ ui('No records found') }}</p>
    @endif
</section>
