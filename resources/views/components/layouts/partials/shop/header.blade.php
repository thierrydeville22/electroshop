<div>
    <header id="ps-sheet"  class="bg-[#172B46] text-white">

        <div class="mx-auto max-w-7xl px-4">

            <div class="flex min-h-20 items-center justify-between gap-4">

                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2">


                    <span class="rounded-xl  border border-orange-500/30 bg-[#071522]/80 p-3 backdrop-blur-md">
                        <svg class="h-6 w-6 text-orange-400"
                             viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.5">
                            <rect x="7" y="7" width="10" height="10" rx="2"/>
                            <path d="M9 1v6m6-6v6M9 17v6m6-6v6M1 9h6m-6 6h6m10-6h6m-6 6h6"/>
                        </svg>
                    </span>

                    <span class="text-xl font-extrabold tracking-tight">
                        Electro<span class="text-orange-400">chips</span>
                    </span>
                </a>

                {{-- Recherche --}}
                <form action="{{ route('products.index') }}" method="GET" class="hidden flex-1 md:flex md:max-w-2xl">

                    <label for="product-search" class="sr-only">
                        Rechercher un produit
                    </label>

                    <input id="product-search" type="search" name="q" value="{{ request('q') }}"
                           placeholder="Rechercher un produit, une marque ou une référence..."
                           class=" min-w-0 flex-1 rounded-l-lg border-0 bg-white px-4 py-3 text-sm text-gray-900 outline-none placeholder:text-gray-400 focus:ring-2 focus:ring-orange-400">

                    <button type="submit" aria-label="Rechercher"
                            class="rounded-r-lg bg-orange-500 px-5 text-slate-950 transition hover:bg-orange-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m20 20-4-4" />
                        </svg>
                    </button>
                </form>
                <div class="ml-auto flex items-center gap-1 sm:gap-3 sm:hidden">
                    <button type="button" id="ps-sheet-open" aria-haspopup="dialog" aria-expanded="true" aria-controls="ps-sheet-panel" aria-keyshortcuts="/" class="group inline-flex h-9 shrink-0 cursor-pointer items-center gap-2 rounded-lg bg-neutral-100 text-sm text-neutral-600 outline-1 -outline-offset-1 outline-neutral-200 transition-colors duration-150 hover:text-neutral-950 hover:outline-neutral-300 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 motion-reduce:transition-none max-sm:w-9 max-sm:justify-center sm:w-64 sm:pr-1.5 sm:pl-3 dark:bg-neutral-900 dark:text-neutral-400 dark:outline-neutral-700 dark:hover:text-neutral-50 dark:hover:outline-neutral-600 dark:focus-visible:outline-zinc-50"><svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21 21-4.34-4.34" /><circle cx="11" cy="11" r="8" /></svg><span class="min-w-0 truncate max-sm:sr-only">Search frames</span><kbd class="ml-auto inline-flex h-6 min-w-6 items-center justify-center rounded-md border border-neutral-950/10 bg-white px-1.5 font-mono text-[11px] font-medium text-neutral-600 max-sm:hidden dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-400">/</kbd></button>
                </div>
                {{-- Actions --}}
                <div class="flex shrink-0 items-center gap-4">

                    {{-- Compte --}}
                    <a href="{{ Route::has('login') ? route('login') : '#' }}"
                       class="hidden items-center gap-2 sm:flex">

                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="8" r="4" />
                            <path d="M5 21v-2a7 7 0 0 1 14 0v2" />
                        </svg>

                        <span class="text-sm font-medium">
                            Mon compte
                        </span>
                    </a>

                    {{-- Panier --}}
                    <a href="{{ route('cart.index') }}" class="relative flex items-center gap-2">

                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8">
                            <path d="M3 3h2l2.4 12.2a2 2 0 0 0 2 1.8h8.7a2 2 0 0 0 2-1.6L22 7H6" />
                            <circle cx="10" cy="21" r="1" />
                            <circle cx="19" cy="21" r="1" />
                        </svg>

                        <span class="hidden text-sm font-medium sm:inline">
                            Panier
                        </span>

                        @php
                            $cartCount = collect(session('cart', []))->sum('quantity');
                        @endphp

                        <span
                            class="absolute -right-3 -top-3 flex h-5 min-w-5 items-center justify-center rounded-full bg-orange-500 px-1 text-xs font-bold text-slate-950">
                            {{ $cartCount }}
                        </span>
                    </a>

                </div>
            </div>

            {{-- Recherche mobile --}}
            {{--            <form action="{{ route('products.index') }}" method="GET" class="pb-4 hidden">--}}

            {{--                <div class="flex">--}}
            {{--                    <input type="search" name="q" value="{{ request('q') }}"--}}
            {{--                        placeholder="Rechercher un produit..."--}}
            {{--                        class="min-w-0 flex-1 rounded-l-lg border-0 bg-white px-3 py-2.5 text-sm text-gray-900 outline-none">--}}

            {{--                    <button type="submit" class="rounded-r-lg bg-orange-500 px-4 text-slate-950"--}}
            {{--                        aria-label="Rechercher">--}}
            {{--                        Rechercher--}}
            {{--                    </button>--}}
            {{--                </div>--}}
            {{--            </form>--}}
            <div id="ps-sheet-overlay" hidden class="fixed inset-0 z-50 flex justify-center sm:items-start sm:px-6 sm:pt-[8vh] sm:pb-6">
                <div data-sheet-close="" class="absolute inset-0 bg-neutral-950/40 backdrop-blur-xs max-sm:hidden"></div>
                <div id="ps-sheet-panel" role="dialog" aria-modal="true" aria-labelledby="ps-sheet-title" class="relative flex h-full w-full flex-col bg-white transition duration-200 ease-out motion-reduce:transition-none sm:h-auto sm:max-h-full sm:max-w-2xl sm:rounded-2xl sm:shadow-2xl sm:ring-1 sm:ring-neutral-950/10 dark:bg-neutral-900 dark:sm:ring-neutral-800 starting:translate-y-2 starting:opacity-0">
                    <h2 id="ps-sheet-title" class="sr-only">Search Lumora</h2>
                    <form id="ps-sheet-form" role="search" class="flex shrink-0 items-center gap-2 border-b border-neutral-200 p-3 sm:gap-3 sm:p-4 dark:border-neutral-800">
                        <div class="relative min-w-0 flex-1">
                            <label for="ps-sheet-input" class="sr-only">Search frames</label>
                            <svg class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-neutral-600 dark:text-neutral-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21 21-4.34-4.34" /><circle cx="11" cy="11" r="8" /></svg>
                            <input id="ps-sheet-input" name="q" type="text" role="combobox" aria-autocomplete="list" aria-expanded="true" aria-controls="ps-sheet-list" autocomplete="off" autocapitalize="off" spellcheck="false" enterkeyhint="search" placeholder="Frames, shapes, colours" value="sun" class="block h-11 w-full min-w-0 rounded-lg bg-neutral-100 pr-11 pl-10 text-base text-neutral-950 outline-1 -outline-offset-1 outline-neutral-200 placeholder:text-neutral-600 hover:outline-neutral-300 focus:outline-2 focus:-outline-offset-2 focus:outline-zinc-950 sm:text-sm dark:bg-neutral-900 dark:text-neutral-50 dark:outline-neutral-700 dark:placeholder:text-neutral-400 dark:hover:outline-neutral-600 dark:focus:outline-zinc-50" />
                            <button id="ps-sheet-clear" type="button" aria-label="Clear search" class="absolute top-1/2 right-1.5 inline-flex size-7 -translate-y-1/2 cursor-pointer items-center justify-center rounded-md text-neutral-600 transition-colors duration-150 hover:bg-neutral-200 hover:text-neutral-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 motion-reduce:transition-none dark:text-neutral-400 dark:hover:bg-neutral-800 dark:hover:text-neutral-50 dark:focus-visible:outline-zinc-50"><svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18" /><path d="m6 6 12 12" /></svg></button>
                        </div>
                        <button type="button" data-sheet-close="" class="inline-flex h-11 shrink-0 cursor-pointer items-center rounded-lg px-2.5 text-sm font-medium whitespace-nowrap text-neutral-950 transition-colors duration-150 hover:bg-neutral-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 motion-reduce:transition-none dark:text-neutral-50 dark:hover:bg-neutral-800 dark:focus-visible:outline-zinc-50">Cancel</button>
                    </form>
                    <div class="relative min-h-0 flex-1 overflow-y-auto overscroll-contain">
                        <div id="ps-sheet-sugg" class="px-3 pt-4 sm:px-4">
                            <p id="ps-sheet-h-sugg" class="px-1 text-xs font-medium text-neutral-600 dark:text-neutral-400">Suggested searches</p>
                            <ul aria-labelledby="ps-sheet-h-sugg" class="mt-2 flex flex-wrap gap-2">
                                <li><button type="button" data-query="sunglasses" class="inline-flex h-8 shrink-0 cursor-pointer items-center gap-1.5 rounded-full bg-neutral-100 px-3 text-sm font-medium whitespace-nowrap text-neutral-950 transition-colors duration-150 hover:bg-neutral-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 motion-reduce:transition-none dark:bg-neutral-800 dark:text-neutral-50 dark:hover:bg-neutral-700 dark:focus-visible:outline-zinc-50"><svg class="size-3.5 shrink-0 text-neutral-600 dark:text-neutral-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21 21-4.34-4.34" /><circle cx="11" cy="11" r="8" /></svg><span data-name=""><mark class="bg-transparent font-semibold text-neutral-950 dark:text-neutral-50">sun</mark>glasses</span></button></li>
                                <li><button type="button" data-query="polarised sunglasses" class="inline-flex h-8 shrink-0 cursor-pointer items-center gap-1.5 rounded-full bg-neutral-100 px-3 text-sm font-medium whitespace-nowrap text-neutral-950 transition-colors duration-150 hover:bg-neutral-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 motion-reduce:transition-none dark:bg-neutral-800 dark:text-neutral-50 dark:hover:bg-neutral-700 dark:focus-visible:outline-zinc-50"><svg class="size-3.5 shrink-0 text-neutral-600 dark:text-neutral-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21 21-4.34-4.34" /><circle cx="11" cy="11" r="8" /></svg><span data-name="">polarised <mark class="bg-transparent font-semibold text-neutral-950 dark:text-neutral-50">sun</mark>glasses</span></button></li>
                                <li><button type="button" data-query="round sunglasses" class="inline-flex h-8 shrink-0 cursor-pointer items-center gap-1.5 rounded-full bg-neutral-100 px-3 text-sm font-medium whitespace-nowrap text-neutral-950 transition-colors duration-150 hover:bg-neutral-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 motion-reduce:transition-none dark:bg-neutral-800 dark:text-neutral-50 dark:hover:bg-neutral-700 dark:focus-visible:outline-zinc-50"><svg class="size-3.5 shrink-0 text-neutral-600 dark:text-neutral-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21 21-4.34-4.34" /><circle cx="11" cy="11" r="8" /></svg><span data-name="">round <mark class="bg-transparent font-semibold text-neutral-950 dark:text-neutral-50">sun</mark>glasses</span></button></li>
                                <li><button type="button" data-query="cat-eye sunglasses" class="inline-flex h-8 shrink-0 cursor-pointer items-center gap-1.5 rounded-full bg-neutral-100 px-3 text-sm font-medium whitespace-nowrap text-neutral-950 transition-colors duration-150 hover:bg-neutral-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 motion-reduce:transition-none dark:bg-neutral-800 dark:text-neutral-50 dark:hover:bg-neutral-700 dark:focus-visible:outline-zinc-50"><svg class="size-3.5 shrink-0 text-neutral-600 dark:text-neutral-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21 21-4.34-4.34" /><circle cx="11" cy="11" r="8" /></svg><span data-name="">cat-eye <mark class="bg-transparent font-semibold text-neutral-950 dark:text-neutral-50">sun</mark>glasses</span></button></li>
                                <li hidden><button type="button" data-query="reading glasses" class="inline-flex h-8 shrink-0 cursor-pointer items-center gap-1.5 rounded-full bg-neutral-100 px-3 text-sm font-medium whitespace-nowrap text-neutral-950 transition-colors duration-150 hover:bg-neutral-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 motion-reduce:transition-none dark:bg-neutral-800 dark:text-neutral-50 dark:hover:bg-neutral-700 dark:focus-visible:outline-zinc-50"><svg class="size-3.5 shrink-0 text-neutral-600 dark:text-neutral-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21 21-4.34-4.34" /><circle cx="11" cy="11" r="8" /></svg><span data-name="">reading glasses</span></button></li>
                                <li hidden><button type="button" data-query="blue light glasses" class="inline-flex h-8 shrink-0 cursor-pointer items-center gap-1.5 rounded-full bg-neutral-100 px-3 text-sm font-medium whitespace-nowrap text-neutral-950 transition-colors duration-150 hover:bg-neutral-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 motion-reduce:transition-none dark:bg-neutral-800 dark:text-neutral-50 dark:hover:bg-neutral-700 dark:focus-visible:outline-zinc-50"><svg class="size-3.5 shrink-0 text-neutral-600 dark:text-neutral-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21 21-4.34-4.34" /><circle cx="11" cy="11" r="8" /></svg><span data-name="">blue light glasses</span></button></li>
                                <li hidden><button type="button" data-query="round frames" class="inline-flex h-8 shrink-0 cursor-pointer items-center gap-1.5 rounded-full bg-neutral-100 px-3 text-sm font-medium whitespace-nowrap text-neutral-950 transition-colors duration-150 hover:bg-neutral-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 motion-reduce:transition-none dark:bg-neutral-800 dark:text-neutral-50 dark:hover:bg-neutral-700 dark:focus-visible:outline-zinc-50"><svg class="size-3.5 shrink-0 text-neutral-600 dark:text-neutral-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21 21-4.34-4.34" /><circle cx="11" cy="11" r="8" /></svg><span data-name="">round frames</span></button></li>
                                <li hidden><button type="button" data-query="titanium frames" class="inline-flex h-8 shrink-0 cursor-pointer items-center gap-1.5 rounded-full bg-neutral-100 px-3 text-sm font-medium whitespace-nowrap text-neutral-950 transition-colors duration-150 hover:bg-neutral-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 motion-reduce:transition-none dark:bg-neutral-800 dark:text-neutral-50 dark:hover:bg-neutral-700 dark:focus-visible:outline-zinc-50"><svg class="size-3.5 shrink-0 text-neutral-600 dark:text-neutral-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21 21-4.34-4.34" /><circle cx="11" cy="11" r="8" /></svg><span data-name="">titanium frames</span></button></li>
                            </ul>
                        </div>
                        <div class="px-3 pt-4 pb-3 sm:px-4">
                            <div class="flex items-baseline justify-between gap-3 px-1">
                                <p id="ps-sheet-h-list" class="text-xs font-medium text-neutral-600 dark:text-neutral-400">Frames</p>
                                <p id="ps-sheet-count" role="status" class="text-xs text-neutral-600 tabular-nums dark:text-neutral-400">4 frames</p>
                            </div>
                            <div id="ps-sheet-list" role="listbox" aria-labelledby="ps-sheet-h-list" class="-mx-1 mt-1">
                                <a id="ps-sheet-f-rue" href="#" role="option" tabindex="-1" aria-selected="false" data-search="rue round sunglasses tortoise brown gradient acetate" class="group/option flex min-h-10 w-full cursor-pointer items-center gap-3 rounded-lg px-2 py-1.5 text-left text-sm text-neutral-950 select-none focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-zinc-950 aria-selected:bg-neutral-100 dark:text-neutral-300 dark:focus-visible:outline-zinc-50 dark:aria-selected:bg-neutral-800 dark:aria-selected:text-neutral-50">
                                    <span class="flex aspect-[4/3] w-20 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-neutral-100 p-2 group-aria-selected/option:bg-white dark:bg-neutral-800 dark:group-aria-selected/option:bg-neutral-700"><img src="https://readymadeui.com/images/sunglass1.webp" alt="" class="size-full object-contain" /></span>
                                    <span class="min-w-0 flex-1"><span data-name="" class="block truncate">Rue round <mark class="bg-transparent font-semibold text-neutral-950 dark:text-neutral-50">sun</mark>glasses</span> <span class="block truncate text-[13px] text-neutral-600 dark:text-neutral-400">Tortoise acetate · brown gradient lenses</span></span>
                                    <span class="shrink-0 text-sm font-medium whitespace-nowrap text-neutral-950 tabular-nums dark:text-neutral-50">€129</span>
                                </a>
                                <a id="ps-sheet-f-della" href="#" role="option" tabindex="-1" aria-selected="false" data-search="della cat-eye sunglasses black violet gradient acetate" class="group/option flex min-h-10 w-full cursor-pointer items-center gap-3 rounded-lg px-2 py-1.5 text-left text-sm text-neutral-950 select-none focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-zinc-950 aria-selected:bg-neutral-100 dark:text-neutral-300 dark:focus-visible:outline-zinc-50 dark:aria-selected:bg-neutral-800 dark:aria-selected:text-neutral-50">
                                    <span class="flex aspect-[4/3] w-20 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-neutral-100 p-2 group-aria-selected/option:bg-white dark:bg-neutral-800 dark:group-aria-selected/option:bg-neutral-700"><img src="https://readymadeui.com/images/sunglass2.webp" alt="" class="size-full object-contain" /></span>
                                    <span class="min-w-0 flex-1"><span data-name="" class="block truncate">Della cat-eye <mark class="bg-transparent font-semibold text-neutral-950 dark:text-neutral-50">sun</mark>glasses</span> <span class="block truncate text-[13px] text-neutral-600 dark:text-neutral-400">Black acetate · violet gradient lenses</span></span>
                                    <span class="shrink-0 text-sm font-medium whitespace-nowrap text-neutral-950 tabular-nums dark:text-neutral-50">€119</span>
                                </a>
                                <a id="ps-sheet-f-fjord" href="#" role="option" tabindex="-1" aria-selected="false" data-search="fjord square sunglasses grey wood mirrored polarised" class="group/option flex min-h-10 w-full cursor-pointer items-center gap-3 rounded-lg px-2 py-1.5 text-left text-sm text-neutral-950 select-none focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-zinc-950 aria-selected:bg-neutral-100 dark:text-neutral-300 dark:focus-visible:outline-zinc-50 dark:aria-selected:bg-neutral-800 dark:aria-selected:text-neutral-50">
                                    <span class="flex aspect-[4/3] w-20 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-neutral-100 p-2 group-aria-selected/option:bg-white dark:bg-neutral-800 dark:group-aria-selected/option:bg-neutral-700"><img src="https://readymadeui.com/images/sunglass3.webp" alt="" class="size-full object-contain" /></span>
                                    <span class="min-w-0 flex-1"><span data-name="" class="block truncate">Fjord square <mark class="bg-transparent font-semibold text-neutral-950 dark:text-neutral-50">sun</mark>glasses</span> <span class="block truncate text-[13px] text-neutral-600 dark:text-neutral-400">Grey woodgrain · mirrored lenses</span></span>
                                    <span class="shrink-0 text-sm font-medium whitespace-nowrap text-neutral-950 tabular-nums dark:text-neutral-50">€135</span>
                                </a>
                                <a id="ps-sheet-f-orbit" href="#" role="option" tabindex="-1" aria-selected="false" data-search="orbit round sunglasses black gold metal grey polarised" class="group/option flex min-h-10 w-full cursor-pointer items-center gap-3 rounded-lg px-2 py-1.5 text-left text-sm text-neutral-950 select-none focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-zinc-950 aria-selected:bg-neutral-100 dark:text-neutral-300 dark:focus-visible:outline-zinc-50 dark:aria-selected:bg-neutral-800 dark:aria-selected:text-neutral-50">
                                    <span class="flex aspect-[4/3] w-20 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-neutral-100 p-2 group-aria-selected/option:bg-white dark:bg-neutral-800 dark:group-aria-selected/option:bg-neutral-700"><img src="https://readymadeui.com/images/sunglass6.webp" alt="" class="size-full object-contain" /></span>
                                    <span class="min-w-0 flex-1"><span data-name="" class="block truncate">Orbit round <mark class="bg-transparent font-semibold text-neutral-950 dark:text-neutral-50">sun</mark>glasses</span> <span class="block truncate text-[13px] text-neutral-600 dark:text-neutral-400">Black and gold metal · grey lenses</span></span>
                                    <span class="shrink-0 text-sm font-medium whitespace-nowrap text-neutral-950 tabular-nums dark:text-neutral-50">€145</span>
                                </a>
                                <a id="ps-sheet-f-kai" href="#" role="option" tabindex="-1" aria-selected="false" hidden data-search="kai rectangle glasses black acetate optical reading frames" class="group/option flex min-h-10 w-full cursor-pointer items-center gap-3 rounded-lg px-2 py-1.5 text-left text-sm text-neutral-950 select-none focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-zinc-950 aria-selected:bg-neutral-100 dark:text-neutral-300 dark:focus-visible:outline-zinc-50 dark:aria-selected:bg-neutral-800 dark:aria-selected:text-neutral-50">
                                    <span class="flex aspect-4/3 w-20 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-neutral-100 p-2 group-aria-selected/option:bg-white dark:bg-neutral-800 dark:group-aria-selected/option:bg-neutral-700"><img src="https://readymadeui.com/images/sunglass5.webp" alt="" class="size-full object-contain" /></span>
                                    <span class="min-w-0 flex-1"><span data-name="" class="block truncate">Kai rectangle glasses</span> <span class="block truncate text-[13px] text-neutral-600 dark:text-neutral-400">Black acetate · clear lenses</span></span>
                                    <span class="shrink-0 text-sm font-medium whitespace-nowrap text-neutral-950 tabular-nums dark:text-neutral-50">€89</span>
                                </a>
                                <a id="ps-sheet-f-wren" href="#" role="option" tabindex="-1" aria-selected="false" hidden data-search="wren browline glasses black silver round frames optical" class="group/option flex min-h-10 w-full cursor-pointer items-center gap-3 rounded-lg px-2 py-1.5 text-left text-sm text-neutral-950 select-none focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-zinc-950 aria-selected:bg-neutral-100 dark:text-neutral-300 dark:focus-visible:outline-zinc-50 dark:aria-selected:bg-neutral-800 dark:aria-selected:text-neutral-50">
                                    <span class="flex aspect-4/3 w-20 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-neutral-100 p-2 group-aria-selected/option:bg-white dark:bg-neutral-800 dark:group-aria-selected/option:bg-neutral-700"><img src="https://readymadeui.com/images/sunglass7.webp" alt="" class="size-full object-contain" /></span>
                                    <span class="min-w-0 flex-1"><span data-name="" class="block truncate">Wren browline glasses</span> <span class="block truncate text-[13px] text-neutral-600 dark:text-neutral-400">Black and silver · clear lenses</span></span>
                                    <span class="shrink-0 text-sm font-medium whitespace-nowrap text-neutral-950 tabular-nums dark:text-neutral-50">€99</span>
                                </a>
                                <div id="ps-sheet-none" role="option" aria-disabled="true" aria-selected="false" hidden class="px-2 py-3 text-sm text-pretty text-neutral-600 dark:text-neutral-400">No frames match “<span id="ps-sheet-none-q">sun</span>”. Try a shape like “round” or a colour like “black”.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
