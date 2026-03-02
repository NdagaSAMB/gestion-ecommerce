@extends('layouts.app')

@section('title', 'Créer une Commande')

@section('content')
<style>
/* Design moderne pour la page de commande avec thème bleu/violet */
.order-page {
    max-width: 1200px;
    margin: 0 auto;
    padding: 2rem 1rem;
}

/* Header moderne bleu/violet */
.order-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 3rem;
    border-radius: 20px;
    margin-bottom: 2rem;
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    position: relative;
    overflow: hidden;
}

.order-header::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(45deg, 
        transparent, 
        rgba(255,255,255,0.1), 
        transparent
    );
    animation: shimmer 3s infinite;
}

@keyframes shimmer {
    0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
    100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
}

.order-header-content {
    position: relative;
    z-index: 2;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 2rem;
}

.order-title h1 {
    margin: 0 0 0.5rem 0;
    font-size: 2.5rem;
    font-weight: 700;
    text-shadow: 0 2px 4px rgba(0,0,0,0.2);
}

.order-title p {
    margin: 0;
    opacity: 0.9;
    font-size: 1.2rem;
    font-weight: 300;
}

.btn-back {
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    padding: 12px 24px;
    background: rgba(255, 255, 255, 0.2);
    color: white;
    text-decoration: none;
    border-radius: 50px;
    font-weight: 600;
    border: 2px solid rgba(255, 255, 255, 0.3);
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
}

.btn-back:hover {
    background: rgba(255, 255, 255, 0.3);
    border-color: rgba(255, 255, 255, 0.5);
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

/* Cartes du formulaire */
.order-form-container {
    display: grid;
    grid-template-columns: 1fr 2fr;
    gap: 2rem;
    margin-bottom: 2rem;
}

.form-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.08);
    overflow: hidden;
    position: relative;
}

.form-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #667eea, #764ba2, #667eea);
    animation: gradient-shift 3s ease-in-out infinite;
}

@keyframes gradient-shift {
    0%, 100% { transform: translateX(0); }
    50% { transform: translateX(10px); }
}

.form-header {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    padding: 1.5rem;
    border-bottom: 1px solid #dee2e6;
}

.form-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: #2d3748;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin: 0;
}

.form-body {
    padding: 2rem;
}

/* Champs du formulaire */
.form-group {
    margin-bottom: 1.5rem;
}

.form-label {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-weight: 600;
    color: #4a5568;
    margin-bottom: 0.75rem;
    font-size: 0.95rem;
}

.form-label i {
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    border-radius: 6px;
    font-size: 10px;
}

.form-control {
    width: 100%;
    padding: 0.75rem 1rem;
    border: 2px solid #e2e8f0;
    border-radius: 10px;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    background: #f8f9fa;
}

.form-control:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    background: white;
    transform: translateY(-1px);
}

.form-control:hover {
    border-color: #764ba2;
    background: white;
}

/* Articles de commande */
.order-items {
    margin-bottom: 2rem;
}

.item-row {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr auto;
    gap: 1rem;
    align-items: end;
    margin-bottom: 1rem;
    padding: 1rem;
    background: #f8f9fa;
    border-radius: 10px;
    border: 2px solid #e2e8f0;
    transition: all 0.3s ease;
}

.item-row:hover {
    border-color: #667eea;
    background: white;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.1);
}

.btn-remove-item {
    background: #dc3545;
    color: white;
    border: none;
    padding: 0.5rem;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-remove-item:hover {
    background: #c82333;
    transform: scale(1.1);
}

.btn-add-item {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    border: none;
    padding: 0.75rem 1.5rem;
    border-radius: 10px;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-add-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
}

/* Total */
.order-total {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    padding: 2rem;
    border-radius: 15px;
    margin-bottom: 2rem;
    text-align: right;
}

.total-amount {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.total-label {
    opacity: 0.9;
    font-size: 1rem;
}

/* Boutons d'action */
.form-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 2rem;
    padding: 2rem;
    background: white;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.05);
}

