
<x-layouts.shop title="Détails du produit">


    <div class="bg-slate-50 min-h-screen">

        <!-- Breadcrumb -->
        <div class="max-w-7xl mx-auto px-4 py-5">
            <nav class="flex flex-wrap gap-2 text-sm text-slate-500">
                <a href="{{ route('home') }}" class="hover:text-orange-600">
                    Accueil
                </a>
                <span>/</span>
                <a href="{{ route('products.index') }}" class="hover:text-orange-600">
                    Boutique
                </a>
                <span>/</span>
                <span class="text-slate-900 font-semibold">
                {{ $product->name }}
            </span>
            </nav>
        </div>

        <div class="max-w-7xl mx-auto px-4 pb-16">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

                <!-- Product images -->
                <div class="lg:col-span-5"
                     x-data="{
                    activeImage: '{{ asset($product->image_path) }}',
                    images: [
                        '{{ asset($product->image_path) }}',
                        @foreach($product->gallery ?? [] as $image)
                            '{{ asset($image) }}',
                        @endforeach
                    ]
                 }">

                    <div class="rounded-2xl border border-slate-200 bg-white p-5">

                        <div class="h-[350px] md:h-[430px] flex items-center justify-center">
                            <img :src="activeImage"
                                 alt="{{ $product->name }}"
                                 class="max-h-full max-w-full object-contain">
                        </div>

                        <!-- Thumbnails -->
                        <div class="flex flex-wrap gap-3 mt-5">

                            <template x-for="(image, index) in images" :key="index">
                                <button type="button"
                                        @click="activeImage = image"
                                        :class="activeImage === image
                                        ? 'border-orange-500 ring-2 ring-orange-100'
                                        : 'border-slate-200'"
                                        class="h-20 w-20 overflow-hidden rounded-xl border-2 bg-slate-50 p-2">

                                    <img :src="image"
                                         alt="Vue du produit"
                                         class="h-full w-full object-contain">
                                </button>
                            </template>

                        </div>
                    </div>
                </div>

                <!-- Product information -->
                <div class="lg:col-span-4">

                    <div class="rounded-2xl border border-slate-200 bg-white p-6">

                    <span class="text-sm font-semibold text-orange-600">
                        {{ $product->category->name ?? 'Composant électronique' }}
                    </span>

                        <h1 class="mt-3 text-2xl md:text-3xl font-extrabold text-slate-900">
                            {{ $product->name }}
                        </h1>

                        <p class="mt-3 text-sm text-slate-500">
                            Référence :
                            <span class="font-semibold text-slate-800">
                            {{ $product->sku }}
                        </span>
                        </p>

                        <div class="mt-4 flex items-center gap-2">
                            <span class="text-orange-400">★★★★★</span>
                            <span class="text-sm text-slate-500">
                            Avis clients
                        </span>
                        </div>

                        <div class="my-6 border-t border-slate-100"></div>

                        <h2 class="mb-3 font-bold text-slate-900">
                            Description du produit
                        </h2>

                        <div class="text-sm leading-7 text-slate-600">
                            {{ $product->description }}
                        </div>

                        <div class="my-6 border-t border-slate-100"></div>

                        <h2 class="mb-3 font-bold text-slate-900">
                            Informations techniques
                        </h2>

                        <dl class="space-y-3 text-sm">

                            <div class="flex justify-between gap-3">
                                <dt class="text-slate-500">Marque</dt>
                                <dd class="font-semibold text-slate-900">
                                    {{ $product->brand ?? 'Non renseignée' }}
                                </dd>
                            </div>

                            <div class="flex justify-between gap-3">
                                <dt class="text-slate-500">Référence</dt>
                                <dd class="font-semibold text-slate-900">
                                    {{ $product->sku }}
                                </dd>
                            </div>

                            <div class="flex justify-between gap-3">
                                <dt class="text-slate-500">Disponibilité</dt>
                                <dd class="font-semibold {{ $product->stock > 0 ? 'text-emerald-600' : 'text-red-600' }}">
                                    {{ $product->stock > 0 ? 'En stock' : 'Rupture de stock' }}
                                </dd>
                            </div>

                        </dl>

                    </div>
                </div>

                <!-- Purchase panel -->
                <div class="lg:col-span-3">

                    <div class="sticky top-36 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                        <p class="text-sm text-slate-500">
                            Prix de vente
                        </p>

                        <div class="mt-2 flex items-baseline gap-2">
                        <span class="text-3xl font-extrabold text-orange-600">
                            {{ number_format($product->price, 0, ',', ' ') }}
                        </span>
                            <span class="font-bold text-slate-700">FCFA</span>
                        </div>

                        <div class="my-5 border-t border-slate-100"></div>

                        <div class="mb-5">
                            <p class="text-sm font-semibold text-slate-900">
                                Disponibilité
                            </p>

                            @if($product->stock > 0)
                                <p class="mt-2 text-sm font-semibold text-emerald-600">
                                    ✓ En stock
                                </p>
                            @else
                                <p class="mt-2 text-sm font-semibold text-red-600">
                                    Indisponible
                                </p>
                            @endif
                        </div>

                        @if($product->stock > 0)

                            <form action="{{ route('cart.add', $product) }}"
                                  method="POST">

                                @csrf

                                <label for="quantity"
                                       class="mb-2 block text-sm font-semibold text-slate-700">
                                    Quantité
                                </label>

                                <input type="number"
                                       id="quantity"
                                       name="quantity"
                                       min="1"
                                       max="{{ $product->stock }}"
                                       value="1"
                                       required
                                       class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100">

                                @error('quantity')
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                                @enderror

                                <button type="submit"
                                        class="mt-4 flex w-full items-center justify-center gap-3 rounded-xl bg-orange-500 px-5 py-4 font-bold text-white transition hover:bg-orange-600">

                                    <svg class="h-5 w-5" fill="none"
                                         stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-width="2"
                                              stroke-linecap="round"
                                              stroke-linejoin="round"
                                              d="M3 3h2l2 12h12l2-8H6"/>
                                        <circle cx="10" cy="21" r="1"/>
                                        <circle cx="18" cy="21" r="1"/>
                                    </svg>

                                    Ajouter au panier
                                </button>

                            </form>

                        @else

                            <button disabled
                                    class="mt-4 w-full rounded-xl bg-slate-300 px-5 py-4 font-bold text-slate-500 cursor-not-allowed">
                                Produit indisponible
                            </button>

                        @endif

                        <a href="{{ route('cart.index') }}"
                           class="mt-3 block w-full rounded-xl border border-slate-200 px-5 py-3 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50">
                            Voir mon panier
                        </a>

                        <div class="mt-6 space-y-3 border-t border-slate-100 pt-5">

                            <div class="flex items-center gap-3 text-sm text-slate-600">
                                <span class="text-orange-500">✓</span>
                                Paiement sécurisé
                            </div>

                            <div class="flex items-center gap-3 text-sm text-slate-600">
                                <span class="text-orange-500">✓</span>
                                Livraison en Côte d'Ivoire
                            </div>

                            <div class="flex items-center gap-3 text-sm text-slate-600">
                                <span class="text-orange-500">✓</span>
                                Assistance client
                            </div>

                        </div>

                    </div>
                </div>

            </div>

        </div>
    </div>

</x-layouts.shop>
