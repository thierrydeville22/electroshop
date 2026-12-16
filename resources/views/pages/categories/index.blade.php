
<x-layouts.shop
    title="Nos catégories - ElectroShop"
    description="Explorez nos catégories de composants électroniques, cartes mères, ordinateurs et accessoires."
>

    {{-- En-tête --}}
    <section class="bg-white border-b">
        <div class="mx-auto max-w-7xl px-4 py-10">

            <p class="text-sm font-semibold uppercase tracking-wider text-orange-600">
                Explorez notre boutique
            </p>

            <h1 class="mt-2 text-3xl font-extrabold text-slate-900 md:text-4xl">
                Toutes nos catégories
            </h1>

            <p class="mt-4 max-w-2xl text-gray-500">
                Retrouvez facilement les composants électroniques,
                ordinateurs et accessoires dont vous avez besoin.
            </p>

            <a href="{{ route('products.index') }}"
               class="mt-6 inline-flex items-center gap-2 font-semibold text-orange-600 hover:text-orange-700">
                Voir tous les produits
                <span aria-hidden="true">→</span>
            </a>

        </div>
    </section>

    {{-- Catégories --}}
    <section class="mx-auto max-w-7xl px-4 py-12">

        <div class="mb-8 flex items-end justify-between gap-4">

            <div>
                <h2 class="text-2xl font-bold text-slate-900">
                    Explorez par univers
                </h2>

                <p class="mt-2 text-sm text-gray-500">
                    Choisissez une catégorie pour découvrir les produits.
                </p>
            </div>

            <span class="hidden text-sm text-gray-500 sm:block">
                {{ $categories->count() }} catégories
            </span>

        </div>

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">

            @forelse($categories as $category)

                <a href="{{ route('categories.show', $category->slug) }}"
                   class="group overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

                    <div class="aspect-[16/10] overflow-hidden bg-gray-100">

                        @if($category->image)
                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($category->image) }}"
                                alt="{{ $category->name }}"
                                class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                loading="lazy"
                            >
                        @else
                            <div class="flex h-full items-center justify-center text-gray-400">
                                <span class="text-sm">Image à ajouter</span>
                            </div>
                        @endif

                    </div>

                    <div class="p-5">

                        <div class="flex items-start justify-between gap-3">

                            <div>
                                <h3 class="text-lg font-bold text-slate-900 group-hover:text-orange-600">
                                    {{ $category->name }}
                                </h3>

                                @if($category->description)
                                    <p class="mt-2 text-sm leading-6 text-gray-500">
                                        {{ $category->description }}
                                    </p>
                                @endif
                            </div>

                            <span class="shrink-0 rounded-full bg-orange-50 px-3 py-1 text-xs font-semibold text-orange-700">
                                {{ $category->products_count }} produits
                            </span>

                        </div>

                        <div class="mt-5 flex items-center justify-between border-t border-gray-100 pt-4">

                            <span class="text-sm font-semibold text-orange-600">
                                Découvrir
                            </span>

                            <span class="text-orange-600 transition group-hover:translate-x-1">
                                →
                            </span>

                        </div>

                    </div>

                </a>

            @empty

                <div class="col-span-full rounded-xl border border-dashed border-gray-300 bg-white p-10 text-center">
                    <h3 class="font-semibold text-slate-800">
                        Aucune catégorie disponible
                    </h3>

                    <p class="mt-2 text-sm text-gray-500">
                        Les catégories seront bientôt disponibles.
                    </p>
                </div>

            @endforelse

        </div>

    </section>

</x-layouts.shop>
