@php
    $iconOptions = \App\Helpers\FontAwesomeIcons::all();
    $isSocialLink = ($item->type ?? null) === 'social-link';
    $defaultIcon = $defaultIcon ?? ($isSocialLink ? 'fa-facebook-f' : 'fa-link');
    $rawIcon = old('icon', $item->icon ?: $defaultIcon);
    $style = old('settings.icon_style', $item->settings['icon_style'] ?? null);
    $style = is_string($style) ? $style : null;
    if (is_string($rawIcon) && preg_match('/\A(solid|regular|brands):(fa-[a-z0-9-]+)\z/', $rawIcon, $iconMatches)) {
        $selectedIcon = $iconMatches[2];
        $style = $iconMatches[1];
    } elseif (is_string($rawIcon) && preg_match('/\Afa-(solid|regular|brands)\s+(fa-[a-z0-9-]+)\z/', $rawIcon, $iconMatches)) {
        $selectedIcon = $iconMatches[2];
        $style = $iconMatches[1];
    } else {
        $selectedIcon = $rawIcon;
    }
    if (!is_string($selectedIcon) || !preg_match('/\Afa-[a-z0-9-]+\z/', $selectedIcon)) {
        $selectedIcon = $isSocialLink ? 'fa-facebook-f' : 'fa-link';
    }
    $selectedStyle = \App\Helpers\FontAwesomeIcons::styleFor($selectedIcon, $style, $isSocialLink ? 'brands' : 'solid');
    $selectedKey = $selectedStyle.':'.$selectedIcon;
    if (!isset($iconOptions[$selectedKey])) {
        $iconOptions[$selectedKey] = ['name'=>$selectedIcon,'style'=>$selectedStyle,'label'=>'Current icon','search'=>$selectedIcon];
    }
    $selectedLabel = ui($iconOptions[$selectedKey]['label']);
@endphp
<div class="md-field icon-picker" data-icon-picker>
    <span id="website-icon-label">{{ ui('Icon') }}</span>
    <div class="icon-picker-panel" role="group" aria-labelledby="website-icon-label">
        <div class="icon-picker-heading"><strong>{{ ui('Choose an icon') }}</strong><label class="visually-hidden" for="website-icon-search">{{ ui('Filter icons') }}</label><input id="website-icon-search" type="search" class="icon-picker-filter" placeholder="{{ ui('Type to filter') }}" autocomplete="off" aria-controls="website-icon-grid"></div>
        <div class="icon-picker-filters" role="group" aria-label="{{ ui('Icon style') }}">@foreach(['all'=>'All','solid'=>'Solid','regular'=>'Regular','brands'=>'Brands'] as $styleKey=>$label)<button type="button" data-icon-style-filter="{{ $styleKey }}" aria-pressed="{{ $styleKey==='all' ? 'true' : 'false' }}">{{ ui($label) }}</button>@endforeach</div>
        <div class="icon-picker-grid" id="website-icon-grid">
            @foreach($iconOptions as $value=>$option)
            <label class="icon-picker-option" title="{{ ui($option['label']) }} · {{ ui(ucfirst($option['style'])) }}" data-icon-style="{{ $option['style'] }}" data-icon-search="{{ mb_strtolower(ui($option['label']).' '.$option['search'].' '.$option['name']) }}">
                <input type="radio" name="icon" value="{{ $value }}" @checked($selectedKey===$value) data-icon-name="{{ $option['name'] }}" data-icon-family="fa-{{ $option['style'] }}" data-icon-label="{{ ui($option['label']) }}">
                <span class="icon-picker-tile"><i class="fa-{{ $option['style'] }} {{ $option['name'] }}" aria-hidden="true"></i><span class="visually-hidden">{{ ui($option['label']) }} · {{ ui(ucfirst($option['style'])) }}</span></span>
            </label>
            @endforeach
        </div>
        <p class="icon-picker-empty" data-icon-empty hidden role="status">{{ ui('No icons found') }}</p>
        <div class="icon-picker-current"><i class="fa-{{ $selectedStyle }} {{ $selectedIcon }}" data-current-icon aria-hidden="true"></i><span data-current-label>{{ $selectedLabel }}</span></div>
    </div>
</div>
@pushOnce('styles', 'website-icon-picker-styles')<link rel="stylesheet" href="{{ asset('assets/admin/icon-picker.css') }}">@endPushOnce
@pushOnce('scripts', 'website-icon-picker-scripts')<script src="{{ asset('assets/admin/icon-picker.js') }}" defer></script>@endPushOnce
