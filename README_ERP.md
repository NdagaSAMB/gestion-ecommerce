# ERP E-Commerce B2B/B2C

Un système ERP complet pour la gestion d'une boutique en ligne, incluant la gestion des produits, commandes, clients, facturation, paiements, stocks, livraisons, marketing et rapports de vente.

## 🏗️ Architecture

### Modèles de Données
- **Product**: Gestion des produits avec stocks, prix, catégories
- **Customer**: Clients B2B/B2C avec informations de facturation
- **Order**: Gestion des commandes avec statuts et suivi
- **Invoice**: Facturation automatique et manuelle
- **Payment**: Traitement des paiements multiples
- **Shipment**: Gestion des expéditions et suivi
- **StockMovement**: Traçabilité des mouvements de stock
- **Campaign**: Marketing et campagnes promotionnelles

### Services Métier
- **ProductService**: Gestion complète des produits et stocks
- **OrderService**: Traitement des commandes et workflow
- **CustomerService**: Gestion client B2B/B2C
- **StockService**: Gestion des stocks et alertes
- **PaymentService**: Traitement des paiements et remboursements
- **ShippingService**: Gestion des expéditions et transporteurs
- **MarketingService**: Campagnes et segmentation client
- **DashboardService**: Tableau de bord et KPIs
- **ReportService**: Rapports et analytics

## 🚀 Fonctionnalités

### Gestion des Produits
- ✅ Création et modification de produits
- ✅ Gestion des catégories
- ✅ Suivi des stocks en temps réel
- ✅ Alertes de stock faible
- ✅ Mouvements de stock traçables
- ✅ Images et descriptions

### Gestion des Commandes
- ✅ Création de commandes automatique
- ✅ Workflow de validation
- ✅ Gestion des statuts
- ✅ Facturation automatique
- ✅ Traitement des paiements
- ✅ Historique complet

### Gestion Client (B2B/B2C)
- ✅ Clients particuliers et entreprises
- ✅ Limites de crédit (B2B)
- ✅ Historique d'achats
- ✅ Segmentation client
- ✅ Export des données

### Gestion des Stocks
- ✅ Suivi en temps réel
- ✅ Ajustements manuels
- ✅ Mouvements traçables
- ✅ Rapports de rotation
- ✅ Suggestions de réapprovisionnement

### Traitement des Paiements
- ✅ Multi-méthodes (carte, virement, etc.)
- ✅ Remboursements
- ✅ Suivi des impayés
- ✅ Export des transactions

### Gestion des Expéditions
- ✅ Multi-transporteurs
- ✅ Numéros de suivi
- ✅ Statuts de livraison
- ✅ Performance transporteurs
- ✅ Alertes de retard

### Marketing
- ✅ Campagnes promotionnelles
- ✅ Segmentation client
- ✅ Suivi ROI
- ✅ Rapports de performance

### Tableau de Bord
- ✅ KPIs en temps réel
- ✅ Graphiques de vente
- ✅ Alertes et actions rapides
- ✅ Performances mensuelles

## 📊 Rapports et Analytics

### Rapports de Vente
- Chiffre d'affaires par période
- Produits les plus vendus
- Ventes par catégorie
- Valeur moyenne des commandes

### Rapports de Stock
- Valeur du stock
- Rotation des produits
- Mouvements par période
- Alertes de réapprovisionnement

### Rapports Clients
- Nouveaux clients
- Clients VIP
- Taux de conversion
- Historique d'achats

## 🛠️ Installation

1. Cloner le projet
2. Installer les dépendances :
   ```bash
   composer install
   npm install
   ```

3. Configurer l'environnement :
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Lancer les migrations :
   ```bash
   php artisan migrate
   ```

5. Démarrer le serveur :
   ```bash
   php artisan serve
   npm run dev
   ```

## 🔧 Configuration

### Base de données
Configurer les informations de connexion dans `.env` :
```
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

### Stockage
Configurer le stockage des images :
```
FILESYSTEM_DISK=public
```

## 📝 Utilisation

### Accès à l'application
- URL : `http://localhost:8000`
- S'inscrire ou se connecter pour accéder au dashboard

### Navigation principale
- **Dashboard**: Vue d'ensemble et KPIs
- **Produits**: Gestion du catalogue
- **Commandes**: Traitement des commandes
- **Clients**: Gestion client B2B/B2C
- **Stock**: Gestion des inventaires
- **Factures**: Facturation et paiements
- **Expéditions**: Livraison et suivi

## 🎯 Fonctionnalités Avancées

### B2B vs B2C
- **Clients B2B**: Limites de crédit, facturation différée
- **Clients B2C**: Paiement immédiat, processus simplifié
- **Tarification**: Prix différents selon type client

### Automatisations
- **Stock faible**: Notifications automatiques
- **Factures**: Génération automatique
- **Expéditions**: Mise à jour des statuts
- **Relances**: Clients avec impayés

### Sécurité
- **Authentification**: Système complet
- **Permissions**: Rôles et accès
- **Validation**: Données sécurisées
- **Audit**: Traçabilité des actions

## 📈 Évolutions Possibles

### Court terme
- API REST pour intégrations
- Notifications email/SMS
- Module de comptabilité
- Gestion des retours

### Moyen terme
- Multi-boutiques
- Multi-devises
- Intégrations marketplaces
- CRM avancé

### Long terme
- Intelligence artificielle
- Prédictions de vente
- Optimisation automatique
- Dashboard mobile

## 🤝 Contribuer

1. Fork le projet
2. Créer une branche feature
3. Commit les changements
4. Push vers la branche
5. Créer une Pull Request

## 📄 Licence

Ce projet est sous licence MIT.

---

**Développé avec Laravel 12 + TailwindCSS + MySQL/SQLite**
