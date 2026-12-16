<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name').' | '.$title }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :where([class^="ri-"])::before { content: "\f3c2"; }
        body {
            font-family: 'Inter', sans-serif;
        }
        .hero-section {
            background-image: linear-gradient(to right, rgba(25, 255,4, 0.92), rgba(255, 255, 255, 0.65)),
            url('https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
        }
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
    </style>
    @livewireStyles
</head>
<body class="bg-[#FDFDFC] min-h-screen">
 {{$slot}}
 @if(session('success'))
     <div class="mx-auto mt-4 max-w-7xl px-4">
         <div class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800">
             <svg class="h-5 w-5 shrink-0" fill="none"
                  stroke="currentColor" viewBox="0 0 24 24">
                 <path stroke-width="2" stroke-linecap="round"
                       stroke-linejoin="round" d="m5 12 4 4L19 6"/>
             </svg>

             {{ session('success') }}
         </div>
     </div>
 @endif

 @if(session('error'))
     <div class="mx-auto mt-4 max-w-7xl px-4">
         <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
             {{ session('error') }}
         </div>
     </div>
 @endif
 @livewireScripts
<x-layouts.partials.footer/>
</body>
</html>
