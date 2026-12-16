<x-layouts.guest>
    <x-layouts.partials.mega_navbar />

    <main class="min-h-screen bg-slate-50 px-4 py-8 md:px-8 md:py-12 dark:bg-neutral-950">
        <div class="mx-auto max-w-7xl">
            <nav aria-label="Fil d’Ariane" class="mb-5 text-sm text-neutral-500 dark:text-neutral-400">
                <a href="{{ route('home') }}" class="hover:text-neutral-950 dark:hover:text-white">Accueil</a>
                <span aria-hidden="true" class="px-2">/</span>
                <span aria-current="page" class="font-medium text-neutral-900 dark:text-neutral-100">Cartes mères</span>
            </nav>

            <header class="flex flex-col justify-between gap-4 border-b border-neutral-200 pb-6 sm:flex-row sm:items-end dark:border-neutral-800">
                <div>
                    <p class="text-sm font-semibold text-orange-700 dark:text-orange-400">ÉLECTRO-SHOP</p>
                    <h1 class="mt-1 text-3xl font-bold tracking-tight text-neutral-950 sm:text-4xl dark:text-white">Cartes mères et composants</h1>
                    <p class="mt-2 text-sm text-neutral-600 dark:text-neutral-400">{{ $chips->total() }} article{{ $chips->total() > 1 ? 's' : '' }} disponible{{ $chips->total() > 1 ? 's' : '' }}</p>
                </div>
                <a href="{{ route('add-chip.index') }}" class="inline-flex h-10 items-center justify-center rounded-lg bg-orange-500 px-4 text-sm font-semibold text-neutral-950 transition-colors hover:bg-orange-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-600">
                    Ajouter une carte
                </a>
            </header>

            @if ($chips->isEmpty())
                <section class="mt-10 rounded-xl border border-dashed border-neutral-300 bg-white px-6 py-16 text-center dark:border-neutral-700 dark:bg-neutral-900">
                    <h2 class="text-lg font-semibold text-neutral-950 dark:text-white">Aucune carte pour le moment</h2>
                    <p class="mt-2 text-sm text-neutral-600 dark:text-neutral-400">Les cartes ajoutées au catalogue apparaîtront ici.</p>
                    <a href="{{ route('add-chip.index') }}" class="mt-5 inline-flex h-10 items-center rounded-lg bg-orange-500 px-4 text-sm font-semibold text-neutral-950 hover:bg-orange-400">Ajouter la première carte</a>
                </section>
            @else
                <section aria-label="Catalogue des cartes" class="mt-7">
                    <ul class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                        @foreach ($chips as $chip)
                            <x-elements.cards.produts.product_card
                                :chip="$chip"
                            />
                        @endforeach
                    </ul>

                    <div class="mt-8">
                        {{ $chips->links() }}
                    </div>
                </section>
            @endif
        </div>
    </main>
</x-layouts.guest>
