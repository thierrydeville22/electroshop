
@props(['product'])

<a href="{{ route('products.show', $product->slug) }}"
   class="group flex h-full flex-col overflow-hidden rounded-xl border border-gray-200 bg-white transition hover:-translate-y-1 hover:shadow-lg">

    {{-- Image --}}
    <div class="relative aspect-square overflow-hidden bg-gray-100">

        @if($product->image_path)
            <img
                src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($product->image_path) }}"
                alt="{{ $product->name }}"
                class="h-full w-full object-contain p-4 transition duration-500 group-hover:scale-105"
                loading="lazy"
            >
        @else
            <div class="flex h-full items-center justify-center text-sm text-gray-400">
                Image indisponible
            </div>
        @endif

        {{-- État du produit --}}
        @if($product->condition === 'used')
            <span class="absolute left-3 top-3 rounded-md bg-amber-100 px-2.5 py-1 text-xs font-bold text-amber-800">
                Occasion
            </span>
        @elseif($product->condition === 'new')
            <span class="absolute left-3 top-3 rounded-md bg-blue-100 px-2.5 py-1 text-xs font-bold text-blue-800">
                Neuf
            </span>
        @elseif($product->condition === 'refurbished')
            <span class="absolute left-3 top-3 rounded-md bg-purple-100 px-2.5 py-1 text-xs font-bold text-purple-800">
                Reconditionné
            </span>
        @endif

    </div>

    {{-- Informations --}}
    <div class="flex flex-1 flex-col p-4">

        @if($product->brand)
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                {{ $product->brand }}
            </p>
        @endif

        <h3 class="mt-1 line-clamp-2 font-semibold text-slate-900 group-hover:text-orange-600">
            {{ $product->name }}
        </h3>

        @if($product->sku)
            <p class="mt-2 text-xs text-gray-500">
                Réf. : {{ $product->sku }}
            </p>
        @endif

        {{-- Contrôle et garantie --}}
        @if($product->condition === 'used')
            <div class="mt-3 space-y-1">

                @if($product->is_tested)
                    <p class="flex items-center gap-1.5 text-xs font-medium text-green-700">
                        <span>✓</span>
                        Testé individuellement
                    </p>
                @endif

                @if($product->warranty_duration_months)
                    <p class="flex items-center gap-1.5 text-xs font-medium text-green-700">
                        <span>✓</span>
                        Garantie {{ $product->warranty_duration_months }} mois
                    </p>
                @endif

            </div>
        @endif

        <div class="mt-auto pt-4">

            <p class="text-xl font-extrabold text-slate-900">
                {{ number_format($product->price, 0, ',', ' ') }} FCFA
            </p>

            <span class="mt-3 inline-flex w-full items-center justify-center rounded-lg bg-orange-500 px-4 py-2.5 text-sm font-bold text-slate-950 transition group-hover:bg-orange-400">
                Voir le produit
            </span>

        </div>

    </div>

</a>
