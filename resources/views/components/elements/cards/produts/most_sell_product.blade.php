@props([
    'brand'=>'',
    'model'=>'',
    'description'=>'',
    'price'=>'',
    'state'=>'',
    'details'=>'',
    'image'=>''
])

<article class="group relative rounded-2xl border border-slate-200 bg-white overflow-hidden hover:shadow-xl hover:border-orange-300 transition-all">
        <span class="absolute top-3 left-3 z-10 rounded-full bg-orange-500 px-3 py-1 text-xs font-bold text-white">
                            {{$state}}
         </span>
        <a href="#" class="block bg-slate-50 h-52 overflow-hidden">
            <img src="{{ $image  }}"
                 alt="Carte mère TV Samsung"
                 class="w-full h-full object-contain p-4 group-hover:scale-105 transition-transform duration-500">
        </a>
        <div class="p-4">
            <p class="text-xs text-slate-500 mb-1">{{ $brand }}</p>
            <div class="font-bold text-slate-900 line-clamp-2 min-h-12 flex flex-col">
               <span id='name' class="">{{$details}}</span>
                <span class="text-semibold">{{$model}} </span>
            </div>
            <div id="description" class="flex items-center gap-1 mt-2 text-slate-400 text-sm">
                    <span>
                       {{$description}}
                    </span>
            </div>
            <div class="flex items-center justify-between gap-2 mt-4">
                <div>
                    <p class="text-lg font-extrabold text-orange-600">
                     {{$price}}
                    </p>
                </div>
            </div>
        </div>
</article>
