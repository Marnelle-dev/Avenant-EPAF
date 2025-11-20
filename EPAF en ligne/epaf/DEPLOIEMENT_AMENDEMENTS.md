# 🚀 GUIDE DE DÉPLOIEMENT - MODULE AMENDEMENTS

## ✅ CHECKLIST AVANT DÉPLOIEMENT

### 📦 **1. COMPILATION FRONTEND (OBLIGATOIRE)**

```bash
cd epaf/frontend
npm run build
```

**Ce qui est compilé** :
- ✅ Tous les composants Vue.js (`.vue`)
- ✅ JavaScript optimisé et minifié
- ✅ CSS compilé
- ✅ Assets optimisés
- ✅ Sortie dans `/dist`

---

### 🗄️ **2. MIGRATIONS DE BASE DE DONNÉES**

Sur le serveur Ubuntu, exécuter :

```bash
cd /chemin/vers/epaf/api
php artisan migrate
```

**Migrations à exécuter** :
1. ✅ `2025_11_04_145708_create_statut_annule_contrats.php` - Statut "Annulé" (ID 23)
2. ✅ `2025_11_05_153624_add_indexes_for_performance_amendements.php` - Index de performance

---

### 📂 **3. FICHIERS À TRANSFÉRER SUR LE SERVEUR**

#### **Backend (Laravel)** :
```
epaf/api/
├── app/Http/Controllers/Api/AmendementController.php ⭐ MODIFIÉ
├── routes/api.php ⭐ MODIFIÉ
├── database/migrations/
│   ├── 2025_11_04_145708_create_statut_annule_contrats.php ⭐ NOUVEAU
│   └── 2025_11_05_153624_add_indexes_for_performance_amendements.php ⭐ NOUVEAU
└── [Documentation optionnelle]
    ├── AMENDEMENT_WORKFLOW.md
    ├── GUIDE_AMENDEMENTS.md
    ├── PRIMES_ET_AMENDEMENTS.md
    └── OPTIMISATIONS_PERFORMANCES.md
```

#### **Frontend (Vue.js)** :
```
epaf/frontend/
├── dist/ ⭐ À COMPILER ET TRANSFÉRER
├── src/
│   ├── views/amendements/
│   │   ├── Amendement.vue ⭐ MODIFIÉ
│   │   ├── AmendementShow.vue ⭐ MODIFIÉ
│   │   ├── CreateAmendement.vue (déjà existant)
│   │   ├── AvisAmendement.vue ⭐ NOUVEAU
│   │   ├── ProrogationAmendement.vue ⭐ NOUVEAU
│   │   └── AnnulationAmendement.vue ⭐ NOUVEAU
│   ├── composables/
│   │   └── amendements.js ⭐ MODIFIÉ
│   └── router/
│       └── index.js ⭐ MODIFIÉ
```

---

## 🔧 **PROCÉDURE DE DÉPLOIEMENT**

### **ÉTAPE 1 : Compilation locale**

```bash
# Sur votre machine Windows
cd "G:\PROJET 2025\AMENDEMENT EPAF\EPAF en ligne\epaf\frontend"
npm run build
```

Cela va créer le dossier `/dist` avec tous les fichiers compilés.

---

### **ÉTAPE 2 : Transfert vers le serveur**

**Option A : Via Git (recommandé)**
```bash
# Sur votre machine
git add .
git commit -m "feat: Module amendements complet (Modification, Prorogation, Annulation) + Optimisations performances"
git push origin main

# Sur le serveur Ubuntu
cd /var/www/epaf  # (ou votre chemin)
git pull origin main
```

**Option B : Via FTP/SFTP**
- Transférer le dossier `frontend/dist/` compilé
- Transférer les fichiers backend modifiés

---

### **ÉTAPE 3 : Sur le serveur Ubuntu**

