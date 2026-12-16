
<header class="sticky top-0 z-50 bg-[#071522] shadow-lg">

    <!-- Main navigation -->
    <div class="border-b border-white/10">
        <div class="mx-auto flex max-w-7xl items-center gap-5 px-4 py-4">

            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2">
                <img src="{{ asset('images/logo.svg') }}"
                     alt="ElectroShop"
                     class="h-11 w-auto">

                <span class="text-xl font-extrabold text-white">
                    Electro<span class="text-orange-500">Shop</span>
                </span>
            </a>

            <!-- Search -->
            <form action="{{ route('chips.index') }}"
                  method="GET"
                  class="hidden flex-1 md:flex">

                <input type="search"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Rechercher un produit, une marque…"
                       class="min-w-0 flex-1 rounded-l-lg bg-white px-5 py-3 text-sm text-slate-900 outline-none focus:ring-2 focus:ring-orange-500">

                <button type="submit"
                        aria-label="Rechercher"
                        class="rounded-r-lg bg-orange-500 px-6 text-white hover:bg-orange-600 transition">

                    <svg class="h-5 w-5" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7" stroke-width="2"/>
                        <path d="m16 16 4 4" stroke-width="2"
                              stroke-linecap="round"/>
                    </svg>
                </button>
            </form>

            <!-- Account -->
            <a href="{{ route('chips.index') }}"
               class="hidden items-center gap-2 text-white sm:flex">

                <svg class="h-6 w-6" fill="none"
                     stroke="currentColor" viewBox="0 0 24 24">
                    <circle cx="12" cy="8" r="4" stroke-width="1.8"/>
                    <path d="M4 21a8 8 0 0 1 16 0"
                          stroke-width="1.8"/>
                </svg>

                <span class="text-sm font-semibold">
                    Mon compte
                </span>
            </a>

            <!-- Cart -->
            <a href="{{ route('chips.index') }}"
               class="relative flex shrink-0 items-center gap-2 text-white">

                <div class="relative">
                    <svg class="h-7 w-7" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M3 3h2l2.4 12.5a2 2 0 0 0 2 1.5h8.8a2 2 0 0 0 2-1.5L22 8H6"
                              stroke-width="1.8"
                              stroke-linecap="round"
                              stroke-linejoin="round"/>
                        <circle cx="10" cy="21" r="1"/>
                        <circle cx="18" cy="21" r="1"/>
                    </svg>

                    <span class="absolute -right-2 -top-2 flex h-5 min-w-5
                                 items-center justify-center rounded-full
                                 bg-orange-500 px-1 text-xs font-bold text-white">
                        {{ collect(session('cart', []))->sum('quantity') }}
                    </span>
                </div>

                <span class="hidden text-sm font-semibold lg:block">
                    Panier
                </span>
            </a>

        </div>
    </div>

    <!-- Secondary navigation -->
{{--    <nav class="bg-white">--}}
{{--        <div class="mx-auto flex max-w-7xl items-center gap-7--}}
{{--                    overflow-x-auto px-4 py-3 text-sm font-semibold--}}
{{--                    text-slate-700 whitespace-nowrap">--}}

{{--            <a href="{{ route('home') }}"--}}
{{--               class="hover:text-orange-600">Accueil</a>--}}

{{--            <a href="{{ route('chips.index') }}"--}}
{{--               class="hover:text-orange-600">Tous les produits</a>--}}

{{--            <a href="#categories"--}}
{{--               class="hover:text-orange-600">Catégories</a>--}}

{{--            <a href="{{ route('chips.index', ['featured' => 1]) }}"--}}
{{--               class="hover:text-orange-600">Produits populaires</a>--}}

{{--            <a href="#delivery"--}}
{{--               class="hover:text-orange-600">Livraison</a>--}}

{{--            <a href="#contact"--}}
{{--               class="hover:text-orange-600">Contact</a>--}}

{{--        </div>--}}
{{--    </nav>--}}
    <x-layouts.partials.mega_navbar/>

    <!-- Mobile search -->
    <form action="{{ route('chips.index') }}"
          method="GET"
          class="flex px-4 pb-3 md:hidden">

        <input type="search"
               name="search"
               placeholder="Rechercher un produit, une marque…"
               class="min-w-0 flex-1 rounded-l-lg bg-white px-4 py-2.5 text-sm text-slate-900 outline-none">

        <button type="submit"
                class="rounded-r-lg bg-orange-500 px-4 text-white">
            Rechercher
        </button>
    </form>

</header>
