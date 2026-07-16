<nav id="navmenu" class="navmenu">
    <ul>
        <li>
            <a href="{{ route('home') }}"
               class="{{ request()->routeIs('home') ? 'active' : '' }}">
                {{ __('messages.home') }}
            </a>
        </li>

        <li>
            <a href="{{ route('about') }}"
               class="{{ request()->routeIs('about') ? 'active' : '' }}">
                {{ __('messages.about') }}
            </a>
        </li>

        <li>
            <a href="{{ route('offres.index') }}"
               class="{{ request()->routeIs('offres.*') ? 'active' : '' }}">
                {{ __('messages.offers') }}
            </a>
        </li>

        <li>
            <a href="{{ route('teams') }}"
               class="{{ request()->routeIs('teams') ? 'active' : '' }}">
                {{ __('messages.team') }}
            </a>
        </li>

        <li>
            <a href="{{ route('contact') }}"
               class="{{ request()->routeIs('contact') ? 'active' : '' }}">
                {{ __('messages.contact') }}
            </a>
        </li>

        <li class="language-switch">
            <a href="{{ route('lang.switch', 'fr') }}"
               class="{{ app()->getLocale() === 'fr' ? 'active-lang' : '' }}">FR</a>

            <a href="{{ route('lang.switch', 'en') }}"
               class="{{ app()->getLocale() === 'en' ? 'active-lang' : '' }}">EN</a>

            <a href="{{ route('lang.switch', 'es') }}"
               class="{{ app()->getLocale() === 'es' ? 'active-lang' : '' }}">ES</a>
        </li>

        <li>
            <a href="{{ route('paiement') }}"
            class="{{ request()->routeIs('paiement') ? 'active' : '' }}">
                {{ __('messages.payment') }}
            </a>
        </li>

        <li>
            <a href="{{ route('contact') }}" class="nav-cta">
                {{ __('messages.appointment') }}
            </a>
        </li>
    </ul>

    <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
</nav>