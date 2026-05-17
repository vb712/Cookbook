@props(['active' => null])

<nav x-data="{ compact: false }"
     x-init="window.addEventListener('scroll', () => compact = window.scrollY > 40)"
     :class="compact ? 'py-2 scale-[0.98]' : 'py-3'"
     class="fixed top-4 left-1/2 -translate-x-1/2 z-50 bg-cream/95 backdrop-blur border-2 border-ink rounded-full shadow-paper-sm px-4 sm:px-6 flex items-center gap-2 sm:gap-6 transition-all duration-300 origin-center max-w-[calc(100%-2rem)]">
    <a href="{{ url('/') }}" class="flex items-center gap-2 shrink-0">
        <img src="/img/mascotCOOKBOOK.png" alt="CookBook" class="h-9 w-9 rounded-full ring-2 ring-ink">
        <span class="font-display font-black text-xl text-wine hidden sm:inline">CookBook</span>
    </a>

    <ul class="flex items-center gap-1 sm:gap-2 text-sm font-medium">
        @php
            $links = [
                'explore'       => ['Explore',  '/explore'],
                'planner'       => ['Planner',  '/planner'],
                'favorites'     => ['Favorites','/favorites'],
                'shopping-list' => ['Shopping', '/shopping-list'],
            ];
        @endphp
        @foreach($links as $key => [$label, $url])
            <li>
                <a href="{{ $url }}"
                   class="px-3 py-1.5 rounded-full transition-colors duration-150 {{ $active === $key ? 'bg-wine text-cream' : 'text-ink hover:bg-mustard/60' }}">
                    {{ $label }}
                </a>
            </li>
        @endforeach
    </ul>

    <div class="flex items-center gap-2 shrink-0">
        @auth
            <a href="{{ url('/dashboard') }}" class="hidden sm:inline px-3 py-1.5 rounded-full text-sm font-medium text-ink hover:bg-mustard/60">Dashboard</a>
            <form method="POST" action="{{ route('logout') }}" class="inline">@csrf
                <button class="px-3 py-1.5 rounded-full text-sm font-medium text-tomato hover:bg-tomato/10">Log out</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="hidden sm:inline px-3 py-1.5 text-sm font-medium text-ink hover:text-tomato">Log in</a>
            <a href="{{ route('register') }}" class="px-4 py-1.5 rounded-full bg-tomato text-cream text-sm font-bold uppercase tracking-wide hover:translate-x-[1px] hover:translate-y-[1px] shadow-paper-sm hover:shadow-none transition-all">Sign up</a>
        @endauth
    </div>
</nav>
