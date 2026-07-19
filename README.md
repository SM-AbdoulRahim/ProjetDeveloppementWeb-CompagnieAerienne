# ✈️ Air Niger — Application Web de Gestion de Compagnie Aérienne

Application de gestion d'une compagnie aérienne développée dans le cadre du contrôle pratique de Développement Web — 2ITE S2, Université Chouaïb Doukkali, ENSA El Jadida (2025-2026).

---

## 👥 Binôme

- Issaka Yaou Youssouf — [Yaou5](https://github.com/Yaou5)
- Saley Midou Abdoul Rahim — [SM-AbdoulRahim](https://github.com/SM-AbdoulRahim)

---

## 🛠️ Technologies utilisées

**Front-end**
- ReactJS
- Axios
- React Router DOM

**Back-end**
- Laravel 10
- MySQL
- Laravel Sanctum (authentification)

---

## ⚙️ Installation et lancement

### Prérequis
- PHP >= 8.1
- Composer
- Node.js >= 16
- npm
- MySQL / WAMP / XAMPP

### 1. Cloner le projet
```bash
git clone https://github.com/SM-AbdoulRahim/ProjetDeveloppementWeb-CompagnieAerienne.git
```

### 2. Importer la base de données
Importer le fichier `compagnie_aerienne.sql` dans phpMyAdmin.

### 3. Configurer le Back-end
```bash
cd compagnie-aerienne-api-back-end
composer install
cp .env.example .env
php artisan key:generate
```

Modifier le fichier `.env` :
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=compagnie_aerienne
DB_USERNAME=root
DB_PASSWORD=
```

```bash
php artisan migrate
php artisan serve
```

### 4. Configurer le Front-end
```bash
cd compagnie-aerienne-front
npm install
npm start
```

---

## 🌐 Accès

- Front-end : http://localhost:3000
- Back-end : http://localhost:8000

---

## 👤 Comptes de test

| Rôle | Email | Mot de passe |
|------|-------|--------------|
| Admin | dupont@mail.com | 123456 |

---

## 🚀 Fonctionnalités

- Authentification sécurisée multi-rôles (Admin / Utilisateur)
- Recherche de vols par origine, destination et date
- Réservation aller simple et aller retour
- Consultation et annulation de réservations
- Tableau de bord Admin
- CRUD complet des vols
- Gestion des utilisateurs (Admin)
- API RESTful avec Laravel Sanctum
- Séparation front-end / back-end via Axios
