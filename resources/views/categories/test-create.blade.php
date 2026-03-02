@extends('layouts.app')

@section('title', 'Test Création Catégorie')

@section('content')
<div style="max-width: 600px; margin: 2rem auto; padding: 2rem; background: white; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
    <h1 style="margin-bottom: 2rem; color: #333;">Test Création Catégorie</h1>
    
    <form method="POST" action="{{ route('categories.store') }}" style="display: flex; flex-direction: column; gap: 1rem;">
        @csrf
        
        <div>
            <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Nom:</label>
            <input type="text" 
                   name="name" 
                   value="{{ old('name') }}" 
                   placeholder="Nom de la catégorie" 
                   required 
                   style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
        </div>
        
        <div>
            <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Description:</label>
            <textarea name="description" 
                      placeholder="Description" 
                      rows="3" 
                      style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">{{ old('description') }}</textarea>
        </div>
        
        <div>
            <label style="display: flex; align-items: center; gap: 0.5rem; font-weight: bold;">
                <input type="checkbox" 
                       name="is_active" 
                       value="1" 
                       {{ old('is_active') ? 'checked' : '' }}
                       style="width: auto;">
                Catégorie active
            </label>
        </div>
        
        <div style="display: flex; gap: 1rem; margin-top: 1rem;">
            <a href="{{ route('categories.index') }}" 
               style="padding: 0.75rem 1.5rem; background: #6c757d; color: white; text-decoration: none; border-radius: 5px;">
                Annuler
            </a>
            <button type="submit" 
                    style="padding: 0.75rem 1.5rem; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer;">
                Créer la catégorie
            </button>
        </div>
    </form>
</div>

@if(session('success'))
    <div style="background: #d4edda; color: #155724; padding: 1rem; margin: 1rem 0; border-radius: 5px; border: 1px solid #c3e6cb;">
        {{ session('success') }}
        @if(session('category_name'))
            <br><strong>Catégorie:</strong> {{ session('category_name') }}
        @endif
    </div>
@endif
@endsection