<header class="layout">
    <div class="wide">
        <a class="py-3 flex gap-1 items-end" href="{{ home_url('/') }}">
            <x-logo class="w-12"/>
            <span class="font-accent font-bold text-xl leading-none">{!! $siteName !!}</span> </a>

        @if (has_nav_menu('primary_navigation'))
            <nav class="nav-primary" aria-label="{{ wp_get_nav_menu_name('primary_navigation') }}">
                {!! wp_nav_menu(['theme_location' => 'primary_navigation', 'menu_class' => 'nav', 'echo' => false]) !!}
            </nav>
        @endif
    </div>
</header>
