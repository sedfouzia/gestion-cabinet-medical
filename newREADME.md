# 🏥 Gestion Cabinet Médical

> Application web de gestion d'un cabinet médical — Projet de synthèse

[![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://mysql.com)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-563D7C?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com)

---

## 📌 Présentation

Application web complète permettant la gestion d'un cabinet médical : patients, médecins, rendez-vous, ordonnances et facturation.  
Développée dans le cadre du **Projet de Synthèse** de 3ème année à l'**ISTA NTIC Tanger**.

---

## ✨ Fonctionnalités

- 👤 Gestion des **patients** (ajout, modification, suppression)
- 🩺 Gestion des **médecins**
- 📅 Gestion des **rendez-vous**
- 📋 Gestion des **ordonnances**
- 💰 Gestion des **factures**
- 📊 **Tableau de bord** avec statistiques
- 🔐 Authentification et gestion des **rôles** (admin, médecin)

---

## 🛠️ Technologies utilisées

| Couche | Technologie |
|--------|------------|
| Backend | Laravel (PHP) |
| Base de données | MySQL |
| Frontend | Blade, Bootstrap |
| Authentification | Laravel Sanctum |
| Build | Vite, Node.js |

---

## 🚀 Installation

### Prérequis
- PHP >= 8.0
- Composer
- MySQL
- Node.js & NPM

### Étapes

```bash
# 1. Cloner le projet
git clone https://github.com/sedfouzia/gestion-cabinet-medical.git
cd gestion-cabinet-medical

# 2. Installer les dépendances PHP
composer install

# 3. Installer les dépendances JS
npm install && npm run dev

# 4. Configurer l'environnement
cp .env.example .env
php artisan key:generate

# 5. Configurer la base de données dans .env
DB_DATABASE=cabinet_medical
DB_USERNAME=root
DB_PASSWORD=

# 6. Migrer la base de données
php artisan migrate

# 7. Lancer le serveur
php artisan serve
```

L'application sera accessible sur : **http://localhost:8000**

---

## 🎓 Informations académiques

| | |
|---|---|
| 🏫 **École** | ISTA NTIC Tanger |
| 📚 **Filière** | Développement Web Full Stack |
| 🎓 **Niveau** | 3ème Année |
| 🕐 **Cours** | Cours du Soir |
| 📁 **Type** | Projet de Synthèse |

---

## 👤 Auteur

**sedfouzia** — [github.com/sedfouzia](https://github.com/sedfouzia)

---

## 📄 Licence

Ce projet est réalisé à des fins académiques — ISTA NTIC Tanger © 2026
