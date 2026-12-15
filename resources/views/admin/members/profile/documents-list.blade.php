<section class="md-panel">
    <h2><i class="fa-solid fa-folder-open" aria-hidden="true"></i>{{ ui('Documents') }}</h2>
    <div class="md-document-list">
        @foreach ($documents as $doc)
            @if ($doc['path'])
                <a href="{{ asset($doc['path']) }}" target="_blank" rel="noopener">
                    <i class="fa-solid {{ $doc['icon'] }}" aria-hidden="true"></i>
                    <span>{{ ui($doc['label']) }}<small>{{ basename($doc['path']) }}</small></span>
                    @include('admin.membership-design.badge', ['state' => 'verified'])
                    <i class="fa-regular fa-eye" aria-hidden="true"></i>
                </a>
            @else
                <div class="md-document-empty-row">
                    <i class="fa-solid {{ $doc['icon'] }}" aria-hidden="true"></i>
                    <span>{{ ui($doc['label']) }}<small>{{ ui('Not provided') }}</small></span>
                </div>
            @endif
        @endforeach
    </div>
</section>
