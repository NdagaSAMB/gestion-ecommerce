@extends('layouts.app')

@section('content')

<div class="p-10">
    <div class="flex justify-between mb-6">
        <h1 class="text-2xl font-bold">Gestion des Produits</h1>
        <button class="bg-black text-white px-4 py-2 rounded">
            + Ajouter Produit
        </button>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <table class="w-full">
            <thead>
                <tr class="border-b">
                    <th class="text-left py-3">Image</th>
                    <th>Nom</th>
                    <th>Prix</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-b text-center">
                    <td>🖼</td>
                    <td>T-shirt Premium</td>
                    <td>30€</td>
                    <td>40</td>
                    <td>
                        <button class="text-blue-500">Modifier</button>
                        <button class="text-red-500 ml-3">Supprimer</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@endsection
