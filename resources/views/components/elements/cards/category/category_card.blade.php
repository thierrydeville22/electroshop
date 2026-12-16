@props([
    'category' => '',
    'items' => [],
    'image' => '',
])

@php
    $visibleItems = array_slice($items, 0, 4);
    $remainingItemsCount = max(count($items) - count($visibleItems), 0);
@endphp

<div>
    <article class="group flex h-full flex-col rounded-xl bg-white shadow-xs ring-1 ring-neutral-950/10 dark:bg-neutral-900 dark:ring-neutral-800">
{{--        <div class=" flex  items-center justify-center overflow-hidden rounded-t-xl bg-neutral-100 p-5 dark:bg-neutral-800">--}}
{{--            <img src="{{$image}}"--}}
{{--                 alt="Cartes d'alimentation"--}}
{{--                 class="size-full transition-transform duration-500 group-hover:scale-105">--}}
{{--        </div>--}}
{{--        <div class="flex h-40 items-center justify-center overflow-hidden rounded-t-xl bg-amber-200 px-3 py-3">--}}
{{--            <img src="{{$image}}"--}}
{{--                 alt="Cartes mères PC"--}}
{{--                 class="h-full w-40 object-contain bg-red-400 transition-transform duration-500 group-hover:scale-105">--}}
{{--        </div>--}}
        <div class="h-40 bg-slate-100 overflow-hidden">
            <img src="{{ $image}}"
                 alt="Cartes mères PC"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
        </div>
        <div class="flex flex-1 flex-col p-4 @3xs:p-5 @sm:p-6">
            <h3 class="text-base font-semibold text-neutral-950 @sm:text-lg dark:text-neutral-50">{{ $category }}</h3>
            @if (count($items) > 0)
                <ul class="mt-1 flex flex-wrap gap-1" aria-label="Éléments de la catégorie {{ $category }}">
                    @foreach ($visibleItems as $item)
                        <li class="rounded-full bg-neutral-100 px-2.5 py-1 text-xs font-medium text-neutral-700 dark:bg-neutral-800 dark:text-neutral-300">
                            {{ $item }}
                        </li>
                    @endforeach
                    @if ($remainingItemsCount > 0)
                        <li class="rounded-full bg-neutral-100 px-2.5 py-1 text-xs font-medium text-neutral-600 dark:bg-neutral-800 dark:text-neutral-400">
                            +{{ $remainingItemsCount }} autres
                        </li>
                    @endif
                </ul>
            @else
                <p class="mt-1.5 text-sm/6 text-neutral-600 dark:text-neutral-400">Aucun élément disponible.</p>
            @endif
            <div class="mt-auto pt-5">
                <a href="#" class="group/link inline-flex items-center gap-1 rounded-sm text-sm font-medium whitespace-nowrap text-zinc-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 dark:text-zinc-50 dark:focus-visible:outline-zinc-50">Découvrir la catégorie →<svg class="size-4 shrink-0 transition-transform duration-200 group-hover/link:translate-x-0.5 motion-reduce:transition-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14" /><path d="m12 5 7 7-7 7" /></svg></a>
            </div>
        </div>
    </article>
</div>
