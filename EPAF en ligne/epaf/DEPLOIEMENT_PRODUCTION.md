# 🚀 Guide de Déploiement - Module Amendements

## ✅ État du Projet
- **Module**: Amendements (Modification, Prorogation, Annulation)
- **Version**: Production Ready
- **Date**: 5 Novembre 2025
- **Statut**: Prêt pour déploiement

---

## 📋 Prérequis

### Backend (Laravel)
- PHP 8.0+
- Composer installé
- Accès MySQL/MariaDB

### Frontend (Vue.js)
- Node.js 16+ et npm
- Accès au serveur Ubuntu

---

## 🔧 Étapes de Déploiement

### 1️⃣ BACKEND - Migrations et Optimisations

#### Sur le serveur Ubuntu :

```bash
# 1. Se positionner dans le dossier API
cd /chemin/vers/epaf/api

# 2. Exécuter les migrations (dans l'ordre)
php artisan migrate --path=/database/migrations/2025_07_03_151300_create_amendements_table.php
php artisan migrate --path=/database/migrations/2025_11_03_170000_fix_amendements_table_complete.php
php artisan migrate --path=/database/migrations/2025_11_03_171000_make_contrat_id_nullable.php
php artisan migrate --path=/database/migrations/2025_11_03_172000_make_data_fields_nullable.php
php artisan migrate --path=/database/migrations/2025_11_04_145708_create_statut_annule_contrats.php
php artisan migrate --path=/database/migrations/2025_11_05_153624_add_indexes_for_performance_amendements.php

# 3. Vérifier les migrations
php artisan migrate:status

# 4. Vérifier les statuts dans la base de données
php -r "require 'vendor/autoload.php'; require 'bootstrap/app.php'; 
app()->make('Illuminate\Contracts\Console\Kernel')->bootstrap(); 
\$statuts = DB::table('statuts')->whereIn('id', [18,19,20,21,23])->get(['id','nomstatut']); 
foreach(\$statuts as \$s) { echo \"ID: {\$s->id} - {\$s->nomstatut}\n\"; }"

# 5. Nettoyer le cache Laravel
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# 6. Optimiser pour la production
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

#### ⚠️ Vérification des Statuts Requis

Les statuts suivants doivent exister dans la table `statuts` :

| ID | Nom Statut | Entité | Description |
|----|-----------|--------|-------------|
| 18 | ÉLABORÉ | amendements | Amendement créé, non soumis |
| 19 | SOUMIS | amendements | Amendement soumis au partenaire |
| 20 | VALIDÉ | amendements | Amendement validé par le partenaire |
| 21 | REJETÉ | amendements | Amendement rejeté par le partenaire |
| 23 | Annulé | contrats | Contrat annulé (après validation) |

Si ces statuts n'existent pas, les insérer manuellement :

```sql
INSERT INTO statuts (id, nomstatut, statutentite) VALUES
(18, 'ÉLABORÉ', 'amendements'),
(19, 'SOUMIS', 'amendements'),
(20, 'VALIDÉ', 'amendements'),
(21, 'REJETÉ', 'amendements'),
(23, 'Annulé', 'contrats');
```

---

### 2️⃣ FRONTEND - Compilation pour Production

#### ⚠️ **IMPORTANT : Configuration de l'URL de l'API**

Avant de compiler, créer un fichier `.env.production` dans le dossier `frontend` :

```env
VITE_API_URL=http://votre-domaine.com/api
```

**Exemple pour le serveur de production** :
```env
VITE_API_URL=https://epaf.guot.cg/api/public
```

**Pour les tests en local** :
```env
VITE_API_URL=http://127.0.0.1:8000/api
```

#### En local (sur votre machine Windows) :

```powershell
# 1. Se positionner dans le dossier frontend
cd "G:\PROJET 2025\AMENDEMENT EPAF\EPAF en ligne\epaf\frontend"

# 2. Créer le fichier .env.production avec l'URL de l'API de production
# Utiliser notepad ou votre éditeur préféré
notepad .env.production

# 3. Installer les dépendances (si pas déjà fait)
npm install

# 4. Compiler pour la production
npm run build

# 5. Vérifier que le dossier dist a été créé
dir dist
```

#### Sur le serveur Ubuntu :

```bash
# 1. Sauvegarder l'ancienne version (optionnel)
cd /chemin/vers/epaf/frontend
cp -r dist dist_backup_$(date +%Y%m%d_%H%M%S)

# 2. Supprimer l'ancien build
rm -rf dist

# 3. Transférer le nouveau dossier dist depuis votre machine locale
# Utilisez SCP, SFTP, ou votre méthode préférée
# Exemple avec SCP depuis Windows (PowerShell) :
# scp -r "G:\PROJET 2025\AMENDEMENT EPAF\EPAF en ligne\epaf\frontend\dist" utilisateur@serveur:/chemin/vers/epaf/frontend/

# 4. Vérifier les permissions
cd /chemin/vers/epaf/frontend
chmod -R 755 dist
chown -R www-data:www-data dist  # Ajuster selon votre configuration

