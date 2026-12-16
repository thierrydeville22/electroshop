<x-layouts.shop
    title="Electroshop | Tous les produits"
    description="Découvrez tous nos composants électroniques, cartes mères, ordinateurs et accessoires."
>


    <section id="pf-side" aria-labelledby="pf-side-title" class="px-4 py-12 md:px-8 md:py-16">
        <div class="mx-auto max-w-7xl">
            <div class="flex flex-wrap items-end justify-between gap-x-6 gap-y-4">
                <div>
                    <p class="text-xs font-medium tracking-wider text-neutral-600 uppercase dark:text-neutral-400">Brightpath</p>
                    <h2 id="pf-side-title" tabindex="-1" class="mt-1 text-2xl font-semibold tracking-tight text-balance text-neutral-950 focus:outline-hidden dark:text-neutral-50">Watches and eyewear</h2>
                    <p id="pf-side-count" role="status" class="mt-1 text-sm text-neutral-600 dark:text-neutral-400"><span class="font-medium text-neutral-950 tabular-nums dark:text-neutral-50">12</span> products</p>
                </div>
                <div class="flex w-full items-center gap-3 sm:w-auto">
                    <button type="button" id="pf-side-open" aria-expanded="false" aria-controls="pf-side-panel" class="inline-flex h-9 cursor-pointer items-center gap-2 rounded-lg border border-neutral-200 bg-white px-3.5 text-sm font-medium whitespace-nowrap text-neutral-950 shadow-xs transition-colors duration-150 hover:bg-neutral-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 active:translate-y-px motion-reduce:transition-none lg:hidden dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-50 dark:hover:bg-neutral-800 dark:focus-visible:outline-zinc-50"><svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 5H3" /><path d="M12 19H3" /><path d="M14 3v4" /><path d="M16 17v4" /><path d="M21 12h-9" /><path d="M21 19h-5" /><path d="M21 5h-7" /><path d="M8 10v4" /><path d="M8 12H3" /></svg>Filters<span id="pf-side-num" hidden class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-neutral-950 px-1.5 text-xs font-medium text-white tabular-nums dark:bg-neutral-50 dark:text-neutral-950">0</span></button>
                    <div class="relative min-w-0 flex-1 sm:w-52 sm:flex-none">
                        <label for="pf-side-sort" class="sr-only">Sort by</label>
                        <select id="pf-side-sort" class="h-9 w-full cursor-pointer appearance-none rounded-lg bg-neutral-100 pr-9 pl-3 text-sm font-medium text-neutral-950 outline-1 -outline-offset-1 outline-neutral-200 hover:outline-neutral-300 focus:outline-2 focus:-outline-offset-2 focus:outline-zinc-950 dark:bg-neutral-900 dark:text-neutral-50 dark:[color-scheme:dark] dark:outline-neutral-700 dark:hover:outline-neutral-600 dark:focus:outline-zinc-50">
                            <option value="featured">Sort: Featured</option>
                            <option value="price-asc">Price: low to high</option>
                            <option value="price-desc">Price: high to low</option>
                            <option value="rating">Top rated</option>
                        </select>
                        <svg class="pointer-events-none absolute top-1/2 right-3 size-4 -translate-y-1/2 text-neutral-600 dark:text-neutral-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m7 15 5 5 5-5" /><path d="m7 9 5-5 5 5" /></svg>
                    </div>
                </div>
            </div>
            <div id="pf-side-chips" hidden class="mt-4 flex flex-wrap items-center gap-2">
                <ul id="pf-side-chip-list" aria-label="Applied filters" class="flex flex-wrap gap-2"></ul>
                <button type="button" id="pf-side-clear" class="ml-1 cursor-pointer rounded-sm text-[13px] font-medium whitespace-nowrap text-neutral-600 underline underline-offset-4 transition-colors duration-150 hover:text-neutral-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 dark:text-neutral-400 dark:hover:text-neutral-50 dark:focus-visible:outline-zinc-50">Clear all</button>
            </div>
            <div class="mt-6 flex gap-10 border-t border-neutral-200 pt-6 dark:border-neutral-800">
                <div id="pf-side-scrim" hidden class="fixed inset-0 z-40 bg-neutral-950/40 backdrop-blur-xs transition-opacity duration-300 motion-reduce:transition-none lg:hidden starting:opacity-0"></div>
                <div id="pf-side-panel" aria-labelledby="pf-side-panel-title" class="flex-col max-lg:fixed max-lg:inset-y-0 max-lg:left-0 max-lg:z-50 max-lg:hidden max-lg:w-full max-lg:max-w-sm max-lg:bg-white max-lg:shadow-2xl max-lg:ring-1 max-lg:ring-neutral-950/10 max-lg:transition-transform max-lg:duration-300 max-lg:ease-out max-lg:data-open:flex max-lg:motion-reduce:transition-none lg:sticky lg:top-6 lg:flex lg:w-60 lg:shrink-0 lg:self-start dark:max-lg:bg-neutral-900 dark:max-lg:ring-neutral-800 max-lg:starting:-translate-x-full">
                    <div class="flex h-14 shrink-0 items-center justify-between gap-4 border-b border-neutral-200 px-4 lg:hidden dark:border-neutral-800">
                        <h2 id="pf-side-panel-title" class="text-base font-semibold text-neutral-950 dark:text-neutral-50">Filters</h2>
                        <button type="button" id="pf-side-close" aria-label="Close filters" class="inline-flex size-9 cursor-pointer items-center justify-center rounded-lg text-neutral-600 transition-colors duration-150 hover:bg-neutral-100 hover:text-neutral-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 dark:text-neutral-400 dark:hover:bg-neutral-800 dark:hover:text-neutral-50 dark:focus-visible:outline-zinc-50"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18" /><path d="m6 6 12 12" /></svg></button>
                    </div>
                    <form id="pf-side-form" aria-label="Product filters" class="flex-1 divide-y divide-neutral-200 max-lg:overflow-y-auto max-lg:px-4 dark:divide-neutral-800">
                        <div class="py-4 first:pt-3 lg:first:pt-0">
                            <h3 class="text-sm font-semibold text-neutral-950 dark:text-neutral-50"><button type="button" id="pf-side-category-toggle" aria-expanded="true" aria-controls="pf-side-category-group" class="group flex w-full cursor-pointer items-center justify-between gap-3 rounded-md py-1 text-left focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 dark:focus-visible:outline-zinc-50">Category<svg class="size-4 shrink-0 text-neutral-600 transition-transform duration-150 group-aria-expanded:rotate-180 motion-reduce:transition-none dark:text-neutral-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6" /></svg></button></h3>
                            <fieldset id="pf-side-category-group" class="mt-3">
                                <legend class="sr-only">Category</legend>
                                <ul class="space-y-2.5">
                                    <li class="flex items-center gap-3 text-sm has-[:disabled]:opacity-50">
                                        <div class="group grid size-4 shrink-0 grid-cols-1">
                                            <input id="pf-side-category-smart" type="checkbox" name="category" value="smart" data-label="Smartwatches" class="col-start-1 row-start-1 cursor-pointer appearance-none rounded-sm border border-neutral-500 bg-white checked:border-zinc-950 checked:bg-zinc-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 disabled:cursor-not-allowed disabled:bg-neutral-100 dark:border-neutral-500 dark:bg-neutral-900 dark:checked:border-zinc-50 dark:checked:bg-zinc-50 dark:focus-visible:outline-zinc-50 dark:disabled:bg-neutral-800" />
                                            <svg class="pointer-events-none col-start-1 row-start-1 size-3.5 self-center justify-self-center stroke-white opacity-0 group-has-checked:opacity-100 dark:stroke-zinc-950" viewBox="0 0 14 14" fill="none" aria-hidden="true"><path d="M3 8L6 11L11 3.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                        </div>
                                        <label for="pf-side-category-smart" class="grow cursor-pointer text-neutral-950 dark:text-neutral-300">Smartwatches</label>
                                        <span data-count="" class="text-xs text-neutral-600 tabular-nums dark:text-neutral-400">5</span>
                                    </li>
                                    <li class="flex items-center gap-3 text-sm has-[:disabled]:opacity-50">
                                        <div class="group grid size-4 shrink-0 grid-cols-1">
                                            <input id="pf-side-category-watch" type="checkbox" name="category" value="watch" data-label="Watches" class="col-start-1 row-start-1 cursor-pointer appearance-none rounded-sm border border-neutral-500 bg-white checked:border-zinc-950 checked:bg-zinc-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 disabled:cursor-not-allowed disabled:bg-neutral-100 dark:border-neutral-500 dark:bg-neutral-900 dark:checked:border-zinc-50 dark:checked:bg-zinc-50 dark:focus-visible:outline-zinc-50 dark:disabled:bg-neutral-800" />
                                            <svg class="pointer-events-none col-start-1 row-start-1 size-3.5 self-center justify-self-center stroke-white opacity-0 group-has-checked:opacity-100 dark:stroke-zinc-950" viewBox="0 0 14 14" fill="none" aria-hidden="true"><path d="M3 8L6 11L11 3.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                        </div>
                                        <label for="pf-side-category-watch" class="grow cursor-pointer text-neutral-950 dark:text-neutral-300">Watches</label>
                                        <span data-count="" class="text-xs text-neutral-600 tabular-nums dark:text-neutral-400">1</span>
                                    </li>
                                    <li class="flex items-center gap-3 text-sm has-[:disabled]:opacity-50">
                                        <div class="group grid size-4 shrink-0 grid-cols-1">
                                            <input id="pf-side-category-sun" type="checkbox" name="category" value="sun" data-label="Sunglasses" class="col-start-1 row-start-1 cursor-pointer appearance-none rounded-sm border border-neutral-500 bg-white checked:border-zinc-950 checked:bg-zinc-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 disabled:cursor-not-allowed disabled:bg-neutral-100 dark:border-neutral-500 dark:bg-neutral-900 dark:checked:border-zinc-50 dark:checked:bg-zinc-50 dark:focus-visible:outline-zinc-50 dark:disabled:bg-neutral-800" />
                                            <svg class="pointer-events-none col-start-1 row-start-1 size-3.5 self-center justify-self-center stroke-white opacity-0 group-has-checked:opacity-100 dark:stroke-zinc-950" viewBox="0 0 14 14" fill="none" aria-hidden="true"><path d="M3 8L6 11L11 3.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                        </div>
                                        <label for="pf-side-category-sun" class="grow cursor-pointer text-neutral-950 dark:text-neutral-300">Sunglasses</label>
                                        <span data-count="" class="text-xs text-neutral-600 tabular-nums dark:text-neutral-400">4</span>
                                    </li>
                                    <li class="flex items-center gap-3 text-sm has-[:disabled]:opacity-50">
                                        <div class="group grid size-4 shrink-0 grid-cols-1">
                                            <input id="pf-side-category-optical" type="checkbox" name="category" value="optical" data-label="Optical frames" class="col-start-1 row-start-1 cursor-pointer appearance-none rounded-sm border border-neutral-500 bg-white checked:border-zinc-950 checked:bg-zinc-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 disabled:cursor-not-allowed disabled:bg-neutral-100 dark:border-neutral-500 dark:bg-neutral-900 dark:checked:border-zinc-50 dark:checked:bg-zinc-50 dark:focus-visible:outline-zinc-50 dark:disabled:bg-neutral-800" />
                                            <svg class="pointer-events-none col-start-1 row-start-1 size-3.5 self-center justify-self-center stroke-white opacity-0 group-has-checked:opacity-100 dark:stroke-zinc-950" viewBox="0 0 14 14" fill="none" aria-hidden="true"><path d="M3 8L6 11L11 3.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                        </div>
                                        <label for="pf-side-category-optical" class="grow cursor-pointer text-neutral-950 dark:text-neutral-300">Optical frames</label>
                                        <span data-count="" class="text-xs text-neutral-600 tabular-nums dark:text-neutral-400">2</span>
                                    </li>
                                </ul>
                            </fieldset>
                        </div>
                        <div class="py-4 first:pt-3 lg:first:pt-0">
                            <h3 class="text-sm font-semibold text-neutral-950 dark:text-neutral-50"><button type="button" id="pf-side-brand-toggle" aria-expanded="true" aria-controls="pf-side-brand-group" class="group flex w-full cursor-pointer items-center justify-between gap-3 rounded-md py-1 text-left focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 dark:focus-visible:outline-zinc-50">Brand<svg class="size-4 shrink-0 text-neutral-600 transition-transform duration-150 group-aria-expanded:rotate-180 motion-reduce:transition-none dark:text-neutral-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6" /></svg></button></h3>
                            <fieldset id="pf-side-brand-group" class="mt-3">
                                <legend class="sr-only">Brand</legend>
                                <ul id="pf-side-brand-list" class="space-y-2.5">
                                    <li class="flex items-center gap-3 text-sm has-[:disabled]:opacity-50">
                                        <div class="group grid size-4 shrink-0 grid-cols-1">
                                            <input id="pf-side-brand-aurelle" type="checkbox" name="brand" value="aurelle" data-label="Aurelle" class="col-start-1 row-start-1 cursor-pointer appearance-none rounded-sm border border-neutral-500 bg-white checked:border-zinc-950 checked:bg-zinc-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 disabled:cursor-not-allowed disabled:bg-neutral-100 dark:border-neutral-500 dark:bg-neutral-900 dark:checked:border-zinc-50 dark:checked:bg-zinc-50 dark:focus-visible:outline-zinc-50 dark:disabled:bg-neutral-800" />
                                            <svg class="pointer-events-none col-start-1 row-start-1 size-3.5 self-center justify-self-center stroke-white opacity-0 group-has-checked:opacity-100 dark:stroke-zinc-950" viewBox="0 0 14 14" fill="none" aria-hidden="true"><path d="M3 8L6 11L11 3.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                        </div>
                                        <label for="pf-side-brand-aurelle" class="grow cursor-pointer text-neutral-950 dark:text-neutral-300">Aurelle</label>
                                        <span data-count="" class="text-xs text-neutral-600 tabular-nums dark:text-neutral-400">1</span>
                                    </li>
                                    <li class="flex items-center gap-3 text-sm has-[:disabled]:opacity-50">
                                        <div class="group grid size-4 shrink-0 grid-cols-1">
                                            <input id="pf-side-brand-dune" type="checkbox" name="brand" value="dune" data-label="Dune" class="col-start-1 row-start-1 cursor-pointer appearance-none rounded-sm border border-neutral-500 bg-white checked:border-zinc-950 checked:bg-zinc-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 disabled:cursor-not-allowed disabled:bg-neutral-100 dark:border-neutral-500 dark:bg-neutral-900 dark:checked:border-zinc-50 dark:checked:bg-zinc-50 dark:focus-visible:outline-zinc-50 dark:disabled:bg-neutral-800" />
                                            <svg class="pointer-events-none col-start-1 row-start-1 size-3.5 self-center justify-self-center stroke-white opacity-0 group-has-checked:opacity-100 dark:stroke-zinc-950" viewBox="0 0 14 14" fill="none" aria-hidden="true"><path d="M3 8L6 11L11 3.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                        </div>
                                        <label for="pf-side-brand-dune" class="grow cursor-pointer text-neutral-950 dark:text-neutral-300">Dune</label>
                                        <span data-count="" class="text-xs text-neutral-600 tabular-nums dark:text-neutral-400">1</span>
                                    </li>
                                    <li class="flex items-center gap-3 text-sm has-[:disabled]:opacity-50">
                                        <div class="group grid size-4 shrink-0 grid-cols-1">
                                            <input id="pf-side-brand-ellis" type="checkbox" name="brand" value="ellis" data-label="Ellis" class="col-start-1 row-start-1 cursor-pointer appearance-none rounded-sm border border-neutral-500 bg-white checked:border-zinc-950 checked:bg-zinc-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 disabled:cursor-not-allowed disabled:bg-neutral-100 dark:border-neutral-500 dark:bg-neutral-900 dark:checked:border-zinc-50 dark:checked:bg-zinc-50 dark:focus-visible:outline-zinc-50 dark:disabled:bg-neutral-800" />
                                            <svg class="pointer-events-none col-start-1 row-start-1 size-3.5 self-center justify-self-center stroke-white opacity-0 group-has-checked:opacity-100 dark:stroke-zinc-950" viewBox="0 0 14 14" fill="none" aria-hidden="true"><path d="M3 8L6 11L11 3.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                        </div>
                                        <label for="pf-side-brand-ellis" class="grow cursor-pointer text-neutral-950 dark:text-neutral-300">Ellis</label>
                                        <span data-count="" class="text-xs text-neutral-600 tabular-nums dark:text-neutral-400">2</span>
                                    </li>
                                    <li class="flex items-center gap-3 text-sm has-[:disabled]:opacity-50">
                                        <div class="group grid size-4 shrink-0 grid-cols-1">
                                            <input id="pf-side-brand-halcyon" type="checkbox" name="brand" value="halcyon" data-label="Halcyon" class="col-start-1 row-start-1 cursor-pointer appearance-none rounded-sm border border-neutral-500 bg-white checked:border-zinc-950 checked:bg-zinc-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 disabled:cursor-not-allowed disabled:bg-neutral-100 dark:border-neutral-500 dark:bg-neutral-900 dark:checked:border-zinc-50 dark:checked:bg-zinc-50 dark:focus-visible:outline-zinc-50 dark:disabled:bg-neutral-800" />
                                            <svg class="pointer-events-none col-start-1 row-start-1 size-3.5 self-center justify-self-center stroke-white opacity-0 group-has-checked:opacity-100 dark:stroke-zinc-950" viewBox="0 0 14 14" fill="none" aria-hidden="true"><path d="M3 8L6 11L11 3.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                        </div>
                                        <label for="pf-side-brand-halcyon" class="grow cursor-pointer text-neutral-950 dark:text-neutral-300">Halcyon</label>
                                        <span data-count="" class="text-xs text-neutral-600 tabular-nums dark:text-neutral-400">2</span>
                                    </li>
                                    <li class="flex items-center gap-3 text-sm has-[:disabled]:opacity-50">
                                        <div class="group grid size-4 shrink-0 grid-cols-1">
                                            <input id="pf-side-brand-kestrel" type="checkbox" name="brand" value="kestrel" data-label="Kestrel" class="col-start-1 row-start-1 cursor-pointer appearance-none rounded-sm border border-neutral-500 bg-white checked:border-zinc-950 checked:bg-zinc-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 disabled:cursor-not-allowed disabled:bg-neutral-100 dark:border-neutral-500 dark:bg-neutral-900 dark:checked:border-zinc-50 dark:checked:bg-zinc-50 dark:focus-visible:outline-zinc-50 dark:disabled:bg-neutral-800" />
                                            <svg class="pointer-events-none col-start-1 row-start-1 size-3.5 self-center justify-self-center stroke-white opacity-0 group-has-checked:opacity-100 dark:stroke-zinc-950" viewBox="0 0 14 14" fill="none" aria-hidden="true"><path d="M3 8L6 11L11 3.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                        </div>
                                        <label for="pf-side-brand-kestrel" class="grow cursor-pointer text-neutral-950 dark:text-neutral-300">Kestrel</label>
                                        <span data-count="" class="text-xs text-neutral-600 tabular-nums dark:text-neutral-400">2</span>
                                    </li>
                                    <li data-more="" hidden class="flex items-center gap-3 text-sm has-[:disabled]:opacity-50">
                                        <div class="group grid size-4 shrink-0 grid-cols-1">
                                            <input id="pf-side-brand-marlow" type="checkbox" name="brand" value="marlow" data-label="Marlow" class="col-start-1 row-start-1 cursor-pointer appearance-none rounded-sm border border-neutral-500 bg-white checked:border-zinc-950 checked:bg-zinc-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 disabled:cursor-not-allowed disabled:bg-neutral-100 dark:border-neutral-500 dark:bg-neutral-900 dark:checked:border-zinc-50 dark:checked:bg-zinc-50 dark:focus-visible:outline-zinc-50 dark:disabled:bg-neutral-800" />
                                            <svg class="pointer-events-none col-start-1 row-start-1 size-3.5 self-center justify-self-center stroke-white opacity-0 group-has-checked:opacity-100 dark:stroke-zinc-950" viewBox="0 0 14 14" fill="none" aria-hidden="true"><path d="M3 8L6 11L11 3.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                        </div>
                                        <label for="pf-side-brand-marlow" class="grow cursor-pointer text-neutral-950 dark:text-neutral-300">Marlow</label>
                                        <span data-count="" class="text-xs text-neutral-600 tabular-nums dark:text-neutral-400">2</span>
                                    </li>
                                    <li data-more="" hidden class="flex items-center gap-3 text-sm has-[:disabled]:opacity-50">
                                        <div class="group grid size-4 shrink-0 grid-cols-1">
                                            <input id="pf-side-brand-northwind" type="checkbox" name="brand" value="northwind" data-label="Northwind" class="col-start-1 row-start-1 cursor-pointer appearance-none rounded-sm border border-neutral-500 bg-white checked:border-zinc-950 checked:bg-zinc-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 disabled:cursor-not-allowed disabled:bg-neutral-100 dark:border-neutral-500 dark:bg-neutral-900 dark:checked:border-zinc-50 dark:checked:bg-zinc-50 dark:focus-visible:outline-zinc-50 dark:disabled:bg-neutral-800" />
                                            <svg class="pointer-events-none col-start-1 row-start-1 size-3.5 self-center justify-self-center stroke-white opacity-0 group-has-checked:opacity-100 dark:stroke-zinc-950" viewBox="0 0 14 14" fill="none" aria-hidden="true"><path d="M3 8L6 11L11 3.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                        </div>
                                        <label for="pf-side-brand-northwind" class="grow cursor-pointer text-neutral-950 dark:text-neutral-300">Northwind</label>
                                        <span data-count="" class="text-xs text-neutral-600 tabular-nums dark:text-neutral-400">1</span>
                                    </li>
                                    <li data-more="" hidden class="flex items-center gap-3 text-sm has-[:disabled]:opacity-50">
                                        <div class="group grid size-4 shrink-0 grid-cols-1">
                                            <input id="pf-side-brand-riva" type="checkbox" name="brand" value="riva" data-label="Riva" class="col-start-1 row-start-1 cursor-pointer appearance-none rounded-sm border border-neutral-500 bg-white checked:border-zinc-950 checked:bg-zinc-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 disabled:cursor-not-allowed disabled:bg-neutral-100 dark:border-neutral-500 dark:bg-neutral-900 dark:checked:border-zinc-50 dark:checked:bg-zinc-50 dark:focus-visible:outline-zinc-50 dark:disabled:bg-neutral-800" />
                                            <svg class="pointer-events-none col-start-1 row-start-1 size-3.5 self-center justify-self-center stroke-white opacity-0 group-has-checked:opacity-100 dark:stroke-zinc-950" viewBox="0 0 14 14" fill="none" aria-hidden="true"><path d="M3 8L6 11L11 3.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                        </div>
                                        <label for="pf-side-brand-riva" class="grow cursor-pointer text-neutral-950 dark:text-neutral-300">Riva</label>
                                        <span data-count="" class="text-xs text-neutral-600 tabular-nums dark:text-neutral-400">1</span>
                                    </li>
                                </ul>
                                <button type="button" id="pf-side-more" aria-expanded="false" aria-controls="pf-side-brand-list" class="group mt-3 inline-flex cursor-pointer items-center gap-1 rounded-sm text-[13px] font-medium text-neutral-950 underline decoration-neutral-950/30 underline-offset-4 transition-colors duration-150 hover:decoration-current focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 dark:text-neutral-50 dark:decoration-neutral-50/30 dark:focus-visible:outline-zinc-50"><svg class="size-3.5 shrink-0 group-aria-expanded:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14" /><path d="M12 5v14" /></svg><svg class="hidden size-3.5 shrink-0 group-aria-expanded:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14" /></svg><span id="pf-side-more-label">Show 3 more</span></button>
                            </fieldset>
                        </div>
                        <div class="py-4 first:pt-3 lg:first:pt-0">
                            <h3 class="text-sm font-semibold text-neutral-950 dark:text-neutral-50"><button type="button" id="pf-side-colour-toggle" aria-expanded="true" aria-controls="pf-side-colour-group" class="group flex w-full cursor-pointer items-center justify-between gap-3 rounded-md py-1 text-left focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 dark:focus-visible:outline-zinc-50">Colour<svg class="size-4 shrink-0 text-neutral-600 transition-transform duration-150 group-aria-expanded:rotate-180 motion-reduce:transition-none dark:text-neutral-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6" /></svg></button></h3>
                            <fieldset id="pf-side-colour-group" class="mt-3">
                                <legend class="sr-only">Colour</legend>
                                <ul class="space-y-2.5">
                                    <li class="flex items-center gap-3 text-sm has-[:disabled]:opacity-50">
                                        <input id="pf-side-colour-black" type="checkbox" name="colour" value="black" data-label="Black" class="size-5 shrink-0 cursor-pointer appearance-none rounded-full bg-[#1d1d1f] ring-1 ring-black/10 ring-inset checked:ring-2 checked:ring-neutral-950 checked:ring-offset-2 checked:ring-offset-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 disabled:cursor-not-allowed dark:ring-white/20 dark:checked:ring-neutral-50 dark:checked:ring-offset-neutral-900 dark:focus-visible:outline-zinc-50" />
                                        <label for="pf-side-colour-black" class="grow cursor-pointer text-neutral-950 dark:text-neutral-300">Black</label>
                                        <span data-count="" class="text-xs text-neutral-600 tabular-nums dark:text-neutral-400">7</span>
                                    </li>
                                    <li class="flex items-center gap-3 text-sm has-[:disabled]:opacity-50">
                                        <input id="pf-side-colour-silver" type="checkbox" name="colour" value="silver" data-label="Silver" class="size-5 shrink-0 cursor-pointer appearance-none rounded-full bg-[#c8cacc] ring-1 ring-black/10 ring-inset checked:ring-2 checked:ring-neutral-950 checked:ring-offset-2 checked:ring-offset-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 disabled:cursor-not-allowed dark:ring-white/20 dark:checked:ring-neutral-50 dark:checked:ring-offset-neutral-900 dark:focus-visible:outline-zinc-50" />
                                        <label for="pf-side-colour-silver" class="grow cursor-pointer text-neutral-950 dark:text-neutral-300">Silver</label>
                                        <span data-count="" class="text-xs text-neutral-600 tabular-nums dark:text-neutral-400">1</span>
                                    </li>
                                    <li class="flex items-center gap-3 text-sm has-[:disabled]:opacity-50">
                                        <input id="pf-side-colour-gold" type="checkbox" name="colour" value="gold" data-label="Gold" class="size-5 shrink-0 cursor-pointer appearance-none rounded-full bg-[#c9a24a] ring-1 ring-black/10 ring-inset checked:ring-2 checked:ring-neutral-950 checked:ring-offset-2 checked:ring-offset-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 disabled:cursor-not-allowed dark:ring-white/20 dark:checked:ring-neutral-50 dark:checked:ring-offset-neutral-900 dark:focus-visible:outline-zinc-50" />
                                        <label for="pf-side-colour-gold" class="grow cursor-pointer text-neutral-950 dark:text-neutral-300">Gold</label>
                                        <span data-count="" class="text-xs text-neutral-600 tabular-nums dark:text-neutral-400">1</span>
                                    </li>
                                    <li class="flex items-center gap-3 text-sm has-[:disabled]:opacity-50">
                                        <input id="pf-side-colour-rose" type="checkbox" name="colour" value="rose" data-label="Rose gold" class="size-5 shrink-0 cursor-pointer appearance-none rounded-full bg-[#e3b3a8] ring-1 ring-black/10 ring-inset checked:ring-2 checked:ring-neutral-950 checked:ring-offset-2 checked:ring-offset-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 disabled:cursor-not-allowed dark:ring-white/20 dark:checked:ring-neutral-50 dark:checked:ring-offset-neutral-900 dark:focus-visible:outline-zinc-50" />
                                        <label for="pf-side-colour-rose" class="grow cursor-pointer text-neutral-950 dark:text-neutral-300">Rose gold</label>
                                        <span data-count="" class="text-xs text-neutral-600 tabular-nums dark:text-neutral-400">1</span>
                                    </li>
                                    <li class="flex items-center gap-3 text-sm has-[:disabled]:opacity-50">
                                        <input id="pf-side-colour-tortoise" type="checkbox" name="colour" value="tortoise" data-label="Tortoise" class="size-5 shrink-0 cursor-pointer appearance-none rounded-full bg-[#8a5a2b] ring-1 ring-black/10 ring-inset checked:ring-2 checked:ring-neutral-950 checked:ring-offset-2 checked:ring-offset-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 disabled:cursor-not-allowed dark:ring-white/20 dark:checked:ring-neutral-50 dark:checked:ring-offset-neutral-900 dark:focus-visible:outline-zinc-50" />
                                        <label for="pf-side-colour-tortoise" class="grow cursor-pointer text-neutral-950 dark:text-neutral-300">Tortoise</label>
                                        <span data-count="" class="text-xs text-neutral-600 tabular-nums dark:text-neutral-400">1</span>
                                    </li>
                                    <li class="flex items-center gap-3 text-sm has-[:disabled]:opacity-50">
                                        <input id="pf-side-colour-grey" type="checkbox" name="colour" value="grey" data-label="Grey" class="size-5 shrink-0 cursor-pointer appearance-none rounded-full bg-[#8e8e8a] ring-1 ring-black/10 ring-inset checked:ring-2 checked:ring-neutral-950 checked:ring-offset-2 checked:ring-offset-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 disabled:cursor-not-allowed dark:ring-white/20 dark:checked:ring-neutral-50 dark:checked:ring-offset-neutral-900 dark:focus-visible:outline-zinc-50" />
                                        <label for="pf-side-colour-grey" class="grow cursor-pointer text-neutral-950 dark:text-neutral-300">Grey</label>
                                        <span data-count="" class="text-xs text-neutral-600 tabular-nums dark:text-neutral-400">1</span>
                                    </li>
                                </ul>
                            </fieldset>
                        </div>
                        <div class="py-4 first:pt-3 lg:first:pt-0">
                            <h3 class="text-sm font-semibold text-neutral-950 dark:text-neutral-50"><button type="button" id="pf-side-price-toggle" aria-expanded="true" aria-controls="pf-side-price-group" class="group flex w-full cursor-pointer items-center justify-between gap-3 rounded-md py-1 text-left focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 dark:focus-visible:outline-zinc-50">Price<svg class="size-4 shrink-0 text-neutral-600 transition-transform duration-150 group-aria-expanded:rotate-180 motion-reduce:transition-none dark:text-neutral-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6" /></svg></button></h3>
                            <fieldset id="pf-side-price-group" class="mt-3">
                                <legend class="sr-only">Price</legend>
                                <ul class="space-y-2.5">
                                    <li class="flex items-center gap-3 text-sm has-[:disabled]:opacity-50">
                                        <div class="group grid size-4 shrink-0 grid-cols-1">
                                            <input id="pf-side-price-under-150" type="checkbox" name="price" value="under-150" data-label="Under $150" class="col-start-1 row-start-1 cursor-pointer appearance-none rounded-sm border border-neutral-500 bg-white checked:border-zinc-950 checked:bg-zinc-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 disabled:cursor-not-allowed disabled:bg-neutral-100 dark:border-neutral-500 dark:bg-neutral-900 dark:checked:border-zinc-50 dark:checked:bg-zinc-50 dark:focus-visible:outline-zinc-50 dark:disabled:bg-neutral-800" />
                                            <svg class="pointer-events-none col-start-1 row-start-1 size-3.5 self-center justify-self-center stroke-white opacity-0 group-has-checked:opacity-100 dark:stroke-zinc-950" viewBox="0 0 14 14" fill="none" aria-hidden="true"><path d="M3 8L6 11L11 3.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                        </div>
                                        <label for="pf-side-price-under-150" class="grow cursor-pointer text-neutral-950 dark:text-neutral-300">Under $150</label>
                                        <span data-count="" class="text-xs text-neutral-600 tabular-nums dark:text-neutral-400">4</span>
                                    </li>
                                    <li class="flex items-center gap-3 text-sm has-[:disabled]:opacity-50">
                                        <div class="group grid size-4 shrink-0 grid-cols-1">
                                            <input id="pf-side-price-150-300" type="checkbox" name="price" value="150-300" data-label="$150 to $300" class="col-start-1 row-start-1 cursor-pointer appearance-none rounded-sm border border-neutral-500 bg-white checked:border-zinc-950 checked:bg-zinc-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 disabled:cursor-not-allowed disabled:bg-neutral-100 dark:border-neutral-500 dark:bg-neutral-900 dark:checked:border-zinc-50 dark:checked:bg-zinc-50 dark:focus-visible:outline-zinc-50 dark:disabled:bg-neutral-800" />
                                            <svg class="pointer-events-none col-start-1 row-start-1 size-3.5 self-center justify-self-center stroke-white opacity-0 group-has-checked:opacity-100 dark:stroke-zinc-950" viewBox="0 0 14 14" fill="none" aria-hidden="true"><path d="M3 8L6 11L11 3.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                        </div>
                                        <label for="pf-side-price-150-300" class="grow cursor-pointer text-neutral-950 dark:text-neutral-300">$150 to $300</label>
                                        <span data-count="" class="text-xs text-neutral-600 tabular-nums dark:text-neutral-400">5</span>
                                    </li>
                                    <li class="flex items-center gap-3 text-sm has-[:disabled]:opacity-50">
                                        <div class="group grid size-4 shrink-0 grid-cols-1">
                                            <input id="pf-side-price-300-500" type="checkbox" name="price" value="300-500" data-label="$300 to $500" class="col-start-1 row-start-1 cursor-pointer appearance-none rounded-sm border border-neutral-500 bg-white checked:border-zinc-950 checked:bg-zinc-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 disabled:cursor-not-allowed disabled:bg-neutral-100 dark:border-neutral-500 dark:bg-neutral-900 dark:checked:border-zinc-50 dark:checked:bg-zinc-50 dark:focus-visible:outline-zinc-50 dark:disabled:bg-neutral-800" />
                                            <svg class="pointer-events-none col-start-1 row-start-1 size-3.5 self-center justify-self-center stroke-white opacity-0 group-has-checked:opacity-100 dark:stroke-zinc-950" viewBox="0 0 14 14" fill="none" aria-hidden="true"><path d="M3 8L6 11L11 3.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                        </div>
                                        <label for="pf-side-price-300-500" class="grow cursor-pointer text-neutral-950 dark:text-neutral-300">$300 to $500</label>
                                        <span data-count="" class="text-xs text-neutral-600 tabular-nums dark:text-neutral-400">2</span>
                                    </li>
                                    <li class="flex items-center gap-3 text-sm has-[:disabled]:opacity-50">
                                        <div class="group grid size-4 shrink-0 grid-cols-1">
                                            <input id="pf-side-price-over-500" type="checkbox" name="price" value="over-500" data-label="$500 and over" class="col-start-1 row-start-1 cursor-pointer appearance-none rounded-sm border border-neutral-500 bg-white checked:border-zinc-950 checked:bg-zinc-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 disabled:cursor-not-allowed disabled:bg-neutral-100 dark:border-neutral-500 dark:bg-neutral-900 dark:checked:border-zinc-50 dark:checked:bg-zinc-50 dark:focus-visible:outline-zinc-50 dark:disabled:bg-neutral-800" />
                                            <svg class="pointer-events-none col-start-1 row-start-1 size-3.5 self-center justify-self-center stroke-white opacity-0 group-has-checked:opacity-100 dark:stroke-zinc-950" viewBox="0 0 14 14" fill="none" aria-hidden="true"><path d="M3 8L6 11L11 3.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                        </div>
                                        <label for="pf-side-price-over-500" class="grow cursor-pointer text-neutral-950 dark:text-neutral-300">$500 and over</label>
                                        <span data-count="" class="text-xs text-neutral-600 tabular-nums dark:text-neutral-400">1</span>
                                    </li>
                                </ul>
                            </fieldset>
                        </div>
                        <div class="py-4 first:pt-3 lg:first:pt-0">
                            <h3 class="text-sm font-semibold text-neutral-950 dark:text-neutral-50"><button type="button" id="pf-side-rating-toggle" aria-expanded="true" aria-controls="pf-side-rating-group" class="group flex w-full cursor-pointer items-center justify-between gap-3 rounded-md py-1 text-left focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 dark:focus-visible:outline-zinc-50">Customer rating<svg class="size-4 shrink-0 text-neutral-600 transition-transform duration-150 group-aria-expanded:rotate-180 motion-reduce:transition-none dark:text-neutral-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6" /></svg></button></h3>
                            <fieldset id="pf-side-rating-group" class="mt-3">
                                <legend class="sr-only">Customer rating</legend>
                                <ul class="space-y-2.5">
                                    <li class="flex items-center gap-3 text-sm has-[:disabled]:opacity-50">
                                        <input id="pf-side-rating-0" type="radio" name="rating" value="0" data-label="Any rating" checked class="size-4 shrink-0 cursor-pointer appearance-none rounded-full border border-neutral-500 bg-white checked:border-[5px] checked:border-zinc-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 disabled:cursor-not-allowed disabled:bg-neutral-100 dark:border-neutral-500 dark:bg-neutral-900 dark:checked:border-zinc-50 dark:checked:bg-neutral-900 dark:focus-visible:outline-zinc-50 dark:disabled:bg-neutral-800" />
                                        <label for="pf-side-rating-0" class="grow cursor-pointer text-neutral-950 dark:text-neutral-300">Any rating</label>
                                        <span data-count="" class="text-xs text-neutral-600 tabular-nums dark:text-neutral-400">12</span>
                                    </li>
                                    <li class="flex items-center gap-3 text-sm has-[:disabled]:opacity-50">
                                        <input id="pf-side-rating-45" type="radio" name="rating" value="4.5" data-label="4.5 and up" class="size-4 shrink-0 cursor-pointer appearance-none rounded-full border border-neutral-500 bg-white checked:border-[5px] checked:border-zinc-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 disabled:cursor-not-allowed disabled:bg-neutral-100 dark:border-neutral-500 dark:bg-neutral-900 dark:checked:border-zinc-50 dark:checked:bg-neutral-900 dark:focus-visible:outline-zinc-50 dark:disabled:bg-neutral-800" />
                                        <label for="pf-side-rating-45" class="grow cursor-pointer text-neutral-950 dark:text-neutral-300"><span class="inline-flex items-center gap-1"><svg class="size-3.5 shrink-0 fill-[#ffc107] text-[#ffc107]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z" /></svg>4.5 and up</span></label>
                                        <span data-count="" class="text-xs text-neutral-600 tabular-nums dark:text-neutral-400">8</span>
                                    </li>
                                    <li class="flex items-center gap-3 text-sm has-[:disabled]:opacity-50">
                                        <input id="pf-side-rating-4" type="radio" name="rating" value="4" data-label="4 and up" class="size-4 shrink-0 cursor-pointer appearance-none rounded-full border border-neutral-500 bg-white checked:border-[5px] checked:border-zinc-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 disabled:cursor-not-allowed disabled:bg-neutral-100 dark:border-neutral-500 dark:bg-neutral-900 dark:checked:border-zinc-50 dark:checked:bg-neutral-900 dark:focus-visible:outline-zinc-50 dark:disabled:bg-neutral-800" />
                                        <label for="pf-side-rating-4" class="grow cursor-pointer text-neutral-950 dark:text-neutral-300"><span class="inline-flex items-center gap-1"><svg class="size-3.5 shrink-0 fill-[#ffc107] text-[#ffc107]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z" /></svg>4 and up</span></label>
                                        <span data-count="" class="text-xs text-neutral-600 tabular-nums dark:text-neutral-400">11</span>
                                    </li>
                                </ul>
                            </fieldset>
                        </div>
                        <div class="py-4 first:pt-3 lg:first:pt-0">
                            <h3 class="text-sm font-semibold text-neutral-950 dark:text-neutral-50"><button type="button" id="pf-side-availability-toggle" aria-expanded="true" aria-controls="pf-side-availability-group" class="group flex w-full cursor-pointer items-center justify-between gap-3 rounded-md py-1 text-left focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 dark:focus-visible:outline-zinc-50">Availability<svg class="size-4 shrink-0 text-neutral-600 transition-transform duration-150 group-aria-expanded:rotate-180 motion-reduce:transition-none dark:text-neutral-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6" /></svg></button></h3>
                            <fieldset id="pf-side-availability-group" class="mt-3">
                                <legend class="sr-only">Availability</legend>
                                <ul class="space-y-2.5">
                                    <li class="flex items-center gap-3 text-sm has-[:disabled]:opacity-50">
                                        <div class="group grid size-4 shrink-0 grid-cols-1">
                                            <input id="pf-side-availability-stock" type="checkbox" name="availability" value="stock" data-label="In stock" class="col-start-1 row-start-1 cursor-pointer appearance-none rounded-sm border border-neutral-500 bg-white checked:border-zinc-950 checked:bg-zinc-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 disabled:cursor-not-allowed disabled:bg-neutral-100 dark:border-neutral-500 dark:bg-neutral-900 dark:checked:border-zinc-50 dark:checked:bg-zinc-50 dark:focus-visible:outline-zinc-50 dark:disabled:bg-neutral-800" />
                                            <svg class="pointer-events-none col-start-1 row-start-1 size-3.5 self-center justify-self-center stroke-white opacity-0 group-has-checked:opacity-100 dark:stroke-zinc-950" viewBox="0 0 14 14" fill="none" aria-hidden="true"><path d="M3 8L6 11L11 3.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                        </div>
                                        <label for="pf-side-availability-stock" class="grow cursor-pointer text-neutral-950 dark:text-neutral-300">In stock</label>
                                        <span data-count="" class="text-xs text-neutral-600 tabular-nums dark:text-neutral-400">11</span>
                                    </li>
                                    <li class="flex items-center gap-3 text-sm has-[:disabled]:opacity-50">
                                        <div class="group grid size-4 shrink-0 grid-cols-1">
                                            <input id="pf-side-availability-sale" type="checkbox" name="availability" value="sale" data-label="On sale" class="col-start-1 row-start-1 cursor-pointer appearance-none rounded-sm border border-neutral-500 bg-white checked:border-zinc-950 checked:bg-zinc-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 disabled:cursor-not-allowed disabled:bg-neutral-100 dark:border-neutral-500 dark:bg-neutral-900 dark:checked:border-zinc-50 dark:checked:bg-zinc-50 dark:focus-visible:outline-zinc-50 dark:disabled:bg-neutral-800" />
                                            <svg class="pointer-events-none col-start-1 row-start-1 size-3.5 self-center justify-self-center stroke-white opacity-0 group-has-checked:opacity-100 dark:stroke-zinc-950" viewBox="0 0 14 14" fill="none" aria-hidden="true"><path d="M3 8L6 11L11 3.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                        </div>
                                        <label for="pf-side-availability-sale" class="grow cursor-pointer text-neutral-950 dark:text-neutral-300">On sale</label>
                                        <span data-count="" class="text-xs text-neutral-600 tabular-nums dark:text-neutral-400">2</span>
                                    </li>
                                </ul>
                            </fieldset>
                        </div>
                    </form>
                    <div class="grid shrink-0 grid-cols-2 gap-3 border-t border-neutral-200 p-4 pb-[max(1rem,env(safe-area-inset-bottom))] lg:hidden dark:border-neutral-800">
                        <button type="button" id="pf-side-reset" class="inline-flex h-10 cursor-pointer items-center justify-center gap-2 rounded-lg bg-neutral-100 px-4 text-sm font-medium whitespace-nowrap text-neutral-950 transition-colors duration-150 hover:bg-neutral-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 active:translate-y-px disabled:cursor-not-allowed disabled:opacity-50 dark:bg-neutral-800 dark:text-neutral-50 dark:hover:bg-neutral-700 dark:focus-visible:outline-zinc-50">Clear all</button>
                        <button type="button" id="pf-side-done" class="group inline-flex h-10 w-full cursor-pointer items-center justify-center gap-2 rounded-lg bg-zinc-950 px-4 text-sm font-medium whitespace-nowrap text-white shadow-xs transition-colors duration-150 hover:bg-zinc-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 active:translate-y-px disabled:cursor-not-allowed disabled:opacity-60 dark:bg-zinc-50 dark:text-zinc-950 dark:hover:bg-zinc-200 dark:focus-visible:outline-zinc-50"><span id="pf-side-done-label">Show <span id="pf-side-done-num" class="tabular-nums">12</span> products</span></button>
                    </div>
                </div>
                <div class="min-w-0 flex-1">
                    <ul id="pf-side-grid" aria-label="Products" class="grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-3 sm:gap-x-6 sm:gap-y-10 xl:grid-cols-4">
                        <li data-product="heritage-40" data-category="watch" data-brand="aurelle" data-colour="gold" data-price="over-500" data-amount="1290" data-rating="4.8" data-availability="stock" data-order="0" class="group relative rounded-xl has-[a:focus-visible]:outline-2 has-[a:focus-visible]:outline-offset-4 has-[a:focus-visible]:outline-zinc-950 dark:has-[a:focus-visible]:outline-zinc-50">
                            <div class="relative aspect-square overflow-hidden rounded-xl bg-neutral-100 dark:bg-neutral-800">
                                <img src="https://readymadeui.com/images/watch1.webp" alt="Gold automatic watch with a brown dial and a fluted bezel" class="size-full object-contain p-5 transition-transform duration-300 ease-out motion-safe:group-hover:scale-105 motion-reduce:transition-none sm:p-6" />
                            </div>
                            <div class="mt-3">
                                <h3 class="text-sm font-medium text-neutral-950 dark:text-neutral-50"><a href="#" class="after:absolute after:inset-0 focus-visible:outline-hidden">Heritage 40</a></h3>
                                <p class="mt-0.5 text-sm text-neutral-600 dark:text-neutral-400">Aurelle · gold</p>
                                <p class="mt-1.5 text-sm font-medium text-neutral-950 tabular-nums dark:text-neutral-50">$1,290</p>
                                <p class="mt-1.5 flex items-center gap-1 text-xs text-neutral-600 dark:text-neutral-400"><svg class="size-3.5 shrink-0 fill-[#ffc107] text-[#ffc107]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z" /></svg><span aria-hidden="true"><span class="font-medium text-neutral-950 dark:text-neutral-50">4.8</span> (64)</span><span class="sr-only">4.8 out of 5, 64 reviews</span></p>
                            </div>
                        </li>
                        <li data-product="pulse-41" data-category="smart" data-brand="halcyon" data-colour="rose" data-price="300-500" data-amount="329" data-rating="4.6" data-availability="stock" data-order="1" class="group relative rounded-xl has-[a:focus-visible]:outline-2 has-[a:focus-visible]:outline-offset-4 has-[a:focus-visible]:outline-zinc-950 dark:has-[a:focus-visible]:outline-zinc-50">
                            <div class="relative aspect-square overflow-hidden rounded-xl bg-neutral-100 dark:bg-neutral-800">
                                <img src="https://readymadeui.com/images/watch2.webp" alt="Smartwatch with a rose gold case and a blush pink sport band" class="size-full object-contain p-5 transition-transform duration-300 ease-out motion-safe:group-hover:scale-105 motion-reduce:transition-none sm:p-6" />
                            </div>
                            <div class="mt-3">
                                <h3 class="text-sm font-medium text-neutral-950 dark:text-neutral-50"><a href="#" class="after:absolute after:inset-0 focus-visible:outline-hidden">Pulse 41</a></h3>
                                <p class="mt-0.5 text-sm text-neutral-600 dark:text-neutral-400">Halcyon · rose gold</p>
                                <p class="mt-1.5 text-sm font-medium text-neutral-950 tabular-nums dark:text-neutral-50">$329</p>
                                <p class="mt-1.5 flex items-center gap-1 text-xs text-neutral-600 dark:text-neutral-400"><svg class="size-3.5 shrink-0 fill-[#ffc107] text-[#ffc107]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z" /></svg><span aria-hidden="true"><span class="font-medium text-neutral-950 dark:text-neutral-50">4.6</span> (812)</span><span class="sr-only">4.6 out of 5, 812 reviews</span></p>
                            </div>
                        </li>
                        <li data-product="air-44" data-category="smart" data-brand="halcyon" data-colour="silver" data-price="150-300" data-amount="279" data-rating="4.5" data-availability="stock" data-order="2" class="group relative rounded-xl has-[a:focus-visible]:outline-2 has-[a:focus-visible]:outline-offset-4 has-[a:focus-visible]:outline-zinc-950 dark:has-[a:focus-visible]:outline-zinc-50">
                            <div class="relative aspect-square overflow-hidden rounded-xl bg-neutral-100 dark:bg-neutral-800">
                                <img src="https://readymadeui.com/images/watch5.webp" alt="Smartwatch with a silver case, an analogue face and a white band" class="size-full object-contain p-5 transition-transform duration-300 ease-out motion-safe:group-hover:scale-105 motion-reduce:transition-none sm:p-6" />
                            </div>
                            <div class="mt-3">
                                <h3 class="text-sm font-medium text-neutral-950 dark:text-neutral-50"><a href="#" class="after:absolute after:inset-0 focus-visible:outline-hidden">Air 44</a></h3>
                                <p class="mt-0.5 text-sm text-neutral-600 dark:text-neutral-400">Halcyon · silver</p>
                                <p class="mt-1.5 text-sm font-medium text-neutral-950 tabular-nums dark:text-neutral-50">$279</p>
                                <p class="mt-1.5 flex items-center gap-1 text-xs text-neutral-600 dark:text-neutral-400"><svg class="size-3.5 shrink-0 fill-[#ffc107] text-[#ffc107]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z" /></svg><span aria-hidden="true"><span class="font-medium text-neutral-950 dark:text-neutral-50">4.5</span> (406)</span><span class="sr-only">4.5 out of 5, 406 reviews</span></p>
                            </div>
                        </li>
                        <li data-product="core-45" data-category="smart" data-brand="northwind" data-colour="black" data-price="150-300" data-amount="249" data-rating="4.4" data-availability="stock" data-order="3" class="group relative rounded-xl has-[a:focus-visible]:outline-2 has-[a:focus-visible]:outline-offset-4 has-[a:focus-visible]:outline-zinc-950 dark:has-[a:focus-visible]:outline-zinc-50">
                            <div class="relative aspect-square overflow-hidden rounded-xl bg-neutral-100 dark:bg-neutral-800">
                                <img src="https://readymadeui.com/images/watch6.webp" alt="Smartwatch with a black case and a black sport band, screen off" class="size-full object-contain p-5 transition-transform duration-300 ease-out motion-safe:group-hover:scale-105 motion-reduce:transition-none sm:p-6" />
                            </div>
                            <div class="mt-3">
                                <h3 class="text-sm font-medium text-neutral-950 dark:text-neutral-50"><a href="#" class="after:absolute after:inset-0 focus-visible:outline-hidden">Core 45</a></h3>
                                <p class="mt-0.5 text-sm text-neutral-600 dark:text-neutral-400">Northwind · midnight</p>
                                <p class="mt-1.5 text-sm font-medium text-neutral-950 tabular-nums dark:text-neutral-50">$249</p>
                                <p class="mt-1.5 flex items-center gap-1 text-xs text-neutral-600 dark:text-neutral-400"><svg class="size-3.5 shrink-0 fill-[#ffc107] text-[#ffc107]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z" /></svg><span aria-hidden="true"><span class="font-medium text-neutral-950 dark:text-neutral-50">4.4</span> (1,032)</span><span class="sr-only">4.4 out of 5, 1,032 reviews</span></p>
                            </div>
                        </li>
                        <li data-product="trail-pro" data-category="smart" data-brand="kestrel" data-colour="black" data-price="300-500" data-amount="399" data-rating="4.7" data-availability="stock" data-order="4" class="group relative rounded-xl has-[a:focus-visible]:outline-2 has-[a:focus-visible]:outline-offset-4 has-[a:focus-visible]:outline-zinc-950 dark:has-[a:focus-visible]:outline-zinc-50">
                            <div class="relative aspect-square overflow-hidden rounded-xl bg-neutral-100 dark:bg-neutral-800">
                                <img src="https://readymadeui.com/images/watch7.webp" alt="Rugged black smartwatch showing 10:08 and fitness rings" class="size-full object-contain p-5 transition-transform duration-300 ease-out motion-safe:group-hover:scale-105 motion-reduce:transition-none sm:p-6" />
                                <span class="absolute top-2 left-2 rounded-full bg-white px-2 py-0.5 text-xs font-medium whitespace-nowrap text-neutral-950 shadow-xs sm:top-3 sm:left-3 dark:bg-neutral-900 dark:text-neutral-50">New</span>
                            </div>
                            <div class="mt-3">
                                <h3 class="text-sm font-medium text-neutral-950 dark:text-neutral-50"><a href="#" class="after:absolute after:inset-0 focus-visible:outline-hidden">Trail Pro</a></h3>
                                <p class="mt-0.5 text-sm text-neutral-600 dark:text-neutral-400">Kestrel · black</p>
                                <p class="mt-1.5 text-sm font-medium text-neutral-950 tabular-nums dark:text-neutral-50">$399</p>
                                <p class="mt-1.5 flex items-center gap-1 text-xs text-neutral-600 dark:text-neutral-400"><svg class="size-3.5 shrink-0 fill-[#ffc107] text-[#ffc107]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z" /></svg><span aria-hidden="true"><span class="font-medium text-neutral-950 dark:text-neutral-50">4.7</span> (288)</span><span class="sr-only">4.7 out of 5, 288 reviews</span></p>
                            </div>
                        </li>
                        <li data-product="active-2" data-category="smart" data-brand="kestrel" data-colour="black" data-price="150-300" data-amount="189" data-rating="4.3" data-availability="stock sale" data-order="5" class="group relative rounded-xl has-[a:focus-visible]:outline-2 has-[a:focus-visible]:outline-offset-4 has-[a:focus-visible]:outline-zinc-950 dark:has-[a:focus-visible]:outline-zinc-50">
                            <div class="relative aspect-square overflow-hidden rounded-xl bg-neutral-100 dark:bg-neutral-800">
                                <img src="https://readymadeui.com/images/watch8.webp" alt="Black smartwatch with a square screen showing 10:08 over a sunset" class="size-full object-contain p-5 transition-transform duration-300 ease-out motion-safe:group-hover:scale-105 motion-reduce:transition-none sm:p-6" />
                                <span class="absolute top-2 left-2 rounded-full bg-red-600 px-2 py-0.5 text-xs font-medium whitespace-nowrap text-white tabular-nums sm:top-3 sm:left-3">−17%<span class="sr-only"> off</span></span>
                            </div>
                            <div class="mt-3">
                                <h3 class="text-sm font-medium text-neutral-950 dark:text-neutral-50"><a href="#" class="after:absolute after:inset-0 focus-visible:outline-hidden">Active 2</a></h3>
                                <p class="mt-0.5 text-sm text-neutral-600 dark:text-neutral-400">Kestrel · black</p>
                                <p class="mt-1.5 text-sm tabular-nums"><span class="sr-only">Sale price </span><span class="font-medium text-red-700 dark:text-red-400">$189</span> <span class="text-neutral-600 line-through dark:text-neutral-400"><span class="sr-only">Was </span>$229</span></p>
                                <p class="mt-1.5 flex items-center gap-1 text-xs text-neutral-600 dark:text-neutral-400"><svg class="size-3.5 shrink-0 fill-[#ffc107] text-[#ffc107]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z" /></svg><span aria-hidden="true"><span class="font-medium text-neutral-950 dark:text-neutral-50">4.3</span> (954)</span><span class="sr-only">4.3 out of 5, 954 reviews</span></p>
                            </div>
                        </li>
                        <li data-product="marlow-round" data-category="sun" data-brand="marlow" data-colour="tortoise" data-price="under-150" data-amount="124" data-rating="4.7" data-availability="stock sale" data-order="6" class="group relative rounded-xl has-[a:focus-visible]:outline-2 has-[a:focus-visible]:outline-offset-4 has-[a:focus-visible]:outline-zinc-950 dark:has-[a:focus-visible]:outline-zinc-50">
                            <div class="relative aspect-square overflow-hidden rounded-xl bg-neutral-100 dark:bg-neutral-800">
                                <img src="https://readymadeui.com/images/sunglass1.webp" alt="Round sunglasses with a tortoiseshell frame and brown lenses" class="size-full object-contain p-5 transition-transform duration-300 ease-out motion-safe:group-hover:scale-105 motion-reduce:transition-none sm:p-6" />
                                <span class="absolute top-2 left-2 rounded-full bg-red-600 px-2 py-0.5 text-xs font-medium whitespace-nowrap text-white tabular-nums sm:top-3 sm:left-3">−14%<span class="sr-only"> off</span></span>
                            </div>
                            <div class="mt-3">
                                <h3 class="text-sm font-medium text-neutral-950 dark:text-neutral-50"><a href="#" class="after:absolute after:inset-0 focus-visible:outline-hidden">Marlow Round</a></h3>
                                <p class="mt-0.5 text-sm text-neutral-600 dark:text-neutral-400">Marlow · tortoise</p>
                                <p class="mt-1.5 text-sm tabular-nums"><span class="sr-only">Sale price </span><span class="font-medium text-red-700 dark:text-red-400">$124</span> <span class="text-neutral-600 line-through dark:text-neutral-400"><span class="sr-only">Was </span>$145</span></p>
                                <p class="mt-1.5 flex items-center gap-1 text-xs text-neutral-600 dark:text-neutral-400"><svg class="size-3.5 shrink-0 fill-[#ffc107] text-[#ffc107]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z" /></svg><span aria-hidden="true"><span class="font-medium text-neutral-950 dark:text-neutral-50">4.7</span> (402)</span><span class="sr-only">4.7 out of 5, 402 reviews</span></p>
                            </div>
                        </li>
                        <li data-product="riva-cat-eye" data-category="sun" data-brand="riva" data-colour="black" data-price="150-300" data-amount="165" data-rating="4.5" data-availability="" data-order="7" class="group relative rounded-xl has-[a:focus-visible]:outline-2 has-[a:focus-visible]:outline-offset-4 has-[a:focus-visible]:outline-zinc-950 dark:has-[a:focus-visible]:outline-zinc-50">
                            <div class="relative aspect-square overflow-hidden rounded-xl bg-neutral-100 dark:bg-neutral-800">
                                <img src="https://readymadeui.com/images/sunglass2.webp" alt="Black cat-eye sunglasses with purple gradient lenses" class="size-full object-contain p-5 transition-transform duration-300 ease-out motion-safe:group-hover:scale-105 motion-reduce:transition-none sm:p-6" />
                                <span class="absolute top-2 left-2 rounded-full bg-white px-2 py-0.5 text-xs font-medium whitespace-nowrap text-neutral-950 shadow-xs sm:top-3 sm:left-3 dark:bg-neutral-900 dark:text-neutral-50">Sold out</span>
                            </div>
                            <div class="mt-3">
                                <h3 class="text-sm font-medium text-neutral-950 dark:text-neutral-50"><a href="#" class="after:absolute after:inset-0 focus-visible:outline-hidden">Riva Cat-eye</a></h3>
                                <p class="mt-0.5 text-sm text-neutral-600 dark:text-neutral-400">Riva · black</p>
                                <p class="mt-1.5 text-sm font-medium text-neutral-950 tabular-nums dark:text-neutral-50">$165</p>
                                <p class="mt-1.5 flex items-center gap-1 text-xs text-neutral-600 dark:text-neutral-400"><svg class="size-3.5 shrink-0 fill-[#ffc107] text-[#ffc107]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z" /></svg><span aria-hidden="true"><span class="font-medium text-neutral-950 dark:text-neutral-50">4.5</span> (167)</span><span class="sr-only">4.5 out of 5, 167 reviews</span></p>
                            </div>
                        </li>
                        <li data-product="dune-square" data-category="sun" data-brand="dune" data-colour="grey" data-price="under-150" data-amount="120" data-rating="3.9" data-availability="stock" data-order="8" class="group relative rounded-xl has-[a:focus-visible]:outline-2 has-[a:focus-visible]:outline-offset-4 has-[a:focus-visible]:outline-zinc-950 dark:has-[a:focus-visible]:outline-zinc-50">
                            <div class="relative aspect-square overflow-hidden rounded-xl bg-neutral-100 dark:bg-neutral-800">
                                <img src="https://readymadeui.com/images/sunglass3.webp" alt="Square sunglasses with a grey marbled frame and mirrored lenses" class="size-full object-contain p-5 transition-transform duration-300 ease-out motion-safe:group-hover:scale-105 motion-reduce:transition-none sm:p-6" />
                            </div>
                            <div class="mt-3">
                                <h3 class="text-sm font-medium text-neutral-950 dark:text-neutral-50"><a href="#" class="after:absolute after:inset-0 focus-visible:outline-hidden">Dune Square</a></h3>
                                <p class="mt-0.5 text-sm text-neutral-600 dark:text-neutral-400">Dune · grey marble</p>
                                <p class="mt-1.5 text-sm font-medium text-neutral-950 tabular-nums dark:text-neutral-50">$120</p>
                                <p class="mt-1.5 flex items-center gap-1 text-xs text-neutral-600 dark:text-neutral-400"><svg class="size-3.5 shrink-0 fill-[#ffc107] text-[#ffc107]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z" /></svg><span aria-hidden="true"><span class="font-medium text-neutral-950 dark:text-neutral-50">3.9</span> (95)</span><span class="sr-only">3.9 out of 5, 95 reviews</span></p>
                            </div>
                        </li>
                        <li data-product="corso-round" data-category="sun" data-brand="marlow" data-colour="black" data-price="150-300" data-amount="175" data-rating="4.8" data-availability="stock" data-order="9" class="group relative rounded-xl has-[a:focus-visible]:outline-2 has-[a:focus-visible]:outline-offset-4 has-[a:focus-visible]:outline-zinc-950 dark:has-[a:focus-visible]:outline-zinc-50">
                            <div class="relative aspect-square overflow-hidden rounded-xl bg-neutral-100 dark:bg-neutral-800">
                                <img src="https://readymadeui.com/images/sunglass6.webp" alt="Round sunglasses with black rims, a thin gold bridge and dark lenses" class="size-full object-contain p-5 transition-transform duration-300 ease-out motion-safe:group-hover:scale-105 motion-reduce:transition-none sm:p-6" />
                            </div>
                            <div class="mt-3">
                                <h3 class="text-sm font-medium text-neutral-950 dark:text-neutral-50"><a href="#" class="after:absolute after:inset-0 focus-visible:outline-hidden">Corso Round</a></h3>
                                <p class="mt-0.5 text-sm text-neutral-600 dark:text-neutral-400">Marlow · black and gold</p>
                                <p class="mt-1.5 text-sm font-medium text-neutral-950 tabular-nums dark:text-neutral-50">$175</p>
                                <p class="mt-1.5 flex items-center gap-1 text-xs text-neutral-600 dark:text-neutral-400"><svg class="size-3.5 shrink-0 fill-[#ffc107] text-[#ffc107]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z" /></svg><span aria-hidden="true"><span class="font-medium text-neutral-950 dark:text-neutral-50">4.8</span> (288)</span><span class="sr-only">4.8 out of 5, 288 reviews</span></p>
                            </div>
                        </li>
                        <li data-product="ellis-rectangle" data-category="optical" data-brand="ellis" data-colour="black" data-price="under-150" data-amount="95" data-rating="4.4" data-availability="stock" data-order="10" class="group relative rounded-xl has-[a:focus-visible]:outline-2 has-[a:focus-visible]:outline-offset-4 has-[a:focus-visible]:outline-zinc-950 dark:has-[a:focus-visible]:outline-zinc-50">
                            <div class="relative aspect-square overflow-hidden rounded-xl bg-neutral-100 dark:bg-neutral-800">
                                <img src="https://readymadeui.com/images/sunglass5.webp" alt="Black rectangular glasses with clear lenses" class="size-full object-contain p-5 transition-transform duration-300 ease-out motion-safe:group-hover:scale-105 motion-reduce:transition-none sm:p-6" />
                            </div>
                            <div class="mt-3">
                                <h3 class="text-sm font-medium text-neutral-950 dark:text-neutral-50"><a href="#" class="after:absolute after:inset-0 focus-visible:outline-hidden">Ellis Rectangle</a></h3>
                                <p class="mt-0.5 text-sm text-neutral-600 dark:text-neutral-400">Ellis · black</p>
                                <p class="mt-1.5 text-sm font-medium text-neutral-950 tabular-nums dark:text-neutral-50">$95</p>
                                <p class="mt-1.5 flex items-center gap-1 text-xs text-neutral-600 dark:text-neutral-400"><svg class="size-3.5 shrink-0 fill-[#ffc107] text-[#ffc107]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z" /></svg><span aria-hidden="true"><span class="font-medium text-neutral-950 dark:text-neutral-50">4.4</span> (126)</span><span class="sr-only">4.4 out of 5, 126 reviews</span></p>
                            </div>
                        </li>
                        <li data-product="barrow-browline" data-category="optical" data-brand="ellis" data-colour="black" data-price="under-150" data-amount="110" data-rating="4.6" data-availability="stock" data-order="11" class="group relative rounded-xl has-[a:focus-visible]:outline-2 has-[a:focus-visible]:outline-offset-4 has-[a:focus-visible]:outline-zinc-950 dark:has-[a:focus-visible]:outline-zinc-50">
                            <div class="relative aspect-square overflow-hidden rounded-xl bg-neutral-100 dark:bg-neutral-800">
                                <img src="https://readymadeui.com/images/sunglass7.webp" alt="Browline glasses with a black brow, silver rims and clear lenses" class="size-full object-contain p-5 transition-transform duration-300 ease-out motion-safe:group-hover:scale-105 motion-reduce:transition-none sm:p-6" />
                            </div>
                            <div class="mt-3">
                                <h3 class="text-sm font-medium text-neutral-950 dark:text-neutral-50"><a href="#" class="after:absolute after:inset-0 focus-visible:outline-hidden">Barrow Browline</a></h3>
                                <p class="mt-0.5 text-sm text-neutral-600 dark:text-neutral-400">Ellis · black and silver</p>
                                <p class="mt-1.5 text-sm font-medium text-neutral-950 tabular-nums dark:text-neutral-50">$110</p>
                                <p class="mt-1.5 flex items-center gap-1 text-xs text-neutral-600 dark:text-neutral-400"><svg class="size-3.5 shrink-0 fill-[#ffc107] text-[#ffc107]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z" /></svg><span aria-hidden="true"><span class="font-medium text-neutral-950 dark:text-neutral-50">4.6</span> (154)</span><span class="sr-only">4.6 out of 5, 154 reviews</span></p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    @push('scripts')

        <script>

        </script>
    @endpush
</x-layouts.shop>
