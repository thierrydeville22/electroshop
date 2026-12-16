<div>
    <nav class="relative z-20 bg-[#243B5A] text-white">

        <div class="mx-auto max-w-7xl px-4">

            <div class="flex min-h-12 items-center justify-between gap-4">

                {{-- Menu mobile --}}
                <details class="group relative md:hidden">
                    <summary class="flex cursor-pointer list-none items-center gap-2 py-3 text-sm font-semibold">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2">
                            <path d="M4 6h16M4 12h16M4 18h16" />
                        </svg>

                        Catégories
                    </summary>
                    <div class="absolute left-0 top-full z-30 w-72 rounded-b-lg bg-white py-2 text-gray-800 shadow-xl">

                        <a href="{{ route('categories.index') }}"
                           class="block px-4 py-3 text-sm font-bold hover:bg-gray-100">
                            Toutes les catégories
                        </a>

                        @foreach ([
                        'pieces-tv' => 'Pièces TV',
                        'cartes-meres-tv' => 'Cartes mères TV',
                        'cartes-meres-pc' => 'Composant & Cartes mères PC',
                        'Alimentations' => 'Alimentations',
                        'accessoires' => 'Ecrans $ Accessoires',
    ] as $slug => $name)
                            <a href="{{ route('categories.show', $slug) }}"
                               class="block px-4 py-3 text-sm hover:bg-gray-100">
                                {{ $name }}
                            </a>
                        @endforeach

                    </div>
                </details>

                {{-- Navigation desktop --}}
                <div class="hidden items-center gap-6 overflow-x-auto md:flex">
                    <x-elements.links.category-link
                         route="products.index"
                         name="Tous les produits"
                    />
                    <x-elements.links.category-link
                         route="products.index"
                         name="Pièces TV"
                    />
                    <x-elements.links.category-link
                         route="products.index"
                         name="Cartes Mères TV"
                    />
                    <x-elements.links.category-link
                         route="products.index"
                         name="Cartes Mères PC"
                    />
                    <x-elements.links.category-link
                         route="products.index"
                         name="Cartes Alimentations"
                    />
                    <x-elements.links.category-link
                         route="products.index"
                         name="Écrans & Accessoires"
                    />

                </div>

                {{-- Lien catalogue --}}


            </div>

        </div>

        </nav>
</div>
