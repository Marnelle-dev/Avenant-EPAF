# 🔧 Résolution de l'Erreur 500 lors de la Connexion

## ❌ Problème Rencontré

Lors du déploiement du build frontend, une erreur 500 apparaît lors de la tentative de connexion :

```
AxiosError: Request failed with status code 500
```

## 🔍 Diagnostic

Le problème vient généralement de l'une des causes suivantes :

### 1️⃣ **URL de l'API non configurée**

Le fichier `.env.production` n'existe pas ou la variable `VITE_API_URL` n'est pas définie.

**Solution** :
Créer le fichier `.env.production` dans le dossier `frontend` :

```env
VITE_API_URL=https://epaf.guot.cg/api/public
```

Ou pour les tests en local :

```env
VITE_API_URL=http://127.0.0.1:8000/api
```

### 2️⃣ **Cache Laravel non nettoyé**

Le cache Laravel peut contenir des anciennes configurations.

**Solution** :
```bash
cd /chemin/vers/epaf/api
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### 3️⃣ **Problème CORS**

Le serveur Laravel n'autorise pas les requêtes depuis le domaine frontend.

**Solution** :
Vérifier le fichier `api/config/cors.php` :

```php
return [
    'paths' => ['api/*', 'sanctum/csrf-cookie'],
    'allowed_methods' => ['*'],
    'allowed_origins' => ['*'], // ou spécifier les domaines autorisés
    'allowed_origins_patterns' => [],
    'allowed_headers' => ['*'],
    'exposed_headers' => [],
    'max_age' => 0,
    'supports_credentials' => true,
];
```

### 4️⃣ **Serveur Laravel non démarré**

Le serveur backend n'est pas actif.

**Solution** :

**En local (pour tests)** :
```bash
cd "G:\PROJET 2025\AMENDEMENT EPAF\EPAF en ligne\epaf\api"
php artisan serve
```

**En production (Ubuntu)** :
Vérifier que Nginx ou Apache pointe vers le bon dossier `public` et que PHP-FPM est actif :

```bash
sudo systemctl status nginx
sudo systemctl status php8.0-fpm  # ou php7.4-fpm selon votre version
```

### 5️⃣ **Base de données non accessible**

Le fichier `.env` du backend pointe vers une base de données incorrecte.

**Solution** :
Vérifier le fichier `api/.env` :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nom_de_votre_base
DB_USERNAME=votre_utilisateur
DB_PASSWORD=votre_mot_de_passe
```

Tester la connexion :
```bash
php artisan tinker
>>> DB::connection()->getPdo();
```

---

## ✅ Checklist de Résolution

### Frontend

- [ ] Fichier `.env.production` créé avec `VITE_API_URL` correct
- [ ] Build recompilé après ajout du `.env.production` (`npm run build`)
- [ ] Dossier `dist` transféré sur le serveur
- [ ] Serveur web (Nginx/Apache) redémarré

### Backend

- [ ] Cache Laravel nettoyé
- [ ] Fichier `.env` configuré correctement
- [ ] Base de données accessible
- [ ] Serveur Laravel actif (artisan serve ou PHP-FPM)
- [ ] CORS configuré pour autoriser le frontend
- [ ] Migrations exécutées avec succès

---

## 🧪 Tests de Validation

### 1. Tester l'API directement

```bash
# Depuis PowerShell ou terminal
curl -X POST http://127.0.0.1:8000/api/login -H "Content-Type: application/json" -d "{\"email\":\"votre@email.com\",\"password\":\"votrepassword\"}"
```

### 2. Vérifier les logs Laravel

```bash
# Windows PowerShell
Get-Content "G:\PROJET 2025\AMENDEMENT EPAF\EPAF en ligne\epaf\api\storage\logs\laravel.log" -Tail 50

# Ubuntu
tail -f /chemin/vers/epaf/api/storage/logs/laravel.log
```

### 3. Tester depuis la console du navigateur

Ouvrir la console (F12) et exécuter :

```javascript
fetch('http://127.0.0.1:8000/api/amendements', {
  headers: {
    'Authorization': 'Bearer VOTRE_TOKEN',
    'Content-Type': 'application/json'
  }
})
.then(res => res.json())
.then(data => console.log(data))
.catch(err => console.error(err));
```

---

## 📝 Procédure Complète de Résolution

### Étape 1 : Créer le fichier `.env.production`

```powershell
cd "G:\PROJET 2025\AMENDEMENT EPAF\EPAF en ligne\epaf\frontend"
notepad .env.production
```

Ajouter :
```env
VITE_API_URL=http://127.0.0.1:8000/api
```

### Étape 2 : Recompiler le frontend

```powershell
npm run build
```

### Étape 3 : Nettoyer le cache backend

```powershell
cd "G:\PROJET 2025\AMENDEMENT EPAF\EPAF en ligne\epaf\api"
php artisan cache:clear
php artisan config:clear
```

### Étape 4 : Démarrer le serveur Laravel (si test en local)

```powershell
php artisan serve
```

### Étape 5 : Tester la connexion

- Ouvrir le navigateur à l'adresse du frontend (ex: `http://localhost:3000` en dev, ou l'URL de prod)
- Tenter de se connecter
- Vérifier la console (F12) pour les détails de l'erreur

---

## 🚨 Erreurs Fréquentes et Solutions

### Erreur : "Network Error"
- **Cause** : Le serveur backend n'est pas accessible
- **Solution** : Vérifier que le serveur Laravel est démarré et que l'URL dans `.env.production` est correcte

### Erreur : "CORS policy"
- **Cause** : Le backend refuse les requêtes depuis le frontend
- **Solution** : Configurer CORS dans `api/config/cors.php`

### Erreur : "SQLSTATE[HY000] [2002]"
- **Cause** : La base de données n'est pas accessible
- **Solution** : Vérifier les paramètres DB dans `api/.env` et que MySQL/MariaDB est actif

### Erreur : "Class not found"
- **Cause** : Autoload de Composer non à jour
- **Solution** : 
```bash
cd api
composer dump-autoload
```

---

## 📞 Si le Problème Persiste

1. **Vérifier les logs complets** :
   ```bash
   Get-Content storage/logs/laravel.log -Tail 100
   ```

2. **Activer le mode debug** :
   Dans `api/.env` :
   ```env
   APP_DEBUG=true
   ```

3. **Tester l'API avec Postman ou Insomnia** pour isoler si le problème vient du frontend ou du backend

4. **Vérifier les permissions** :
   ```bash
   # Ubuntu
   chmod -R 775 storage bootstrap/cache
   chown -R www-data:www-data storage bootstrap/cache
   ```

---

## ✅ Configuration Finale Validée

Une fois tous les tests passés :

1. Désactiver le mode debug :
   ```env
   APP_DEBUG=false
   ```

2. Optimiser Laravel pour la production :
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

3. Vérifier que l'application fonctionne correctement en production

---

**Date de résolution** : 5 Novembre 2025  
**Module** : Amendements (Modification, Prorogation, Annulation)  
**Statut** : ✅ Résolu

