<x-layouts.shop
    title="ElectroShop | Acceuil"
    description="Page d'acceuil de Electroshop"
>

    <x-layouts.partials.hero/>
    <section id="categories" class="bg-slate-100 py-8">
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

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-8">

                <x-elements.cards.category.category_card
                    category="Pièces TV"
                    :items="['Cartes mères Tv', 'Barres LED', 'Alimentations','Ecrans']"
                    :image="asset('assets/illustrations/categories/images_categories/tv_chip.jpeg')"
                />

                <x-elements.cards.category.category_card
                    category="Composant PC"
                    :items="['Cartes mères PC','Rams','Processeurs','Disques Durs']"
                    :image="asset('assets/illustrations/categories/images_categories/pc_chip.jpeg')"
                    />

                <x-elements.cards.category.category_card
                    category="Alimentations"
                    :items="['Blocs d\'alimentation PCs & TVs',]"
                    :image="asset('assets/illustrations/categories/images_categories/peripherics_alimentation.jpeg')"
                    />

               <x-elements.cards.category.category_card
                   category="Ecrans & Moniteurs"
                   :items="['Téléviseurs','Dalles','Ecrans Pc']"
                   :image="asset('assets/illustrations/categories/images_categories/peripherics_monitor.jpeg')"
                   />

              <x-elements.cards.category.category_card
                  category="Péripheriques & Accessoires"
                  :items="['Claviers','Souris','Télécommandes','Autres']"
                  :image="asset('assets/illustrations/categories/images_categories/periphrics_keyboard.jpeg')"
                  />

            </div>
        </div>
    </section>
    <div class="border-t border-slate-200 bg-white">
        <div class="mx-auto grid max-w-7xl grid-cols-1 divide-y divide-slate-300 px-5  sm:grid-cols-3 sm:divide-x sm:divide-y-0 lg:px-8">
            <x-elements.banner.banner_card>
              <x-slot:icons>
                  <svg xmlns="http://www.w3.org/2000/svg"
                       viewBox="0 0 24 24"
                       fill="none"
                      stroke="#FE6802"
                      stroke-width="2"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      class="h-6 w-6 sm:h-8 sm:w-8"
                  >
                      <!-- paths et circle -->
                  </svg>
              </x-slot>
              <x-slot:state>NEUF</x-slot:state>
              <x-slot:title>Neuf (Garantie 12 mois)</x-slot:title>
              <x-slot:details>Composants d'origine neufs garantis.</x-slot:details>
          </x-elements.banner.banner_card>
            <x-elements.banner.banner_card>
                <x-slot:icons>
                    <svg xmlns="http://www.w3.org/2000/svg" width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="#FE6802" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-refresh-ccw-dot preview-icon"><path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/><path d="M16 16h5v5"/><circle cx="12" cy="12" r="1"/></svg>
                </x-slot>
                <x-slot:state>RECONDITIONNÉ</x-slot:state>
                <x-slot:title>Reconditionné (Testé & Garantie)</x-slot:title>
                <x-slot:details>Inpecté,préparé et garanti par les techniciens.</x-slot:details>
            </x-elements.banner.banner_card>
            <x-elements.banner.banner_card>
                <x-slot:icons>
                    <svg xmlns="http://www.w3.org/2000/svg" width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="#FE6802" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-badge-check preview-icon"><path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76"/><path d="m16 9-5.5 5.5L8 12"/></svg>
                </x-slot>
                <x-slot:state>OCCASION</x-slot:state>
                <x-slot:title>Occasion (Testé & Fonctionnel)</x-slot:title>
                <x-slot:details>Testé rigouresement,petit prix garantis.</x-slot:details>
            </x-elements.banner.banner_card>
        </div>
    </div>
    <section id="products" class="bg-slate-100 py-16 ">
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

           @if(2 != 2)
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    <x-elements.cards.produts.most_sell_product >
                        <x-slot:details>Carte mère TV Samsung</x-slot:details>
                        <x-slot:description>Lorem ipsum dolor sit amet, consectetur adipisic</x-slot:description>
                        <x-slot:brand>Samsung</x-slot:brand>
                        <x-slot:state>Occasion</x-slot:state>
                        <x-slot:price>15 0000 F CFA</x-slot:price>
                        <x-slot:image>{{asset('assets/illustrations/categories/images_categories/periphrics_keyboard.jpeg')}}</x-slot:image>
                        <x-slot:model>BX627-728GH-43</x-slot:model>
                    </x-elements.cards.produts.most_sell_product>
                    <x-elements.cards.produts.most_sell_product title="Samsung"/>
                    <x-elements.cards.produts.most_sell_product title="Samsung"/>
                    <x-elements.cards.produts.most_sell_product title="Samsung"/>
                </div>
            @else
               <span class=" mx-auto text-center">Aucun produits pour le moment</span>
           @endif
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
</x-layouts.shop>
