@props([
    'title' =>'',
    'details' =>'',
    'state'=>''

])

<div class="flex flex-col items-start gap-3 py-5 sm:px-6">
    <div class="flex justify-between space-x-2 sm:space-x-3 items-center">
        <div class="flex h-4 w-4 md:h-14 md:w-14 shrink-0 items-center justify-center rounded-2xl bg-orange-50 text-orange-500">
          {{ $icons }}
        </div>
        <div>
            <span class="inline-flex items-center gap-x-1.5 py-0.5 px-2 rounded-full text-xs md:text-base  uppercase font-semibold bg-teal-100 text-teal-800 dark:bg-teal-500/20 dark:text-teal-400">{{$state}}</span>
        </div>
    </div>
    <div class="flex flex-col space-y-6 ">
        <p class="text-sm  sm:text-lg mb-2 font-semibold text-slate-900">
           {{$title}}
        </p>
        <p class="text-xs sm:text-sm text-slate-600">
            {{$details}}
        </p>
    </div>
</div>