# 5. Redémarrer le serveur web (si nécessaire)
sudo systemctl reload nginx
# OU
sudo systemctl reload apache2
```

---

### 3️⃣ VÉRIFICATIONS POST-DÉPLOIEMENT

#### ✅ Backend

```bash
# Test de la route amendements
curl -H "Authorization: Bearer YOUR_TOKEN" http://votre-domaine.com/api/amendements

# Test de la route de recherche
curl -H "Authorization: Bearer YOUR_TOKEN" http://votre-domaine.com/api/amendements/rechercher-contrat/NSC100148240723
```

#### ✅ Frontend

1. **Accéder à l'application web**
   - URL : http://votre-domaine.com

2. **Tester le menu Amendements**
   - Connexion avec un utilisateur Assuré (team_id 8)
   - Vérifier l'affichage de la liste des amendements
   - Tester les 3 opérations : Modification, Prorogation, Annulation

3. **Tester le workflow complet**
   - Créer un amendement (statut ÉLABORÉ)
   - Soumettre l'amendement (statut SOUMIS)
   - Se connecter en tant que validateur (partenaire)
   - Valider ou rejeter l'amendement
   - Vérifier la génération du PDF d'avis d'amendement

#### ✅ Performance

```bash
# Vérifier les index créés
php -r "require 'vendor/autoload.php'; require 'bootstrap/app.php'; 
app()->make('Illuminate\Contracts\Console\Kernel')->bootstrap(); 
\$indexes = DB::select('SHOW INDEX FROM amendements'); 
foreach(\$indexes as \$idx) { echo \"Table: {\$idx->Table} | Index: {\$idx->Key_name} | Column: {\$idx->Column_name}\n\"; }"
```

---

## 📊 Checklist de Déploiement

### Backend
- [ ] Migrations exécutées avec succès
- [ ] Statuts 18, 19, 20, 21, 23 présents dans la base
- [ ] Cache Laravel nettoyé
- [ ] Optimisations Laravel appliquées
- [ ] Index de performance créés
- [ ] Routes API accessibles

### Frontend
- [ ] Build réussi sans erreurs
- [ ] Dossier `dist` transféré sur le serveur
- [ ] Permissions correctes sur le dossier `dist`
- [ ] Serveur web redémarré
- [ ] Application accessible

### Tests Fonctionnels
- [ ] Liste des amendements charge rapidement (< 3 secondes)
- [ ] Recherche de contrat fonctionne
- [ ] Création d'amendement (Modification) OK
- [ ] Création de prorogation OK
- [ ] Création d'annulation OK
- [ ] Soumission d'amendement OK
- [ ] Validation d'amendement OK
- [ ] Rejet d'amendement OK
- [ ] PDF d'avis d'amendement généré correctement
- [ ] Contrôle d'accès respecté (ÉLABORÉ, SOUMIS, VALIDÉ)
- [ ] Tableau de comparaison AVANT/APRÈS correct
- [ ] Boutons et thème uniformisés

---

## 🐛 Dépannage

### Erreur 500 sur `/api/amendements`
```bash
# Vérifier les logs Laravel
tail -f storage/logs/laravel.log

# Vérifier que les relations sont chargées
php artisan tinker
>>> \App\Models\Amendement::with('statut','user','contrat')->first();
```

### Erreur 403 sur recherche de contrat
- Vérifier que l'utilisateur a le bon `assure_id`
- Vérifier que le contrat appartient à cet `assure_id`
- Vérifier que le contrat a `statut_id = 10` (Validé)

### Performance lente
```bash
# Vérifier les index
SHOW INDEX FROM amendements;
SHOW INDEX FROM contrats;

# Si manquants, réexécuter la migration d'index
php artisan migrate --path=/database/migrations/2025_11_05_153624_add_indexes_for_performance_amendements.php
```

### PDF ne se génère pas
- Vérifier que l'amendement a `statut_id = 20` (VALIDÉ)
- Vérifier que `NoAmendement` n'est pas `null`
- Vérifier les relations chargées dans `AmendementController::show()`

---

## 📝 Notes Importantes

1. **Données de Test** : Assurez-vous d'avoir des contrats validés pour tester les amendements
2. **Utilisateurs** : Créez des utilisateurs de test pour chaque rôle (Assuré, Partenaire, GUOT)
3. **Sauvegarde** : Faites une sauvegarde complète de la base avant la migration en production
4. **Monitoring** : Surveillez les logs pendant les premières heures après déploiement

---

## 📞 Support

En cas de problème :
1. Vérifier les logs Laravel : `storage/logs/laravel.log`
2. Vérifier les logs du serveur web : `/var/log/nginx/error.log` ou `/var/log/apache2/error.log`
3. Vérifier la console du navigateur (F12) pour les erreurs frontend

---

## 🎉 Déploiement Réussi !

Une fois toutes les vérifications passées, le module Amendements est opérationnel en production ! 🚀

