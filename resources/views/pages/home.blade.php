<x-layouts.shop
    title="ElectroShop - Votre spécialiste électronique"
    description="Cartes mères TV et PC, ordinateurs, composants et accessoires électroniques."
>
<section class="bg-slate-900 text-white">
    <div class="mx-auto max-w-7xl px-4 py-16 lg:py-24">
        <div class="max-w-2xl">
                <span class="mb-4 inline-flex rounded-full bg-orange-500/20 px-4 py-2 text-sm font-semibold text-orange-400">
                    Votre spécialiste électronique
                </span>

            <h1 class="text-4xl font-extrabold leading-tight md:text-6xl">
                Les bons composants,
                <span class="text-orange-400">
                        au bon endroit.
                    </span>
            </h1>

            <p class="mt-6 max-w-xl text-lg text-slate-300">
                Découvrez nos cartes mères TV et PC,
                composants électroniques, ordinateurs
                et accessoires.
            </p>

            <div class="mt-8 flex flex-wrap gap-4">
                <a href="{{ route('products.index') }}"
                   class="rounded-lg bg-orange-500 px-6 py-3 font-semibold text-slate-950 hover:bg-orange-400">
                    Explorer les catégories
                </a>

                <a href="{{ route('products.index') }}"
                   class="rounded-lg border border-white/30 px-6 py-3 font-semibold hover:bg-white/10">
                    Voir les produits
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Engagement qualité --}}
<section class="border-b bg-white">
    <div class="mx-auto grid max-w-7xl gap-6 px-4 py-8 md:grid-cols-3">

        <div>
            <h3 class="font-bold">Cartes mères testées</h3>
            <p class="mt-1 text-sm text-gray-500">
                Chaque carte mère d'occasion est testée individuellement.
            </p>
        </div>

        <div>
            <h3 class="font-bold">Garantie selon le produit</h3>
            <p class="mt-1 text-sm text-gray-500">
                Une durée de garantie clairement indiquée sur chaque fiche.
            </p>
        </div>

        <div>
            <h3 class="font-bold">Large choix de produits</h3>
            <p class="mt-1 text-sm text-gray-500">
                Composants, ordinateurs et accessoires électroniques.
            </p>
        </div>

    </div>
</section>
</x-layouts.shop>
