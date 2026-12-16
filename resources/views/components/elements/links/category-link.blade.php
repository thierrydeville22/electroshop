@props([
    'route' => '#',
    'name' =>''
])

<a href="{{ route($route,\Illuminate\Support\Str::slug($name)) }}"
   class="shrink-0 text-sm font-semibold hover:text-orange-400">
   {{$name}}
</a>
