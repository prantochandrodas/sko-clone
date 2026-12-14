<form method="POST" action="{{ route('locale.update') }}" class="frontend-language-toggle language notranslate" role="group" translate="no"
    aria-label="{{ ui('Language') }}">
    @csrf
    <button type="submit" name="locale" value="en" lang="en"
        class="lang-btn {{ app()->getLocale() === 'en' ? 'active' : '' }}"
        aria-pressed="{{ app()->getLocale() === 'en' ? 'true' : 'false' }}">EN</button>
    <button type="submit" name="locale" value="bn" lang="bn"
        class="lang-btn {{ app()->getLocale() === 'bn' ? 'active' : '' }}"
        aria-pressed="{{ app()->getLocale() === 'bn' ? 'true' : 'false' }}">বাংলা</button>
</form>
