<x-layouts.guest>
    <x-layouts.partials.mega_navbar/>
    <x-layouts.partials.hero/>
    <section id="categories" class="bg-slate-100 py-16">
        <div class="max-w-7xl mx-auto px-4">

            <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <span class="w-6 h-1 bg-orange-500 rounded-full"></span>
                        <span class="text-sm font-semibold text-slate-600">Nos catégories</span>
                    </div>

                    <h2 class="text-3xl font-extrabold text-slate-900">
                        Explorez nos catégories
                    </h2>
                    <p class="text-slate-500 mt-2">
                        Retrouvez facilement les composants dont vous avez besoin.
                    </p>
                </div>

                <a href="#"
                   class="text-sm font-bold text-orange-600 hover:text-orange-700">
                    Voir toutes les catégories →
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">

                <!-- Category 1 -->
                <a href="#" class="group bg-white rounded-2xl border border-slate-200 overflow-hidden hover:border-orange-400 hover:shadow-xl transition-all">
                    <div class="h-40 bg-slate-100 overflow-hidden">
                        <img src="{{ asset('assets/illustrations/images/cartegory_1.jpeg') }}"
                             alt="Cartes mères TV"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-4 text-center">
                        <h3 class="font-bold text-slate-900 group-hover:text-orange-600">Cartes mères TV</h3>
                        <p class="text-xs text-slate-500 mt-2">Découvrir la catégorie →</p>
                    </div>
                </a>

                <!-- Category 2 -->
                <a href="#" class="group bg-white rounded-2xl border border-slate-200 overflow-hidden hover:border-orange-400 hover:shadow-xl transition-all">
                    <div class="h-40 bg-slate-100 overflow-hidden">
                        <img src="{{ asset('assets/illustrations/images/cartegory_2.jpeg') }}"
                             alt="Cartes d'alimentation"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-4 text-center">
                        <h3 class="font-bold text-slate-900 group-hover:text-orange-600">Cartes d'alimentation</h3>
                        <p class="text-xs text-slate-500 mt-2">Découvrir la catégorie →</p>
                    </div>
                </a>

                <!-- Category 3 -->
                <a href="#" class="group bg-white rounded-2xl border border-slate-200 overflow-hidden hover:border-orange-400 hover:shadow-xl transition-all">
                    <div class="h-40 bg-slate-100 overflow-hidden">
                        <img src="{{ asset('assets/illustrations/images/category_3.jpeg') }}"
                             alt="Cartes mères PC"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-4 text-center">
                        <h3 class="font-bold text-slate-900 group-hover:text-orange-600">Cartes mères PC</h3>
                        <p class="text-xs text-slate-500 mt-2">Découvrir la catégorie →</p>
                    </div>
                </a>

                <!-- Category 4 -->
                <a href="#" class="group bg-white rounded-2xl border border-slate-200 overflow-hidden hover:border-orange-400 hover:shadow-xl transition-all">
                    <div class="h-40 bg-slate-100 overflow-hidden">
                        <img src="{{ asset('assets/illustrations/images/category_4.jpeg') }}"
                             alt="Composants électroniques"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-4 text-center">
                        <h3 class="font-bold text-slate-900 group-hover:text-orange-600">Composants électroniques</h3>
                        <p class="text-xs text-slate-500 mt-2">Découvrir la catégorie →</p>
                    </div>
                </a>

                <!-- Category 5 -->
                <a href="#" class="group bg-white rounded-2xl border border-slate-200 overflow-hidden hover:border-orange-400 hover:shadow-xl transition-all">
                    <div class="h-40 bg-slate-100 overflow-hidden">
                        <img src="{{ asset('images/accessories.webp') }}"
                             alt="Accessoires électroniques"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-4 text-center">
                        <h3 class="font-bold text-slate-900 group-hover:text-orange-600">Accessoires</h3>
                        <p class="text-xs text-slate-500 mt-2">Découvrir la catégorie →</p>
                    </div>
                </a>

            </div>
        </div>
    </section>
    <section id="products" class="bg-white py-16">
        <div class="max-w-7xl mx-auto px-4">

            <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <span class="w-6 h-1 bg-orange-500 rounded-full"></span>
                        <span class="text-sm font-semibold text-slate-600">Notre sélection</span>
                    </div>

                    <h2 class="text-3xl font-extrabold text-slate-900">
                        Les plus demandés
                    </h2>
                    <p class="mt-2 text-slate-500">
                        Découvrez les produits appréciés de nos clients.
                    </p>
                </div>

                <a href="{{route('chips.index')}}" class="text-sm font-bold text-orange-600 hover:text-orange-700">
                    Voir tous les produits →
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">

                <!-- Product 1 -->
                <article class="group relative rounded-2xl border border-slate-200 bg-white overflow-hidden hover:shadow-xl hover:border-orange-300 transition-all">

                <span class="absolute top-3 left-3 z-10 rounded-full bg-orange-500 px-3 py-1 text-xs font-bold text-white">
                    Promotion
                </span>

                    <a href="#" class="block bg-slate-50 h-52 overflow-hidden">
                        <img src="{{ asset('assets/illustrations/categories/image_1.jpeg') }}"
                             alt="Carte mère TV Samsung"
                             class="w-full h-full object-contain p-4 group-hover:scale-105 transition-transform duration-500">
                    </a>

                    <div class="p-4">
                        <p class="text-xs text-slate-500 mb-1">Samsung</p>

                        <h3 class="font-bold text-slate-900 line-clamp-2 min-h-12">
                            Carte mère TV Samsung compatible
                        </h3>

                        <div class="flex items-center gap-1 mt-2 text-orange-400 text-sm">
                            ★★★★★
                            <span class="text-xs text-slate-400">(24)</span>
                        </div>

                        <div class="flex items-center justify-between gap-2 mt-4">
                            <div>
                                <p class="text-lg font-extrabold text-orange-600">
                                    45 000 FCFA
                                </p>
                                <p class="text-xs text-slate-400 line-through">
                                    55 000 FCFA
                                </p>
                            </div>

                            <button type="button"
                                    aria-label="Ajouter au panier"
                                    class="w-11 h-11 shrink-0 flex items-center justify-center rounded-xl bg-orange-500 text-white hover:bg-orange-600 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l2 12h12l2-8H6 M10 21a1 1 0 1 0 0-2 1 1 0 0 0 0 2ZM18 21a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </article>

                <!-- Product 2 -->
                <article class="group relative rounded-2xl border border-slate-200 bg-white overflow-hidden hover:shadow-xl hover:border-orange-300 transition-all">

                <span class="absolute top-3 left-3 z-10 rounded-full bg-emerald-500 px-3 py-1 text-xs font-bold text-white">
                    Nouveau
                </span>

                    <a href="#" class="block bg-slate-50 h-52 overflow-hidden">
                        <img src="{{ asset('assets/illustrations/categories/images_2.jpeg') }}"
                             alt="Carte alimentation LG"
                             class="w-full h-full object-contain p-4 group-hover:scale-105 transition-transform duration-500">
                    </a>

                    <div class="p-4">
                        <p class="text-xs text-slate-500 mb-1">LG</p>

                        <h3 class="font-bold text-slate-900 line-clamp-2 min-h-12">
                            Carte d'alimentation TV LG
                        </h3>

                        <div class="flex items-center gap-1 mt-2 text-orange-400 text-sm">
                            ★★★★★
                            <span class="text-xs text-slate-400">(18)</span>
                        </div>

                        <div class="flex items-center justify-between gap-2 mt-4">
                            <div>
                                <p class="text-lg font-extrabold text-slate-900">
                                    35 000 FCFA
                                </p>
                            </div>

                            <button type="button" aria-label="Ajouter au panier"
                                    class="w-11 h-11 shrink-0 flex items-center justify-center rounded-xl bg-orange-500 text-white hover:bg-orange-600 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l2 12h12l2-8H6 M10 21a1 1 0 1 0 0-2 1 1 0 0 0 0 2ZM18 21a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </article>

                <!-- Product 3 -->
                <article class="group relative rounded-2xl border border-slate-200 bg-white overflow-hidden hover:shadow-xl hover:border-orange-300 transition-all">

                <span class="absolute top-3 left-3 z-10 rounded-full bg-orange-500 px-3 py-1 text-xs font-bold text-white">
                    Promotion
                </span>

                    <a href="#" class="block bg-slate-50 h-52 overflow-hidden">
                        <img src="{{ asset('assets/illustrations/categories/images_3.jpeg') }}"
                             alt="Carte mère PC Asus"
                             class="w-full h-full object-contain p-4 group-hover:scale-105 transition-transform duration-500">
                    </a>

                    <div class="p-4">
                        <p class="text-xs text-slate-500 mb-1">ASUS</p>

                        <h3 class="font-bold text-slate-900 line-clamp-2 min-h-12">
                            Carte mère PC ASUS
                        </h3>

                        <div class="flex items-center gap-1 mt-2 text-orange-400 text-sm">
                            ★★★★★
                            <span class="text-xs text-slate-400">(32)</span>
                        </div>

                        <div class="flex items-center justify-between gap-2 mt-4">
                            <div>
                                <p class="text-lg font-extrabold text-orange-600">
                                    75 000 FCFA
                                </p>
                                <p class="text-xs text-slate-400 line-through">
                                    90 000 FCFA
                                </p>
                            </div>

                            <button type="button" aria-label="Ajouter au panier"
                                    class="w-11 h-11 shrink-0 flex items-center justify-center rounded-xl bg-orange-500 text-white hover:bg-orange-600 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l2 12h12l2-8H6 M10 21a1 1 0 1 0 0-2 1 1 0 0 0 0 2ZM18 21a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </article>

                <!-- Product 4 -->
                <article class="group relative rounded-2xl border border-slate-200 bg-white overflow-hidden hover:shadow-xl hover:border-orange-300 transition-all">

                    <a href="#" class="block bg-slate-50 h-52 overflow-hidden">
                        <img src="{{ asset('assets/illustrations/categories/images_5.jpeg') }}"
                             alt="Carte alimentation Sony"
                             class="w-full h-full object-contain p-4 group-hover:scale-105 transition-transform duration-500">
                    </a>

                    <div class="p-4">
                        <p class="text-xs text-slate-500 mb-1">Sony</p>

                        <h3 class="font-bold text-slate-900 line-clamp-2 min-h-12">
                            Carte d'alimentation TV Sony
                        </h3>

                        <div class="flex items-center gap-1 mt-2 text-orange-400 text-sm">
                            ★★★★★
                            <span class="text-xs text-slate-400">(20)</span>
                        </div>

                        <div class="flex items-center justify-between gap-2 mt-4">
                            <div>
                                <p class="text-lg font-extrabold text-slate-900">
                                    28 000 FCFA
                                </p>
                            </div>

                            <button type="button" aria-label="Ajouter au panier"
                                    class="w-11 h-11 shrink-0 flex items-center justify-center rounded-xl bg-orange-500 text-white hover:bg-orange-600 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l2 12h12l2-8H6 M10 21a1 1 0 1 0 0-2 1 1 0 0 0 0 2ZM18 21a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </article>

            </div>
        </div>
    </section>

    <section class="px-4 py-8">
        <div class="relative max-w-7xl mx-auto overflow-hidden rounded-2xl bg-[#071522]">

            <div class="absolute inset-0 opacity-20"
                 style="background-image: linear-gradient(90deg, #64748b 1px, transparent 1px), linear-gradient(#64748b 1px, transparent 1px); background-size: 35px 35px;">
            </div>

            <div class="relative flex flex-col md:flex-row items-center justify-between gap-6 px-8 py-8 md:px-12">

                <div class="flex items-center gap-5">
                    <div class="text-orange-500">
                        <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" d="M3 7h11v11H3z M14 11h4l3 4v3h-7z M7 21a2 2 0 1 0 0-4 2 2 0 0 0 0 4ZM18 21a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z"/>
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-2xl md:text-3xl font-extrabold text-white">
                            Livraison partout en Côte d'Ivoire
                        </h2>
                        <p class="mt-2 text-slate-300">
                            Commandez vos composants, nous nous occupons du reste.
                        </p>
                    </div>
                </div>

                <a href="#"
                   class="inline-flex items-center gap-3 whitespace-nowrap rounded-xl bg-orange-500 px-7 py-4 font-bold text-white hover:bg-orange-600 transition">
                    En savoir plus
                    <span>→</span>
                </a>

            </div>
        </div>
    </section>
    <section class="bg-slate-50 py-16">
        <div class="max-w-7xl mx-auto px-4">

            <div class="mb-8">
                <div class="flex items-center gap-2 mb-2">
                    <span class="w-6 h-1 bg-orange-500 rounded-full"></span>
                    <span class="text-sm font-semibold text-slate-600">Témoignages</span>
                </div>

                <h2 class="text-3xl font-extrabold text-slate-900">
                    Ce que disent nos clients
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                <!-- Testimonial 1 -->
                <article class="rounded-2xl border border-slate-200 bg-white p-6">
                    <div class="text-4xl font-black text-orange-500">“</div>

                    <p class="text-slate-700 leading-7">
                        Excellent service ! Qualité au rendez-vous et livraison rapide.
                    </p>

                    <div class="flex items-center justify-between mt-6">
                        <div>
                            <h3 class="font-bold text-slate-900">Client 1</h3>
                            <p class="text-xs text-slate-500">Client vérifié</p>
                        </div>
                        <div class="text-orange-400">★★★★★</div>
                    </div>
                </article>

                <!-- Testimonial 2 -->
                <article class="rounded-2xl border border-slate-200 bg-white p-6">
                    <div class="text-4xl font-black text-orange-500">“</div>

                    <p class="text-slate-700 leading-7">
                        Large choix de pièces et prix compétitifs. Je recommande vivement !
                    </p>

                    <div class="flex items-center justify-between mt-6">
                        <div>
                            <h3 class="font-bold text-slate-900">Client 2</h3>
                            <p class="text-xs text-slate-500">Client vérifié</p>
                        </div>
                        <div class="text-orange-400">★★★★★</div>
                    </div>
                </article>

                <!-- Testimonial 3 -->
                <article class="rounded-2xl border border-slate-200 bg-white p-6">
                    <div class="text-4xl font-black text-orange-500">“</div>

                    <p class="text-slate-700 leading-7">
                        Une boutique fiable pour trouver mes composants électroniques.
                    </p>

                    <div class="flex items-center justify-between mt-6">
                        <div>
                            <h3 class="font-bold text-slate-900">Client 3</h3>
                            <p class="text-xs text-slate-500">Client vérifié</p>
                        </div>
                        <div class="text-orange-400">★★★★★</div>
                    </div>
                </article>

            </div>
        </div>
    </section>
</x-layouts.guest>
