/backend
  ├─ app/
  ├─ routes/
  ├─ ...
  └─ README.md  <-- README principal ici
/frontend
  ├─ src/
  ├─ public/
  └─ (README optionnel)
 

# JobBoard - Système de Gestion des Offres et Candidatures

## 1️⃣ Description

JobBoard est une application web permettant :
- La gestion des offres d’emploi (CRUD pour les admins)
- La consultation des offres pour les candidats
- La soumission et le suivi des candidatures
- La gestion des statuts des candidatures pour les admins

**Stack technique :**
- Backend : Laravel 10, MySQL
- Frontend : React, Tailwind CSS, React Router, Axios
- Authentification : JWT via Laravel Sanctum
- Documentation API : Markdown / Postman

---

## 2️⃣ Installation et Configuration

### Backend (Laravel)

1. Cloner le dépôt :  
```bash
git clone <URL_DU_DEPOT>
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
cd ../frontend
npm install
npm run dev

3️⃣ Fonctionnalités
Pour les utilisateurs :

Consulter les offres d’emploi

Postuler à une offre

Voir ses candidatures et leur statut

Pour les admins :

Créer, modifier et supprimer des offres

Voir toutes les candidatures

Mettre à jour le statut des candidatures

4️⃣ Documentation API
Jobs
GET /api/jobs

Récupère toutes les offres

Auth : Bearer token (optionnel)

POST /api/jobs

Crée une offre (admin)

Body JSON :

{
  "title": "Développeur React",
  "company": "TechCorp",
  "location": "Cotonou",
  "description": "Développement front-end",
  "salary_min": 200000,
  "salary_max": 400000,
  "published_at": "2025-11-06"
}

PUT /api/jobs/{id}

Modifie une offre (admin)

Body JSON : identique à POST

DELETE /api/jobs/{id}

Supprime une offre (admin)

Applications / Candidatures
GET /api/jobs/{id}/applications

Récupère toutes les candidatures pour une offre

PATCH /api/applications/{id}

Met à jour le statut d’une candidature (admin)

Body JSON :

{
  "status": "reviewed"
}


Status possibles : submitted, reviewed, rejected

Authentification
POST /api/register

Inscription d’un utilisateur

Body JSON :

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password",
  "password_confirmation": "password"
}

POST /api/login

Connexion

Body JSON :

{
  "email": "john@example.com",
  "password": "password"
}


Retourne un token Bearer

POST /api/logout

Déconnexion (auth token requis)

5️⃣ Notes

Utiliser un client HTTP (Postman ou Insomnia) pour tester les endpoints

Tous les endpoints nécessitant une authentification doivent inclure le Bearer token dans l’en-tête Authorization

Le frontend React consomme ces endpoints avec Axios

6️⃣ Documentation Postman

JobBoard © 2025 - Projet de Développement Web
