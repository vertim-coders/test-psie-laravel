# Documentation API - JobBoard

Ce fichier documente les endpoints de l’API JobBoard.  
Toutes les routes nécessitent un **Bearer token** si l’utilisateur est connecté (sauf les routes publiques).

---

## 1️⃣ Authentification

### POST /api/login
- **Description** : Connecte un utilisateur.
- **Body JSON** :
```json
{
  "email": "user@example.com",
  "password": "password123"
}
Réponse :

json
Copier le code
{
  "token": "votre_token",
  "user": {
    "id": 1,
    "name": "Nom de l'utilisateur",
    "role": "user"
  }
}
POST /api/register
Description : Crée un compte utilisateur.

Body JSON :

json
Copier le code
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
Réponse : L’objet utilisateur créé.

2️⃣ Jobs
GET /api/jobs
Description : Récupère toutes les offres.

Auth : Optionnel.

Réponse :

json
Copier le code
[
  {
    "id": 1,
    "title": "Développeur React",
    "company": "TechCorp",
    "location": "Cotonou",
    "description": "Développement front-end",
    "salary_min": 200000,
    "salary_max": 400000,
    "published_at": "2025-11-06"
  }
]
POST /api/jobs
Description : Crée une offre (admin uniquement).

Auth : Bearer token.

Body JSON :

json
Copier le code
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
Description : Met à jour une offre (admin).

Auth : Bearer token.

Body JSON : Même structure que POST.

DELETE /api/jobs/{id}
Description : Supprime une offre (admin).

Auth : Bearer token.

3️⃣ Candidatures (Applications)
GET /api/jobs/{id}/applications
Description : Récupère les candidatures pour une offre.

Auth : Bearer token.

PATCH /api/applications/{id}
Description : Met à jour le statut d’une candidature.

Auth : Bearer token.

Body JSON :

json
Copier le code
{
  "status": "reviewed"
}
Statuts possibles : submitted, reviewed, rejected.

