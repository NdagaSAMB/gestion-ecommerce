@extends('layouts.app')

@section('title', 'Gestion des Produits')

@section('content')
<!-- Messages de succès -->
@if(session('success'))
    <div style="
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 10px;
        margin-bottom: 2rem;
        box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
    ">
        <div style="display: flex; align-items: center; gap: 0.75rem;">
            <i class="fas fa-check-circle" style="font-size: 1.5rem;"></i>
            <div>
                <div style="font-size: 1.25rem; font-weight: 600;">{{ session('success') }}</div>
            </div>
        </div>
    </div>
@endif

<!-- Recherche simple -->
<div style="background: #f8f9fa; border: 2px solid #007bff; padding: 20px; margin: 20px 0; border-radius: 10px;">
    <h3 style="color: #007bff; margin-bottom: 15px;">
        🔍 RECHERCHE DE PRODUITS
    </h3>
    
    <form method="GET" action="{{ route('products.index') }}" style="display: flex; gap: 10px; align-items: center;">
        <div style="flex: 1;">
            <input type="text" 
                   name="search" 
                   value="{{ request('search') }}" 
                   placeholder="Rechercher un produit par nom, SKU ou description..." 
                   style="width: 100%; padding: 12px; border: 2px solid #007bff; border-radius: 5px; font-size: 14px;">
        </div>
        
        <div>
            <button type="submit" 
                    style="padding: 12px 24px; background-color: #007bff; color: white; border: none; border-radius: 5px; font-size: 16px; font-weight: bold; cursor: pointer;">
                🔍 RECHERCHER
            </button>
        </div>
        
        @if(request('search'))
        <div>
            <a href="{{ route('products.index') }}" 
               style="padding: 12px 24px; background: #6c757d; color: white; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; text-decoration: none; display: inline-block;">
                🔄 EFFACER
            </a>
        </div>
        @endif
    </form>
    
    @if(request('search'))
    <div style="margin-top: 15px; padding: 10px; background-color: #e3f2fd; border-radius: 5px; border-left: 4px solid #007bff;">
        <strong style="color: #007bff;">🔍 Résultats pour :</strong> 
        <span style="color: #495057;">"{{ request('search') }}"</span>
    </div>
    @endif
</div>

