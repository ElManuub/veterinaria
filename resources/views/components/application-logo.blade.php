@props(['type'])

@php
    switch($type) {
        case 'principal':
            $classDiv = "cursor-pointer container w-1/4";
            $classH1 = "text-5xl font-bold py-0";
            $classH2 = "name text-5xl font-bold py-0";
            break;
        case 'dashboard':
            $classDiv = "cursor-pointer";
            $classH1 = "text-3xl font-bold py-0";
            $classH2 = "name text-3xl font-bold py-0";
            break;
    }
@endphp

<div class="{{ $classDiv }}">
    <div class="flex items-center justify-center py-0">
        <h1 class="{{$classH1}}">Vet</h1>
        <img src="/images-inicio/suma-title.ico" alt="Ícono" class="w-9 h-9 mx-2">
    </div>
    <h1 class="{{ $classH2 }}">Ponce</h1>
</div>