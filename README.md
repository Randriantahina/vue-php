# Gestion Matériels — Sujet 24

Application SPA de gestion de matériels avec Vue 3 (frontend) et PHP (backend).

## Fonctionnalités

- Authentification (inscription / connexion) avec token
- Ajout de matériels (n° matériel, désignation, état, quantité)
- Liste avec modification et suppression
- Bilan : quantité totale + répartition par état (Mauvais / Bon / Abîmé)
- Histogramme des matériels par état

---

## Prérequis

- PHP 8.1+
- MySQL 8+
- Node.js 20+
- Composer

---

## Installation

### 1. Base de données — Migration

```bash
mysql -u root -p < backend/migration/database.sql
```

Cela crée la base `sujet24` avec les tables `users` et `materiels`.

### 2. Backend PHP

```bash
cd backend
composer install
cp .env.exemple .env
```

Renseigner les variables dans `.env` :

```
DB_HOST=
DB_NAME=sujet24
DB_USERNAME=
DB_PASSWORD=
```

Lancer le serveur PHP :

```bash
cd backend
php -S localhost:8000
```

### 3. Frontend Vue 3

```bash
cd frontend
npm install
```

Vérifier que `.env` pointe vers le bon backend :

```
VITE_API_URL=http://localhost:8000
```

Lancer le serveur de développement :

```bash
npm run dev
```

L'application est accessible sur [http://localhost:5173](http://localhost:5173).

---

## Utilisation

1. Aller sur `http://localhost:5173`
2. Créer un compte via **S'inscrire**
3. Se connecter
4. Naviguer entre les 3 menus :
   - **Ajout** — formulaire d'ajout de matériel
   - **Liste** — tableau avec modification et suppression
   - **Bilan** — statistiques et histogramme par état

---

## Structure du projet

```
eni-project/
├── backend/
│   ├── Controllers/      # AuthController, VenteController
│   ├── Services/         # Logique métier
│   ├── Repositories/     # Accès base de données (PDO)
│   ├── model/            # Modèles (Materiel)
│   ├── dto/              # VenteDto
│   ├── Middleware/        # Vérification token
│   ├── routes/           # Définition des routes API
│   ├── migration/        # Script SQL
│   └── index.php         # Point d'entrée
│
└── frontend/
    └── src/
        ├── views/        # LoginView, RegisterView, AjoutView, ListeView, BilanView
        ├── stores/       # Pinia (auth, ventes)
        ├── services/     # apiFetch
        ├── models/       # Interfaces TypeScript
        └── router/       # Vue Router
```

---

## API

| Méthode | Route                 | Auth | Description           |
| ------- | --------------------- | ---- | --------------------- |
| POST    | `/api/register`       | Non  | Inscription           |
| POST    | `/api/login`          | Non  | Connexion             |
| GET     | `/api/materiels`      | Oui  | Liste des matériels   |
| POST    | `/api/materiels`      | Oui  | Ajouter un matériel   |
| PUT     | `/api/materiels/{id}` | Oui  | Modifier un matériel  |
| DELETE  | `/api/materiels/{id}` | Oui  | Supprimer un matériel |
| GET     | `/api/bilan`          | Oui  | Bilan par état        |
