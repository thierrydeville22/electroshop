@props([
//    'image'=> $image_path,
//    'brand'=>$brand,
//    'model' => $model,
//    'details' => $details,
//    'quantity' => $quantity,
//    'price' => $price
     'chip' => $chip
])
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