<!-- Liste des produits -->
<div style="margin-top: 2rem;">
    @if($products->count() > 0)
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem;">
            @foreach($products as $product)
                <div style="
                    background: white;
                    border-radius: 15px;
                    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
                    overflow: hidden;
                    transition: all 0.3s ease;
                    border: 1px solid #e9ecef;
                "
                onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.15)'"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 5px 20px rgba(0,0,0,0.08)'">
                    
                    <!-- Image du produit -->
                    <div style="
                        position: relative;
                        height: 200px;
                        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        overflow: hidden;
                    ">
                        @if($product->image)
                            @if($product->isSvgImage())
                                {{-- Image SVG (vectorielle) --}}
                                <div style="
                                    width: 100%;
                                    height: 100%;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    padding: 1rem;
                                ">
                                    <img src="/storage/{{ $product->image }}" 
                                         alt="{{ $product->name }}" 
                                         style="max-width: 100%; max-height: 100%; object-fit: cover; border: 2px solid #007bff; border-radius: 5px;"
                                         onerror="this.style.border='3px solid red'; this.alt='Image non trouvée: ' + this.src; this.style.display='none'; this.nextElementSibling.style.display='block';">
                                     onerror="this.style.border='3px solid red'; this.alt='Image non trouvée: ' + this.src; this.style.display='none'; this.nextElementSibling.style.display='block';">name }}" 
                                         style="
                                             max-width: 100%;
                                             max-height: 100%;
                                             object-fit: contain;
                                         "
                                         onerror="this.style.display='none'; this.parentElement.querySelector('.fallback-svg-{{ $product->id }}').style.display='block';">
                                </div>
                                
                                {{-- Fallback pour SVG --}}
                                <div class="fallback-svg-{{ $product->id }}" style="
                                    display: none;
                                    text-align: center;
                                    color: #6c757d;
                                    padding: 2rem;
                                ">
                                    <i class="fas fa-image" style="font-size: 3rem; margin-bottom: 0.5rem; display: block;"></i>
                                    <span style="font-size: 0.9rem;">SVG non disponible</span>
                                </div>
                            @else
                                {{-- Image bitmap (JPEG, PNG, WEBP, GIF) --}}
                                <img src="/storage/{{ $product->image }}" 
                                         alt="{{ $product->name }}" 
                                         style="max-width: 100%; max-height: 100%; object-fit: cover; border: 2px solid #007bff; border-radius: 5px;"
                                         onerror="this.style.border='3px solid red'; this.alt='Image non trouvée: ' + this.src; this.style.display='none'; this.nextElementSibling.style.display='block';">
                                     onerror="this.style.border='3px solid red'; this.alt='Image non trouvée: ' + this.src; this.style.display='none'; this.nextElementSibling.style.display='block';">name }}" 
                                     loading="lazy"
                                     style="
                                         max-width: 100%;
                                         max-height: 100%;
                                         object-fit: cover;
                                         transition: transform 0.3s ease;
                                     "
                                     onmouseover="this.style.transform='scale(1.05)'"
                                     onmouseout="this.style.transform='scale(1)'"
                                     onerror="this.onerror=null; this.style.display='none'; this.parentElement.querySelector('.fallback-image-{{ $product->id }}').style.display='block';">
                                
                                {{-- Fallback pour images bitmap --}}
                                <div class="fallback-image-{{ $product->id }}" style="
                                    display: none;
                                    text-align: center;
                                    color: #6c757d;
                                    padding: 2rem;
                                    background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
                                    border-radius: 8px;
                                    margin: 0.5rem;
                                ">
                                    <i class="fas fa-exclamation-triangle" style="font-size: 2rem; margin-bottom: 0.5rem; display: block; color: #f39c12;"></i>
                                    <span style="font-size: 0.9rem; font-weight: 600;">Image non trouvée</span>
                                    <br>
                                    <small style="color: #856404;">
                                        Format: {{ strtoupper(pathinfo($product->image, PATHINFO_EXTENSION)) }}
                                    </small>
                                </div>
                            @endif
                        @else
                            {{-- Aucune image --}}
                            <div style="
                                text-align: center;
                                color: #6c757d;
                                padding: 2rem;
                            ">
                                <i class="fas fa-image" style="font-size: 3rem; margin-bottom: 0.5rem; display: block;"></i>
                                <span style="font-size: 0.9rem;">Pas d'image</span>
                            </div>
                        @endif
                        
                        <!-- Badge de statut -->
                        @if($product->is_active)
                            <span style="
                                position: absolute;
                                top: 10px;
                                right: 10px;
                                background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
                                color: white;
                                padding: 0.25rem 0.75rem;
                                border-radius: 20px;
                                font-size: 0.75rem;
                                font-weight: 600;
                                box-shadow: 0 2px 8px rgba(40, 167, 69, 0.3);
                            ">
                                ✅ Actif
                            </span>
                        @else
                            <span style="
                                position: absolute;
                                top: 10px;
                                right: 10px;
                                background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
                                color: white;
                                padding: 0.25rem 0.75rem;
                                border-radius: 20px;
                                font-size: 0.75rem;
                                font-weight: 600;
                                box-shadow: 0 2px 8px rgba(220, 53, 69, 0.3);
                            ">
                                ❌ Inactif
                            </span>
                        @endif
                        
                        {{-- Badge de format d'image --}}
                        @if($product->image)
                            <span style="
                                position: absolute;
                                top: 10px;
                                left: 10px;
                                background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
                                color: white;
                                padding: 0.2rem 0.5rem;
                                border-radius: 12px;
                                font-size: 0.65rem;
                                font-weight: 600;
                                text-transform: uppercase;
                                box-shadow: 0 2px 6px rgba(108, 117, 125, 0.3);
                            ">
                                {{ strtoupper(pathinfo($product->image, PATHINFO_EXTENSION)) }}
                            </span>
                        @endif
                    </div>
                        
                        <!-- Badge de statut -->
                        @if($product->is_active)
                            <span style="
                                position: absolute;
                                top: 10px;
                                right: 10px;
                                background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
                                color: white;
                                padding: 0.25rem 0.75rem;
                                border-radius: 20px;
                                font-size: 0.75rem;
                                font-weight: 600;
                            ">
                                ✅ Actif
                            </span>
                        @else
                            <span style="
                                position: absolute;
                                top: 10px;
                                right: 10px;
                                background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
                                color: white;
                                padding: 0.25rem 0.75rem;
                                border-radius: 20px;
                                font-size: 0.75rem;
                                font-weight: 600;
                            ">
                                ❌ Inactif
                            </span>
                        @endif
                    </div>
                    
                    <!-- Informations du produit -->
                    <div style="padding: 1.5rem;">
                        <div style="margin-bottom: 1rem;">
                            <h4 style="
                                color: #495057;
                                font-size: 1.1rem;
                                font-weight: 600;
                                margin-bottom: 0.5rem;
                                line-height: 1.3;
                            ">
                                {{ $product->name }}
                            </h4>
                            
                            @if($product->category)
                                <span style="
                                    display: inline-block;
                                    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
                                    color: white;
                                    padding: 0.25rem 0.75rem;
                                    border-radius: 15px;
                                    font-size: 0.75rem;
                                    font-weight: 600;
                                    margin-bottom: 0.5rem;
                                ">
                                    📁 {{ $product->category->name }}
                                </span>
                            @endif
                        </div>
                        
                        <div style="
                            display: flex;
                            justify-content: space-between;
                            align-items: center;
                            margin-bottom: 1rem;
                        ">
                            <div>
                                <span style="
                                    color: #007bff;
                                    font-size: 1.25rem;
                                    font-weight: 700;
                                ">
                                    {{ number_format($product->price, 2, ',', ' ') }} €
                                </span>
                            </div>
                            
                            <div style="
                                text-align: right;
                            ">
                                <div style="
                                    font-size: 0.85rem;
                                    color: #6c757d;
                                    margin-bottom: 0.25rem;
                                ">
                                    📦 Stock: {{ $product->stock }}
                                </div>
                                
                                <div style="
                                    font-size: 0.75rem;
                                    color: #6c757d;
                                ">
                                    🏷️ {{ $product->sku }}
                                </div>
                            </div>
                        </div>
                        
                        <!-- Actions -->
                        <div style="
                            display: flex;
                            gap: 0.5rem;
                        ">
                            <a href="{{ route('products.show', $product->id) }}" 
                               style="
                                   flex: 1;
                                   padding: 0.5rem 1rem;
                                   background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
                                   color: white;
                                   text-decoration: none;
                                   border-radius: 8px;
                                   text-align: center;
                                   font-size: 0.85rem;
                                   font-weight: 600;
                                   transition: all 0.3s ease;
                               "
                               onmouseover="this.style.transform='translateY(-2px)'"
                               onmouseout="this.style.transform='translateY(0)'">
                                👁️ Voir
                            </a>
                            
                            <a href="{{ route('products.edit', $product->id) }}" 
                               style="
                                   flex: 1;
                                   padding: 0.5rem 1rem;
                                   background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
                                   color: #212529;
                                   text-decoration: none;
                                   border-radius: 8px;
                                   text-align: center;
                                   font-size: 0.85rem;
                                   font-weight: 600;
                                   transition: all 0.3s ease;
                               "
                               onmouseover="this.style.transform='translateY(-2px)'"
                               onmouseout="this.style.transform='translateY(0)'">
                                ✏️ Modifier
                            </a>
                            
                            <form action="{{ route('products.destroy', $product->id) }}" 
                                  method="POST" 
                                  style="flex: 1; margin: 0;"
                                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        style="
                                            width: 100%;
                                            padding: 0.5rem 1rem;
                                            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
                                            color: white;
                                            border: none;
                                            border-radius: 8px;
                                            font-size: 0.85rem;
                                            font-weight: 600;
                                            cursor: pointer;
                                            transition: all 0.3s ease;
                                        "
                                        onmouseover="this.style.transform='translateY(-2px)'"
                                        onmouseout="this.style.transform='translateY(0)'">
                                    🗑️ Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div style="margin-top: 2rem; display: flex; justify-content: center;">
            {{ $products->links() }}
        </div>
        
    @else
        <div style="
            text-align: center;
            padding: 4rem 2rem;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 15px;
            border: 2px dashed #dee2e6;
        ">
            <i class="fas fa-box-open" style="font-size: 4rem; color: #6c757d; margin-bottom: 1rem; display: block;"></i>
            <h3 style="color: #495057; margin-bottom: 0.5rem;">Aucun produit trouvé</h3>
            <p style="color: #6c757d; margin-bottom: 1.5rem;">
                @if(request('search'))
                    Aucun produit ne correspond à votre recherche "{{ request('search') }}"
                @else
                    Il n'y a pas encore de produits dans votre catalogue
                @endif
            </p>
            <a href="{{ route('products.create') }}" 
               style="
                   display: inline-block;
                   padding: 1rem 2rem;
                   background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
                   color: white;
                   text-decoration: none;
                   border-radius: 10px;
                   font-weight: 600;
                   transition: all 0.3s ease;
               "
               onmouseover="this.style.transform='translateY(-2px)'"
               onmouseout="this.style.transform='translateY(0)'">
                <i class="fas fa-plus me-2"></i>
                Ajouter un produit
            </a>
        </div>
    @endif
</div>
@endsection