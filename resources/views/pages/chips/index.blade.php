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
                            <li class="group flex flex-col overflow-hidden rounded-xl border border-neutral-200 bg-white shadow-sm transition-shadow hover:shadow-md dark:border-neutral-800 dark:bg-neutral-900">
                                <div class="relative flex aspect-[4/3] items-center justify-center overflow-hidden bg-neutral-100 p-5 dark:bg-neutral-800">
                                    @if ($chip->image_path)
                                        <img src="{{ asset('storage/'.$chip->image_path) }}" alt="Carte {{ $chip->brand }} {{ $chip->model }}" loading="lazy" class="size-full object-contain transition-transform duration-300 group-hover:scale-105" />
                                    @else
                                        <div class="flex flex-col items-center gap-2 text-neutral-400 dark:text-neutral-500">
                                            <svg class="size-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2" /><circle cx="8.5" cy="8.5" r="1.5" /><path d="m21 15-5-5L5 21" /></svg>
                                            <span class="text-xs">Image non fournie</span>
                                        </div>
                                    @endif
                                    <span class="absolute top-3 left-3 rounded-full bg-white/95 px-2.5 py-1 text-xs font-medium text-neutral-700 shadow-sm dark:bg-neutral-950/90 dark:text-neutral-200">{{ $chip->type }}</span>
                                </div>

                                <div class="flex flex-1 flex-col p-4">
                                    <p class="text-xs font-semibold tracking-wide text-neutral-500 uppercase dark:text-neutral-400">{{ $chip->brand }}</p>
                                    <h2 class="mt-1 text-base font-semibold text-neutral-950 dark:text-white">{{ $chip->model }}</h2>
                                    @if ($chip->details)
                                        <p class="mt-2 line-clamp-2 text-sm text-neutral-600 dark:text-neutral-400">{{ $chip->details }}</p>
                                    @endif
                                    <div class="mt-auto flex items-end justify-between gap-3 pt-5">
                                        <p class="text-xl font-bold text-neutral-950 dark:text-white">{{ number_format((float) $chip->price, 0, ',', ' ') }} <span class="text-sm font-medium">€</span></p>
                                        <p class="text-xs text-neutral-500 dark:text-neutral-400">Stock : {{ $chip->quantity }}</p>
                                    </div>
                                </div>
                            </li>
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
