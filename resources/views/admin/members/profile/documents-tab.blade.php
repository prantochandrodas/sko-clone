<section class="md-panel">
    <h2><i class="fa-solid fa-folder-open" aria-hidden="true"></i>{{ ui('Documents') }}</h2>
    <div class="md-document-list">
        @foreach ($documents as $docKey => $doc)
            @if ($doc['path'])
                <a
                    href="{{ request()->fullUrlWithQuery(['tab' => 'documents', 'document' => $docKey]) }}#profile-content">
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
    @if ($selectedDocPath)
        <div class="md-doc-preview">
            @if (strtolower(pathinfo($selectedDocPath, PATHINFO_EXTENSION)) === 'pdf')
                <object data="{{ asset($selectedDocPath) }}" type="application/pdf"
                    aria-label="{{ ui($documents[$selectedDocKey]['label']) }}">
                    <a class="md-button" href="{{ asset($selectedDocPath) }}" target="_blank"
                        rel="noopener">{{ ui('View document') }}</a>
                </object>
            @else
                <img src="{{ asset($selectedDocPath) }}"
                    alt="{{ ui($documents[$selectedDocKey]['label']) }}">
            @endif
            <a class="md-button md-small" href="{{ asset($selectedDocPath) }}" target="_blank"
                rel="noopener">
                <i class="fa-solid fa-arrow-up-right-from-square"
                    aria-hidden="true"></i>{{ ui('View document') }}
            </a>
        </div>
    @endif
</section>
