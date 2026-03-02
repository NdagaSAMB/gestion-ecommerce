@extends('layouts.app')

@section('title', 'Liste des Clients')

@section('content')
<style>
/* Design moderne pour la liste des clients avec thème bleu/violet */
.customers-page {
    max-width: 1400px;
    margin: 0 auto;
    padding: 2rem 1rem;
}

/* Header moderne bleu/violet */
.customers-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 3rem;
    border-radius: 20px;
    margin-bottom: 2rem;
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    position: relative;
    overflow: hidden;
}

.customers-header::before {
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

.customers-header-content {
    position: relative;
    z-index: 2;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 2rem;
}

.customers-title h1 {
    margin: 0 0 0.5rem 0;
    font-size: 2.5rem;
    font-weight: 700;
    text-shadow: 0 2px 4px rgba(0,0,0,0.2);
}

.customers-title p {
    margin: 0;
    opacity: 0.9;
    font-size: 1.2rem;
    font-weight: 300;
}

.btn-new-customer {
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

.btn-new-customer:hover {
    background: rgba(255, 255, 255, 0.3);
    border-color: rgba(255, 255, 255, 0.5);
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

/* Carte des clients */
.customers-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.08);
    overflow: hidden;
}

.customers-table {
    width: 100%;
    border-collapse: collapse;
}

.customers-table thead {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
}

.customers-table th {
    padding: 1.25rem;
    text-align: left;
    font-weight: 600;
    color: #2d3748;
    border-bottom: 2px solid #dee2e6;
}

.customers-table tbody tr {
    transition: all 0.3s ease;
    border-bottom: 1px solid #e2e8f0;
}

.customers-table tbody tr:hover {
    background: #f8f9fa;
    transform: scale(1.01);
}

.customers-table td {
    padding: 1.25rem;
    color: #4a5568;
}

.customer-name {
    font-weight: 600;
    color: #667eea;
}

.customer-email {
    color: #667eea;
    text-decoration: none;
}

.customer-email:hover {
    text-decoration: underline;
}

.customer-type {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
    text-transform: uppercase;
}

.type-individual {
    background: #e3f2fd;
    color: #004085;
}

.type-company {
    background: #f8d7da;
    color: #721c24;
}

.customer-status {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
    text-transform: uppercase;
}

.status-active {
    background: #d4edda;
    color: #155724;
}

.status-inactive {
    background: #f8d7da;
    color: #721c24;
}

.customer-actions {
    display: flex;
    gap: 0.5rem;
}

.btn-action {
    padding: 0.5rem;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.btn-view {
    background: #667eea;
    color: white;
}

.btn-view:hover {
    background: #5a6fd8;
    transform: scale(1.1);
}

.btn-edit {
    background: #28a745;
    color: white;
}

.btn-edit:hover {
    background: #218838;
    transform: scale(1.1);
}

.btn-delete {
    background: #dc3545;
    color: white;
}

.btn-delete:hover {
    background: #c82333;
    transform: scale(1.1);
}

/* Pagination */
.pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 0.5rem;
    margin-top: 2rem;
}

.pagination a {
    padding: 0.5rem 1rem;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    text-decoration: none;
    color: #667eea;
    transition: all 0.3s ease;
}

.pagination a:hover {
    background: #667eea;
    color: white;
    transform: translateY(-2px);
}

.pagination .current {
    background: #667eea;
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 8px;
}

/* Responsive */
@media (max-width: 768px) {
    .customers-page {
        padding: 1rem 0.5rem;
    }
    
    .customers-header {
        padding: 2rem;
        flex-direction: column;
        text-align: center;
        gap: 1rem;
    }
    
    .customers-title h1 {
        font-size: 2rem;
    }
    
    .customers-table {
        font-size: 0.9rem;
    }
    
    .customers-table th,
    .customers-table td {
        padding: 0.75rem 0.5rem;
    }
    
    .customer-actions {
        flex-direction: column;
        gap: 0.25rem;
    }
}
</style>

<div class="customers-page">
    
    <!-- Header moderne bleu/violet -->
    <div class="customers-header">
        <div class="customers-header-content">
            <div class="customers-title">
                <h1>Liste des Clients</h1>
                <p>Gérez tous vos clients</p>
            </div>
            <a href="{{ route('customers.create') }}" class="btn-new-customer">
                <i class="fas fa-plus"></i>
                <span>Nouveau Client</span>
            </a>
        </div>
    </div>

    <!-- Carte des clients -->
    <div class="customers-card">
        <table class="customers-table">
            <thead>
                <tr>
                    <th>Nom Complet</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Type</th>
                    <th>Statut</th>
                    <th>Limite Crédit</th>
                    <th>Commandes</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $customer)
                    <tr>
                        <td class="customer-name">{{ $customer->full_name }}</td>
                        <td>
                            <a href="mailto:{{ $customer->email }}" class="customer-email">
                                {{ $customer->email }}
                            </a>
                        </td>
                        <td>{{ $customer->phone ?? '-' }}</td>
                        <td>
                            <span class="customer-type type-{{ $customer->type }}">
                                {{ $customer->type_label }}
                            </span>
                        </td>
                        <td>
                            <span class="customer-status status-{{ $customer->status_color }}">
                                {{ $customer->status_label }}
                            </span>
                        </td>
                        <td>{{ $customer->formatted_credit_limit }}</td>
                        <td>
                            <a href="{{ route('orders.index') }}?customer_id={{ $customer->id }}" class="customer-email">
                                {{ $customer->orders_count }}
                            </a>
                        </td>
                        <td>
                            <div class="customer-actions">
                                <a href="{{ route('customers.show', $customer) }}" class="btn-action btn-view" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('customers.edit', $customer) }}" class="btn-action btn-edit" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('customers.destroy', $customer) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action btn-delete" title="Supprimer" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce client ?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 3rem; color: #6c757d;">
                            <i class="fas fa-users" style="font-size: 3rem; margin-bottom: 1rem; display: block;"></i>
                            Aucun client trouvé
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    {{ $customers->links() }}
</div>
@endsection