.btn {
    padding: 1rem 2rem;
    border-radius: 12px;
    font-weight: 600;
    font-size: 1rem;
    border: none;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    text-decoration: none;
}

.btn-cancel {
    background: #f8f9fa;
    color: #6c757d;
    border: 2px solid #6c757d;
}

.btn-cancel:hover {
    background: #e9ecef;
    color: #495057;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(108, 117, 125, 0.2);
}

.btn-submit {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
}

.btn-submit:hover {
    background: linear-gradient(135deg, #764ba2, #667eea);
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(102, 126, 234, 0.4);
}

.btn-submit:active {
    transform: translateY(-1px);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

/* Responsive */
@media (max-width: 1024px) {
    .order-form-container {
        grid-template-columns: 1fr;
    }
    
    .item-row {
        grid-template-columns: 1fr;
        gap: 0.75rem;
    }
}

@media (max-width: 768px) {
    .order-page {
        padding: 1rem 0.5rem;
    }
    
    .order-header {
        padding: 2rem;
        flex-direction: column;
        text-align: center;
        gap: 1rem;
    }
    
    .order-title h1 {
        font-size: 2rem;
    }
    
    .form-actions {
        flex-direction: column;
        gap: 1rem;
    }
    
    .btn {
        width: 100%;
        justify-content: center;
    }
}
</style>

<div class="order-page">
    <!-- Header moderne bleu/violet -->
    <div class="order-header">
        <div class="order-header-content">
            <div class="order-title">
                <h1>Créer une Commande</h1>
                <p>Enregistrez une nouvelle commande client</p>
            </div>
            <a href="{{ route('orders.index') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i>
                <span>Retour</span>
            </a>
        </div>
    </div>

    <form method="POST" action="{{ route('orders.store') }}" id="orderForm">
        @csrf
        
        <div class="order-form-container">
            <!-- Informations client -->
            <div class="form-card">
                <div class="form-header">
                    <div class="form-title">
                        <i class="fas fa-user"></i>
                        Informations Client
                    </div>
                </div>
                <div class="form-body">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-users"></i>
                            <span>Client</span>
                        </label>
                        <select name="customer_id" class="form-control" required>
                            <option value="">Sélectionnez un client</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->first_name }} {{ $customer->last_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-info-circle"></i>
                            <span>Statut</span>
                        </label>
                        <select name="status" class="form-control" required>
                            <option value="">Sélectionnez un statut</option>
                            <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>En attente</option>
                            <option value="processing" {{ old('status') == 'processing' ? 'selected' : '' }}>En traitement</option>
                            <option value="shipped" {{ old('status') == 'shipped' ? 'selected' : '' }}>Expédiée</option>
                            <option value="delivered" {{ old('status') == 'delivered' ? 'selected' : '' }}>Livrée</option>
                            <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Annulée</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-sticky-note"></i>
                            <span>Notes</span>
                        </label>
                        <textarea name="notes" class="form-control" rows="4" placeholder="Notes sur la commande...">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Articles de commande -->
            <div class="form-card">
                <div class="form-header">
                    <div class="form-title">
                        <i class="fas fa-shopping-cart"></i>
                        Articles de la Commande
                    </div>
                </div>
                <div class="form-body">
                    <div class="order-items" id="orderItems">
                        <!-- Article initial -->
                        <div class="item-row">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-box"></i>
                                    <span>Produit</span>
                                </label>
                                <select name="items[0][product_id]" class="form-control product-select" required>
                                    <option value="">Sélectionnez un produit</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                                            {{ $product->name }} - {{ number_format($product->price, 2, ',', ' ') }} €
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-sort-numeric-up"></i>
                                    <span>Quantité</span>
                                </label>
                                <input type="number" name="items[0][quantity]" class="form-control quantity-input" min="1" value="1" required>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-euro-sign"></i>
                                    <span>Sous-total</span>
                                </label>
                                <input type="text" class="form-control subtotal-input" readonly value="0.00 €">
                            </div>
                            
                            <button type="button" class="btn-remove-item" onclick="removeItem(this)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                    
                    <button type="button" class="btn-add-item" onclick="addItem()">
                        <i class="fas fa-plus"></i>
                        <span>Ajouter un article</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Total -->
        <div class="order-total">
            <div class="total-label">Total de la commande</div>
            <div class="total-amount" id="totalAmount">0.00 €</div>
        </div>

        <!-- Boutons d'action -->
        <div class="form-actions">
            <a href="{{ route('orders.index') }}" class="btn btn-cancel">
                <i class="fas fa-times"></i>
                <span>Annuler</span>
            </a>
            
            <button type="submit" class="btn btn-submit">
                <i class="fas fa-save"></i>
                <span>Créer la commande</span>
            </button>
        </div>
    </form>
</div>

<script>
let itemIndex = 1;

function addItem() {
    const container = document.getElementById('orderItems');
    const newItem = document.createElement('div');
    newItem.className = 'item-row';
    newItem.innerHTML = `
        <div class="form-group">
            <label class="form-label">
                <i class="fas fa-box"></i>
                <span>Produit</span>
            </label>
            <select name="items[${itemIndex}][product_id]" class="form-control product-select" required>
                <option value="">Sélectionnez un produit</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                        {{ $product->name }} - {{ number_format($product->price, 2, ',', ' ') }} €
                    </option>
                @endforeach
            </select>
        </div>
        
        <div class="form-group">
            <label class="form-label">
                <i class="fas fa-sort-numeric-up"></i>
                <span>Quantité</span>
            </label>
            <input type="number" name="items[${itemIndex}][quantity]" class="form-control quantity-input" min="1" value="1" required>
        </div>
        
        <div class="form-group">
            <label class="form-label">
                <i class="fas fa-euro-sign"></i>
                <span>Sous-total</span>
            </label>
            <input type="text" class="form-control subtotal-input" readonly value="0.00 €" data-product-price="{{ $product->price }}">
        
        <button type="button" class="btn-remove-item" onclick="removeItem(this)">
            <i class="fas fa-trash"></i>
        </button>
    `;
    
    container.appendChild(newItem);
    attachEventListeners(newItem);
    itemIndex++;
}

function removeItem(button) {
    const itemRow = button.closest('.item-row');
    const container = document.getElementById('orderItems');
    
    if (container.children.length > 1) {
        itemRow.remove();
        updateTotal();
    }
}

function updateSubtotal(itemRow) {
    const productSelect = itemRow.querySelector('.product-select');
    const quantityInput = itemRow.querySelector('.quantity-input');
    const subtotalInput = itemRow.querySelector('.subtotal-input');
    
    const price = parseFloat(productSelect.selectedOptions[0]?.dataset.price || 0);
    const quantity = parseInt(quantityInput.value) || 0;
    const subtotal = price * quantity;
    
    subtotalInput.value = subtotal.toFixed(2) + ' €';
}

function updateTotal() {
    const subtotalInputs = document.querySelectorAll('.subtotal-input');
    let total = 0;
    
    subtotalInputs.forEach(input => {
        const value = parseFloat(input.value.replace(' €', '')) || 0;
        total += value;
    });
    
    document.getElementById('totalAmount').textContent = total.toFixed(2) + ' €';
}

function attachEventListeners(itemRow) {
    const productSelect = itemRow.querySelector('.product-select');
    const quantityInput = itemRow.querySelector('.quantity-input');
    
    productSelect.addEventListener('change', () => {
        updateSubtotal(itemRow);
        updateTotal();
    });
    
    quantityInput.addEventListener('input', () => {
        updateSubtotal(itemRow);
        updateTotal();
    });
}

// Initialiser les écouteurs d'événements
document.addEventListener('DOMContentLoaded', function() {
    const initialItems = document.querySelectorAll('.item-row');
    initialItems.forEach(item => attachEventListeners(item));
});
</script>
@endsection