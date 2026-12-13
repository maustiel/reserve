# La Réserve — Gestion du prêt de matériel pédagogique (IFOSUP Wavre)

Application web interne de gestion des prêts de matériel pédagogique conçue pour l'**IFOSUP Wavre** (local **A.04**).

Elle permet aux **emprunteurs** (étudiants et membres du personnel) de consulter le matériel disponible le jour même et de suivre leurs prêts, et au **responsable matériel** (Luc Vandamme) de gérer l'inventaire, les comptes utilisateurs, les remises, les prolongations, les retours avec constats photo et les fiches imprimables.

---

## Stack technique

- **Back-end :** PHP 8.3+, Laravel 13, Inertia.js (Laravel v3), Laravel Fortify
- **Front-end :** Vue 3 (`<script setup lang="ts">`), Inertia.js, TypeScript, Tailwind CSS, Lucide Icons
- **Base de données :** SQLite en local / Turso (libSQL) en production
- **Stockage des photos :** disque `public` en local / Backblaze B2 (S3) en production
- **Qualité & tests :** Vite+ (`vp check`, `vue-tsc`), Laravel Pint, Larastan (PHPStan), Pest 5

---

## Règles métier principales

1. **Emprunt du jour uniquement :** pas de réservation à l'avance ; seules les demandes sur un appareil disponible le jour même sont acceptées, avec un seul prêt ouvert par appareil.
2. **Durée maximale :**
    - **Étudiants :** 5 jours ouvrables maximum.
    - **Personnel / Professeurs :** 10 jours ouvrables maximum.
3. **Prolongation unique :** un prêt actif (non en retard) peut être prolongé une seule fois par le responsable avant son échéance.
4. **Blocage en cas de retard :** un emprunteur ayant un prêt en retard ne peut pas introduire de nouvelle demande tant que le matériel n'est pas restitué.
5. **Constats photo & double signature :**
    - **À la remise :** vérification des accessoires, photo de départ et validation des signatures (emprunteur + responsable).
    - **Au retour :** comparaison avec le constat de départ, photo de retour et double signature. Si l'appareil est déclaré abîmé (`damaged`), il passe automatiquement hors service.

---

## Rôles et fonctionnalités

### Pages publiques

- **Accueil (`/`) :** présentation du service, compteur en direct des appareils disponibles et aperçu du catalogue.
- **À propos (`/a-propos`) :** fonctionnement du prêt en 4 étapes et informations pratiques (local A.04).
- **Mentions légales (`/mentions-legales`) :** cadre pédagogique, politique RGPD, cookies techniques et propriété intellectuelle.

### Espace Emprunteur (`role: borrower`)

- **Catalogue (`/borrower/catalog`) :** consultation des appareils disponibles aujourd'hui et soumission d'une demande de prêt.
- **Mes prêts (`/borrower/loans`) :** suivi des demandes en attente, prêts en cours, retards et historique.
- **Fiche de prêt (`/borrower/loans/{loan}`) :** consultation et impression de sa propre fiche officielle avec les constats de départ et de retour (accès strictement limité à ses propres prêts).

### Espace Responsable (`role: manager`)

- **Tableau de bord (`/manager/dashboard`) :** vue d'ensemble des prêts actifs, retards par catégorie et prolongations.
- **Inventaire (`/manager/equipment`) :** ajout, modification, mise hors service d'appareils et export CSV (`/manager/equipment/export`).
- **Remises (`/manager/handovers`) :** validation des demandes et enregistrement du constat de départ avec photo.
- **Retours (`/manager/returns`) :** clôture des prêts actifs avec constat de retour et photo.
- **Fiches de prêt (`/manager/loans` & `/manager/loans/{loan}/sheet`) :** consultation et impression des fiches officielles complètes.
- **Emprunteurs (`/manager/borrowers`) :** création et suppression des comptes étudiants et personnel.

---

## Installation en local

### Prérequis

- PHP 8.3+ avec les extensions SQLite et GD/Imagick
- Composer
- Node.js et npm

### Étapes d'installation

1. **Cloner le dépôt et installer les dépendances :**

    ```bash
    git clone [https://github.com/maustiel/reserve](https://github.com/maustiel/reserve)
    cd reserve
    composer install
    npm install
    ```

2. **Configurer l'environnement et la base de données SQLite :**

    ```bash
    cp .env.example .env
    php artisan key:generate
    php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
    php artisan migrate --seed
    ```

3. **Créer le lien symbolique pour l'affichage des photos de constats :**

    ```bash
    php artisan storage:link
    ```

4. **Démarrer les serveurs de développement :**
    ```bash
    composer run dev
    ```
    _(Ou séparément `php artisan serve` et `npm run dev`.)_

---

## Accès en ligne & comptes de démonstration

- **Adresse de l'application :** https://reserve-1-lpz7.onrender.com
  _(Note : sur l'offre gratuite Render, le service se met en veille après 15 minutes d'inactivité ; le premier chargement peut prendre environ 1 minute.)_

### Comptes de démonstration (`DatabaseSeeder`)

Mot de passe commun à tous les comptes : `password`

| Rôle                        | Nom           | E-mail                    | Qualité / Service                                 |
| :-------------------------- | :------------ | :------------------------ | :------------------------------------------------ |
| **Responsable (`manager`)** | Luc Vandamme  | `luc.vandamme@ifosup.be`  | Réserve matériel (Local A.04)                     |
| **Emprunteur (`student`)**  | Manon Lejeune | `manon.lejeune@ifosup.be` | BES Webdev 2e                                     |
| **Emprunteur (`student`)**  | Mamadou Sow   | `mamadou.sow@ifosup.be`   | BES Webdev 2e (prêt actif `2026-088` sur `PC-07`) |
| **Emprunteur (`staff`)**    | Jonas Mertens | `jonas.mertens@ifosup.be` | Enseignant                                        |

L'inventaire initial contient 12 appareils répartis sur 6 catégories (**Portable**, **Caméra**, **Trépied**, **Arduino**, **Micro**, **Projecteur**).

---

## Qualité de code et tests

Avant chaque commit ou merge, exécutez la suite complète de vérification :

```bash
# Formatage automatique PHP
composer lint

# Vérification complète (formatage front, TypeScript, Pint, PHPStan, Pest)
composer ci:check
```

---

## Répartition des fonctionnalités

| Module / Fonctionnalité                                                              | Responsable    |
| :----------------------------------------------------------------------------------- | :------------- |
| **Socle, design IFOSUP & pages publiques** (Accueil, À propos, Mentions légales)     | Maurine & Sara |
| **Tableau de bord responsable & prolongations** (`/manager/dashboard`)               | Maurine        |
| **Gestion des comptes emprunteurs** (création, suppression sécurisée, historique)    | Maurine        |
| **Remises de matériel & suivi emprunteur** (`/manager/handovers`, `/borrower/loans`) | Maurine        |
| **Fiches de prêt imprimables** (responsable & emprunteur avec double constat)        | Maurine        |
| **Gestion de l'inventaire & export CSV** (`/manager/equipment`, export)              | Sara           |
| **Catalogue & demandes de prêt** (`/borrower/catalog`, règles métier)                | Sara           |
| **Retours de matériel & constats photo** (`/manager/returns`)                        | Sara           |

---

## Équipe & contexte pédagogique

Projet réalisé dans le cadre de la formation à l'**IFOSUP Wavre** en webdevelopper.

- **Développement :** Maurine & Sara
- **Référent matériel (Local A.04) :** Luc Vandamme
