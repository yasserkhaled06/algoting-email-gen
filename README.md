# Web Antigravity — Guide de Déploiement Local

Ce projet comprend un backend **Laravel 11** (API) et un frontend **React 18** (Vite).

## 1. Backend (Laravel)

### Prérequis
- PHP 8.2+ (avec extensions BCMath, CType, Fileinfo, JSON, Mbstring, OpenSSL, PDO, Tokenizer, XML)
- MySQL 8.0+
- Composer

### Installation
1. `cd backend`
2. `composer install`
3. Configurez votre `.env` (DB_DATABASE=web_antigravity, etc.)
4. `php artisan key:generate`
5. `php artisan migrate --seed` (Ceci crée l'admin : **admin@antigravity.fr** / **secret123**)
6. `php artisan serve` (L'API tournera sur http://127.0.0.1:8000)

### Background Workers
- **Queue** : `php artisan queue:work`
- **Scheduler** (pour les relances J+2/7/21) : `php artisan schedule:run` (à lancer chaque minute via Cron ou manuellement avec `php artisan reminders:process`)

---

## 2. Frontend (React)

### Prérequis
- Node.js 20+
- npm / yarn

### Installation
1. `cd frontend`
2. `npm install`
3. Vérifiez le fichier `.env` (`VITE_API_URL=http://127.0.0.1:8000/api`)
4. `npm run dev` (L'application sera accessible sur http://localhost:5173)

---

## 3. Identifiants de Test
- **Email** : `admin@antigravity.fr`
- **Mot de passe** : `secret123`

---

## 4. Fonctionnalités Clés
- **CRM** : Gestion des leads, appels, et rendez-vous.
- **Automatisation** : Envoi d'email post-appel immédiat + relances automatiques programmées.
- **Templates** : Système de templates dynamiques avec variables `{{first_name}}`, etc.
- **Timeline** : Journal d'activité complet pour chaque lead.
- **RGPD** : Gestion du consentement et anonymisation.
