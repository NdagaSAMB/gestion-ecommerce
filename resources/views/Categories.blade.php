@extends('layouts.app')

@section('content')

<div class="p-10">
    <div class="flex justify-between mb-6">
        <h1 class="text-2xl font-bold">Catégory</h1>
        <button class="bg-black text-white px-4 py-2 rounded">
            + Ajouter Catégory
        </button>
    </div>

    <div class="bg-white p-6 rounded-xl shadow">
        <ul class="space-y-3">
            <li class="flex justify-between border-b pb-2">
                <span>Homme</span>
                <div>
                    <button class="text-blue-500">Modifier</button>
                    <button class="text-red-500 ml-3">Supprimer</button>
                </div>
            </li>
            <li class="flex justify-between border-b pb-2">
                <span>Femme</span>
                <div>
                    <button class="text-blue-500">Modifier</button>
                    <button class="text-red-500 ml-3">Supprimer</button>
                </div>
            </li>
        </ul>
    </div>
</div>

@endsection
