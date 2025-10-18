# Déploiement gratuit sur Render + Workflow Git

Ce projet est **PHP (Apache)**, dockerisé pour Render (pas Node).
Les pages sont dynamiques (login, formulaires, admin, emails).

## 1) Préparer le repo Git
```bash
git init
git branch -M main
git add .
git commit -m "Initial commit: Tunivisions Pre-Event Secure v2"
git remote add origin https://github.com/<ton-user>/<ton-repo>.git
git push -u origin main
```

## 2) Relier à Render (Free)
- Render → New → **Web Service** → Connect repository
- Il détecte **render.yaml** → déploie avec le **Dockerfile** (Apache+PHP).
- Dans **Environment**, ajoute les variables SMTP :
  - `SMTP_ENABLED=1`
  - `SMTP_HOST`, `SMTP_USER`, `SMTP_PASS`
  - `SMTP_PORT=587`, `SMTP_SECURE=tls`
  - (optionnel) `SMTP_FROM`, `SMTP_FROM_NAME`, `SMTP_TO`

> ⚠️ Sur le plan gratuit, le disque est **éphémère** : les fichiers dans `storage/` peuvent disparaître après un redeploy.
> Pour la démo, c’est OK. Pour la prod, ajoute un **Persistent Disk** (feature payante).

## 3) Mettre à jour ton site via Git
```bash
git add -A
git commit -m "feat: mise à jour styles / contenu"
git push
```

## 4) URLs principales
- Accueil : `/foundation.php`
- Admin : `/admin/login.php` → **admin / admin321**
- Club : `/club/login.php` → test: **esprit / test123**
- Mot de passe oublié (Club) : `/club/forgot.php`

## 5) Dev local
```bash
composer install
cp .env.example .env
php -S localhost:8000 -t public
```
Visite `http://localhost:8000/foundation.php`.
