<section class="md-panel" id="details-documents">
    <h2><i class="fa-solid fa-folder-open" aria-hidden="true"></i>{{ ui('Documents') }}</h2>
    @forelse ($documentRows as $document)
        <div class="md-doc-row">
            <i class="fa-solid {{ $document['icon'] }}" aria-hidden="true"></i>
            <span>{{ ui($document['label']) }}<small>{{ basename($document['path']) }}</small></span>
            <span class="md-doc-meta">{{ $document['type'] }}@if ($document['size']) &middot; {{ $document['size'] }}@endif</span>
            <div class="md-doc-actions">
                <a class="md-icon-button" href="{{ asset($document['path']) }}" download title="{{ ui('Download') }}"><i class="fa-solid fa-download" aria-hidden="true"></i></a>
                <a class="md-icon-button" href="{{ asset($document['path']) }}" target="_blank" rel="noopener" title="{{ ui('View') }}"><i class="fa-regular fa-eye" aria-hidden="true"></i></a>
            </div>
        </div>
    @empty
        <p class="md-empty">{{ ui('No records found') }}</p>
    @endforelse
</section>
