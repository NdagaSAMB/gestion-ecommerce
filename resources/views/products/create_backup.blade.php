@extends('layouts.app')

@section('title', 'Créer un Produit')
@section('header', 'Créer un Produit')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Créer un Produit</h1>
        
        <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Nom du produit</label>
                    <input type="text" id="name" name="name" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Nom du produit">
                </div>
                
                <div>
                    <label for="sku" class="block text-sm font-medium text-gray-700">SKU</label>
                    <input type="text" id="sku" name="sku" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="SKU unique">
                </div>
                
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea id="description" name="description" rows="3"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                              placeholder="Description du produit..."></textarea>
                </div>
                
                <div>
                    <label for="price" class="block text-sm font-medium text-gray-700">Prix</label>
                    <input type="number" id="price" name="price" required step="0.01"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="0.00">
                </div>
                
                <div>
                    <label for="cost_price" class="block text-sm font-medium text-gray-700">Prix de revient</label>
                    <input type="number" id="cost_price" name="cost_price" step="0.01"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="0.00">
                </div>
                
                <div>
                    <label for="stock" class="block text-sm font-medium text-gray-700">Stock initial</label>
                    <input type="number" id="stock" name="stock" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="0">
                </div>
                
                <div>
                    <label for="min_stock" class="block text-sm font-medium text-gray-700">Stock minimum</label>
                    <input type="number" id="min_stock" name="min_stock" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="0">
                </div>
                
                <div>
                    <label for="category_id" class="block text-sm font-medium text-gray-700">Catégorie</label>
                    <select id="category_id" name="category_id" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">Sélectionner une catégorie</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700">Image</label>
                    <input type="file" id="image" name="image"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                           accept="image/*">
                </div>
                
                <div>
                    <label class="flex items-center">
                        <input type="checkbox" id="is_active" name="is_active" class="rounded border-gray-300">
                        <span class="ml-2 text-sm text-gray-700">Produit actif</span>
                    </label>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Informations supplémentaires</h2>
                    
                    <div>
                        <label for="weight" class="block text-sm font-medium text-gray-700">Poids (kg)</label>
                        <input type="number" id="weight" name="weight" step="0.01"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="0.00">
                    </div>
                    
                    <div>
                        <label for="dimensions" class="block text-sm font-medium text-gray-700">Dimensions (L×l×H)</label>
                        <input type="text" id="dimensions" name="dimensions"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="0×0×0">
                    </div>
                    
                    <div>
                        <label for="barcode" class="block text-sm font-medium text-gray-700">Code barres</label>
                        <input type="text" id="barcode" name="barcode"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="123456789">
                    </div>
                </div>
            </div>
            
            <div class="flex justify-end">
                <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                    Créer le produit
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