```bash
# 1. Aller dans le dossier API
cd /var/www/epaf/api  # Ajuster selon votre installation

# 2. Installer les dépendances (si nouvelles)
composer install --no-dev --optimize-autoloader

# 3. Effacer les caches Laravel
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# 4. Optimiser Laravel pour production
php artisan config:cache
php artisan route:cache

# 5. Exécuter les migrations
php artisan migrate

# 6. Vérifier les permissions
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

---

### **ÉTAPE 4 : Configuration Nginx/Apache**

**Si vous utilisez Nginx** :
```nginx
server {
    listen 80;
    server_name epaf.guot.cg;
    
    root /var/www/epaf/frontend/dist;
    index index.html;
    
    # Frontend (Vue.js)
    location / {
        try_files $uri $uri/ /index.html;
    }
    
    # API (Laravel)
    location /api {
        alias /var/www/epaf/api/public;
        try_files $uri $uri/ /api/index.php?$query_string;
        
        location ~ \.php$ {
            include fastcgi_params;
            fastcgi_pass unix:/var/run/php/php8.0-fpm.sock;
            fastcgi_param SCRIPT_FILENAME /var/www/epaf/api/public/index.php;
        }
    }
}
```

Recharger Nginx :
```bash
sudo nginx -t
sudo systemctl reload nginx
```

---

### **ÉTAPE 5 : Vérification**

```bash
# 1. Vérifier les logs Laravel
tail -f /var/www/epaf/api/storage/logs/laravel.log

# 2. Tester l'API
curl -X GET https://epaf.guot.cg/api/amendements \
  -H "Authorization: Bearer VOTRE_TOKEN"

# 3. Vérifier que le frontend est servi
curl -I https://epaf.guot.cg
```

---

## 📋 **VÉRIFICATIONS POST-DÉPLOIEMENT**

### **1. Base de données**
```sql
-- Vérifier le statut Annulé
SELECT * FROM statuts WHERE id = 23;

-- Vérifier les index
SHOW INDEX FROM amendements;
SHOW INDEX FROM contrats;

-- Vérifier les amendements
SELECT COUNT(*) FROM amendements;
```

### **2. Fonctionnalités**
- [ ] Menu "Nouvelle Opération" affiche 3 options
- [ ] Création d'une modification
- [ ] Création d'une prorogation (contrat non expiré)
- [ ] Création d'une annulation
- [ ] Soumission d'un amendement
- [ ] Validation d'un amendement (avec validateur)
- [ ] Rejet d'un amendement
- [ ] PDF Avis d'amendement
- [ ] Recalcul automatique de la prime

### **3. Performances**
- [ ] Liste des amendements < 1s
- [ ] Recherche < 0.5s
- [ ] Pas d'erreur 500 dans les logs

---

## ⚠️ **POINTS D'ATTENTION**

### **1. Variables d'environnement**

Vérifier que `.env` sur le serveur contient :
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://epaf.guot.cg

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=epaf_db
DB_USERNAME=votre_user
DB_PASSWORD=votre_password
```

### **2. Permissions**

```bash
sudo chown -R www-data:www-data /var/www/epaf
sudo chmod -R 775 /var/www/epaf/api/storage
sudo chmod -R 775 /var/www/epaf/api/bootstrap/cache
```

### **3. PHP Extensions**

Vérifier que ces extensions sont activées :
```bash
php -m | grep -E "pdo|mysql|json|mbstring|openssl|tokenizer|xml|ctype"
```

---

## 🔄 **COMMANDES RAPIDES**

### **Build frontend uniquement**
```bash
cd epaf/frontend
npm run build
```

### **Clear tous les caches**
```bash
cd epaf/api
php artisan optimize:clear
```

### **Redémarrer les services**
```bash
sudo systemctl restart nginx
sudo systemctl restart php8.0-fpm  # Ou php8.1-fpm selon votre version
```

---

## 📝 **RÉSUMÉ : CE QU'IL FAUT FAIRE**

```bash
# 1. SUR VOTRE MACHINE WINDOWS
cd "G:\PROJET 2025\AMENDEMENT EPAF\EPAF en ligne\epaf\frontend"
npm run build

# 2. TRANSFÉRER LES FICHIERS (Git ou FTP)
# - Backend : fichiers PHP modifiés
# - Frontend : dossier /dist compilé
# - Migrations : nouvelles migrations

# 3. SUR LE SERVEUR UBUNTU
cd /var/www/epaf/api
composer install --no-dev --optimize-autoloader
php artisan migrate
php artisan optimize
sudo systemctl reload nginx
```

---

**C'est tout ! Le déploiement devrait être simple et rapide.** 🚀

