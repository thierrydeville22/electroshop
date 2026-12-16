<x-layouts.shop
    title="Electroshop | Tous les produits"
    description="Découvrez tous nos composants électroniques, cartes mères, ordinateurs et accessoires."
>

    <x-layouts.partials.mega/>


        {{-- En-tête du catalogue --}}
        <section class="border-b bg-white">
            <div class="mx-auto max-w-7xl px-4 py-9">

                <p class="text-sm font-semibold uppercase tracking-wider text-orange-600">
                    Notre catalogue
                </p>

                <h1 class="mt-2 text-3xl font-extrabold text-slate-900">
                    Tous les produits
                </h1>

                <p class="mt-3 max-w-2xl text-sm text-gray-500">
                    Trouvez les composants, équipements informatiques et accessoires
                    adaptés à vos besoins.
                </p>

            </div>
        </section>

        <section class="mx-auto max-w-7xl px-4 py-8">

            <div class="grid gap-8 lg:grid-cols-[250px_1fr]">

                {{-- Filtres --}}
                <aside>

                    <form action="{{ route('products.index') }}"
                          method="GET"
                          class="rounded-xl border border-gray-200 bg-white p-5">

                        <div class="flex items-center justify-between">
                            <h2 class="font-bold text-slate-900">
                                Filtrer les produits
                            </h2>

                            <a href="{{ route('products.index') }}"
                               class="text-xs font-semibold text-orange-600 hover:underline">
                                Réinitialiser
                            </a>
                        </div>

                        {{-- Recherche --}}
                        <div class="mt-6">

                            <label for="q"
                                   class="text-sm font-semibold text-gray-700">
                                Recherche
                            </label>

                            <input
                                id="q"
                                type="search"
                                name="q"
                                value="{{ request('q') }}"
                                placeholder="Nom, marque, référence..."
                                class="mt-2 w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100"
                            >

                        </div>

                        {{-- Catégorie --}}
                        <div class="mt-6">

                            <label for="category"
                                   class="text-sm font-semibold text-gray-700">
                                Catégorie
                            </label>

                            <select
                                id="category"
                                name="category"
                                class="mt-2 w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm outline-none focus:border-orange-500"
                            >
                                <option value="">Toutes les catégories</option>

                                @foreach($categories as $category)
                                    <option
                                        value="{{ $category->slug }}"
                                        @selected(request('category') === $category->slug)
                                    >
                                        {{ $category->name }}
                                    </option>
                                @endforeach

                            </select>

                        </div>

                        {{-- État --}}
                        <div class="mt-6">

                            <h3 class="text-sm font-semibold text-gray-700">
                                État du produit
                            </h3>

                            <div class="mt-3 space-y-3">

                                @foreach([
                                    'used' => 'Occasion',
                                    'new' => 'Neuf',
                                    'refurbished' => 'Reconditionné',
                                ] as $value => $label)

                                    <label class="flex items-center gap-3 text-sm text-gray-600">
                                        <input
                                            type="radio"
                                            name="condition"
                                            value="{{ $value }}"
                                            @checked(request('condition') === $value)
                                            class="border-gray-300 text-orange-500 focus:ring-orange-500"
                                        >
                                        {{ $label }}
                                    </label>

                                @endforeach

                            </div>

                        </div>

                        {{-- Prix --}}
                        <div class="mt-6">

                            <h3 class="text-sm font-semibold text-gray-700">
                                Prix (FCFA)
                            </h3>

                            <div class="mt-3 grid grid-cols-2 gap-2">

                                <input
                                    type="number"
                                    name="min_price"
                                    min="0"
                                    value="{{ request('min_price') }}"
                                    placeholder="Minimum"
                                    class="min-w-0 rounded-lg border border-gray-300 px-2 py-2 text-sm"
                                >

                                <input
                                    type="number"
                                    name="max_price"
                                    min="0"
                                    value="{{ request('max_price') }}"
                                    placeholder="Maximum"
                                    class="min-w-0 rounded-lg border border-gray-300 px-2 py-2 text-sm"
                                >

                            </div>

                        </div>

                        {{-- Disponibilité --}}
                        <div class="mt-6">

                            <label class="flex items-center gap-3 text-sm text-gray-600">

                                <input
                                    type="checkbox"
                                    name="availability"
                                    value="in_stock"
                                    @checked(request('availability') === 'in_stock')
                                    class="rounded border-gray-300 text-orange-500 focus:ring-orange-500"
                                >

                                Disponibles en stock

                            </label>

                        </div>

                        <button
                            type="submit"
                            class="mt-7 w-full rounded-lg bg-orange-500 px-4 py-3 text-sm font-bold text-slate-950 transition hover:bg-orange-400"
                        >
                            Appliquer les filtres
                        </button>

                    </form>

                </aside>

                {{-- Résultats --}}
                <div>

                    {{-- Barre de résultats --}}
                    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

                        <div>
                            <p class="text-sm text-gray-500">
                            <span class="font-bold text-slate-900">
{{--                                {{ $products->total() }}--}}
                            </span>
                                produits trouvés
                            </p>
                        </div>

                        <form action="{{ route('products.index') }}"
                              method="GET"
                              class="flex items-center gap-3">

                            @foreach(request()->except('sort', 'page') as $key => $value)
                                @if(is_scalar($value))
                                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                @endif
                            @endforeach

                            <label for="sort" class="shrink-0 text-sm text-gray-500">
                                Trier par
                            </label>

                            <select
                                id="sort"
                                name="sort"
                                onchange="this.form.submit()"
                                class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm outline-none focus:border-orange-500"
                            >
                                <option value="latest" @selected(request('sort', 'latest') === 'latest')>
                                    Nouveautés
                                </option>

                                <option value="price_asc" @selected(request('sort') === 'price_asc')>
                                    Prix croissant
                                </option>

                                <option value="price_desc" @selected(request('sort') === 'price_desc')>
                                    Prix décroissant
                                </option>

                                <option value="name" @selected(request('sort') === 'name')>
                                    Nom
                                </option>

                            </select>

                        </form>

                    </div>

                    {{-- Grille de produits --}}
                    @if($products->isNotEmpty())

                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">

{{--                            @foreach($products as $product)--}}

                                <x-elements.shop.products.product-card :product="$product" />

{{--                            @endforeach--}}

                        </div>

                        {{-- Pagination --}}
                        <div class="mt-10">
                            {{ $products->links() }}
                        </div>

                    @else

                        <div class="rounded-xl border border-dashed border-gray-300 bg-white px-6 py-16 text-center">

                            <div class="text-4xl">🔎</div>

                            <h2 class="mt-4 text-lg font-bold text-slate-900">
                                Aucun produit trouvé
                            </h2>

                            <p class="mt-2 text-sm text-gray-500">
                                Essayez de modifier vos critères de recherche
                                ou de supprimer certains filtres.
                            </p>

                            <a href="{{ route('products.index') }}"
                               class="mt-6 inline-flex rounded-lg bg-orange-500 px-5 py-3 text-sm font-bold text-slate-950 hover:bg-orange-400">
                                Voir tous les produits
                            </a>

                        </div>

                    @endif

                </div>

            </div>

        </section>



</x-layouts.shop>