</div>
@push('scripts')
<script>
    ((init) => (document.readyState === "loading" ? document.addEventListener("DOMContentLoaded", init) : init()))(() => {
    const root = document.getElementById("pf-side");
    if (!root) return;
    const $ = (id) => document.getElementById(`pf-side-${id}`);
    const form = $("form");
    const grid = $("grid");
    const items = [...grid.querySelectorAll("[data-product]")];
    // Facets whose options widen the results (any of them) and facets whose options all apply.
    const ANY = ["category", "brand", "colour", "price"];
    const ALL = ["availability"];

    const picked = (name) => [...form.querySelectorAll(`input[name="${name}"]:checked`)].map((input) => input.value);
    const minRating = () => Number(form.querySelector('input[name="rating"]:checked').value);
    // Whether a product passes the picks. With `skip`, it is what one option of that facet would
    // show: `value` in place of the facet's picks (or added to them, for a facet whose picks all apply).
    const passes = (item, skip, value) => {
    for (const name of ANY) {
    const values = name === skip ? [value] : picked(name);
    if (values.length && !values.includes(item.dataset[name])) return false;
    }
    for (const name of ALL) {
    const values = name === skip ? [...picked(name), value] : picked(name);
    const has = item.dataset[name].split(" ");
    if (!values.every((v) => has.includes(v))) return false;
    }
    return Number(item.dataset.rating) >= (skip === "rating" ? Number(value) : minRating());
    };

    // ── The applied filters as chips, each removing its own filter ──
    const chip = (label, remove) => {
    const li = document.createElement("li");
    li.className = "inline-flex h-7 items-center gap-1 rounded-full bg-neutral-100 pr-1 pl-3 text-[13px] whitespace-nowrap text-neutral-950 dark:bg-neutral-800 dark:text-neutral-300";
    li.textContent = label;
    const button = document.createElement("button");
    button.type = "button";
    button.className = "inline-flex size-5 cursor-pointer items-center justify-center rounded-full text-neutral-600 transition-colors duration-150 hover:bg-neutral-200 hover:text-neutral-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 motion-reduce:transition-none dark:text-neutral-400 dark:hover:bg-neutral-700 dark:hover:text-neutral-50 dark:focus-visible:outline-zinc-50";
    button.setAttribute("aria-label", `Remove filter: ${label}`);
    button.innerHTML = '<svg class="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18" /><path d="m6 6 12 12" /></svg>';
    button.addEventListener("click", () => {
    // Focus moves to the next chip, else the one before, else the heading.
    const all = [...$("chip-list").querySelectorAll("button")];
    const i = all.indexOf(button);
    remove();
    apply();
    const left = [...$("chip-list").querySelectorAll("button")];
    (left[i] || left[i - 1] || $("title")).focus();
    });
    li.append(button);
    return li;
    };

    // ── Filtering: the grid, the count, every option's count, and the chips follow the picks ──
    const apply = () => {
    let shown = 0;
    items.forEach((item) => {
    const match = passes(item);
    item.hidden = !match;
    if (match) shown++;
    });
    const word = shown === 1 ? " product" : " products";
    $("count").firstElementChild.textContent = shown;
    $("count").lastChild.textContent = word;
    $("done-num").textContent = shown;
    $("done-label").lastChild.textContent = word;

    // What each option would show next to the other picks; an option that would show nothing
    // is disabled (unless it is picked, so it can always be cleared).
    form.querySelectorAll("input").forEach((input) => {
    const count = items.filter((item) => passes(item, input.name, input.value)).length;
    input.closest("li").querySelector("[data-count]").textContent = count;
    input.disabled = count === 0 && !input.checked;
    });

    const applied = [];
    form.querySelectorAll('input[type="checkbox"]:checked').forEach((input) => {
    applied.push(chip(input.dataset.label, () => (input.checked = false)));
    });
    const rating = form.querySelector('input[name="rating"]:checked');
    if (rating.value !== "0") {
    applied.push(chip(`${rating.value} stars and up`, () => (form.querySelector('input[name="rating"][value="0"]').checked = true)));
    }
    $("chip-list").replaceChildren(...applied);
    $("chips").hidden = !applied.length;
    $("num").hidden = !applied.length;
    $("num").textContent = applied.length;
    };
    form.addEventListener("change", apply);
    form.addEventListener("submit", (event) => event.preventDefault());
    const clearAll = () => {
    form.reset();
    apply();
    };
    $("clear").addEventListener("click", () => {
    clearAll();
    $("title").focus();
    });
    $("reset").addEventListener("click", clearAll);

    // ── Each facet's header folds its options; Show more reveals the rest of a long list ──
    form.querySelectorAll("[aria-controls]").forEach((button) => {
    if (button.id === "pf-side-more") return;
    button.addEventListener("click", () => {
    const open = button.getAttribute("aria-expanded") !== "true";
    button.setAttribute("aria-expanded", String(open));
    document.getElementById(button.getAttribute("aria-controls")).hidden = !open;
    });
    });
    const more = $("more");
    const extra = [...$("brand-list").querySelectorAll("[data-more]")];
    more.addEventListener("click", () => {
    const open = more.getAttribute("aria-expanded") !== "true";
    more.setAttribute("aria-expanded", String(open));
    extra.forEach((li) => (li.hidden = !open));
    $("more-label").textContent = open ? "Show fewer" : `Show ${extra.length} more`;
    if (open) extra[0].querySelector("input").focus();
    });

    // ── Sort: the cards are put back in the chosen order ──
    $("sort").addEventListener("change", () => {
    const by = $("sort").value;
    const key = (item) => (by === "price-asc" ? Number(item.dataset.amount) : by === "price-desc" ? -Number(item.dataset.amount) : by === "rating" ? -Number(item.dataset.rating) : Number(item.dataset.order));
    [...items].sort((a, b) => key(a) - key(b) || a.dataset.order - b.dataset.order).forEach((item) => grid.append(item));
    });

    // ── The panel is a column from lg and a modal drawer below it ──
    const panel = $("panel");
    const opener = $("open");
    const scrim = $("scrim");
    const wide = window.matchMedia("(min-width: 64rem)");
    const setOpen = (open) => {
    opener.setAttribute("aria-expanded", String(open));
    panel.toggleAttribute("data-open", open);
    scrim.hidden = !open;
    document.documentElement.classList.toggle("overflow-hidden", open);
    if (open) {
    panel.setAttribute("role", "dialog");
    panel.setAttribute("aria-modal", "true");
    $("close").focus();
    } else {
    panel.removeAttribute("role");
    panel.removeAttribute("aria-modal");
    }
    };
    const dismiss = () => {
    setOpen(false);
    opener.focus();
    };
    opener.addEventListener("click", () => setOpen(true));
    $("close").addEventListener("click", dismiss);
    $("done").addEventListener("click", dismiss);
    scrim.addEventListener("click", dismiss);
    panel.addEventListener("keydown", (event) => {
    if (!panel.hasAttribute("data-open")) return;
    if (event.key === "Escape") {
    event.preventDefault();
    dismiss();
    } else if (event.key === "Tab") {
    // Tab and Shift+Tab go round the drawer.
    const stops = [...panel.querySelectorAll("button, input")].filter((el) => !el.disabled && el.getClientRects().length > 0 && (el.type !== "radio" || el.checked));
    const first = stops[0];
    const last = stops[stops.length - 1];
    if (event.shiftKey && document.activeElement === first) {
    event.preventDefault();
    last.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
    event.preventDefault();
    first.focus();
    }
    }
    });
    wide.addEventListener("change", () => {
    if (wide.matches && panel.hasAttribute("data-open")) setOpen(false);
    });
    });
    </script>
@endpush
