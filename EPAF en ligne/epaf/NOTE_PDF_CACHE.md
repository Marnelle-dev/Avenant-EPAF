# 🔄 Note sur le Cache du PDF d'Amendement

## ⚠️ Problème Signalé

Le PDF continue d'afficher "AVIS D'AMENDEMENT" au lieu du titre dynamique (Modification/Prorogation/Annulation).

---

## ✅ Modifications Déjà Effectuées

Les fichiers suivants ont été modifiés pour afficher le titre dynamique :

1. **`AvisAmendement.vue`** - Ligne 43
2. **`AvisAmendementPDF.vue`** - Ligne 35

Les deux fichiers utilisent maintenant `{{ titreAvis }}` au lieu du titre statique.

---

## 🔍 Causes Possibles

### 1. **Cache du Navigateur**

Le navigateur peut avoir mis en cache l'ancienne version du composant Vue.

**Solution** :
```
1. Ouvrir le navigateur
2. Appuyer sur Ctrl + Shift + Delete (Chrome/Edge) ou Ctrl + Shift + Suppr (Firefox)
3. Cocher "Images et fichiers en cache"
4. Cliquer sur "Effacer les données"
5. Recharger la page avec Ctrl + F5
```

### 2. **Frontend Non Recompilé**

Le dossier `dist` contient encore l'ancienne version.

**Solution** :
```bash
cd "G:\PROJET 2025\AMENDEMENT EPAF\EPAF en ligne\epaf\frontend"

# Supprimer l'ancien build
Remove-Item -Recurse -Force dist

# Recompiler
npm run build

# Transférer le nouveau dist sur le serveur
```

### 3. **Serveur Non Redémarré**

Le serveur web (Nginx/Apache) peut servir une version en cache.

**Solution sur Ubuntu** :
```bash
# Pour Apache
sudo systemctl restart apache2

# Pour Nginx
sudo systemctl restart nginx

# Vider le cache du navigateur Nginx (si configuré)
sudo rm -rf /var/cache/nginx/*
```

### 4. **Service Worker ou Cache Service**

Certaines PWA utilisent des Service Workers qui mettent en cache les ressources.

**Solution** :
```
1. Ouvrir les DevTools (F12)
2. Aller dans "Application" > "Service Workers"
3. Cliquer sur "Unregister" pour chaque service worker
4. Aller dans "Application" > "Storage"
5. Cliquer sur "Clear site data"
6. Recharger la page
```

---

## 🛠️ Procédure de Vérification

### Étape 1 : Vérifier le Code Source

**Fichier** : `epaf/frontend/src/views/amendements/AvisAmendement.vue`

**Ligne 43 doit contenir** :
```vue
<p style='margin-right:0cm; text-align:left;'><b><span lang=EN-US
style='font-size:18.0pt; margin-bottom: 0.1rem'>{{ titreAvis }}</span></b></p>
```

**Et NON PAS** :
```vue
AVIS D'AMENDEMENT FACULTES À L'IMPORTATION
```

### Étape 2 : Vérifier les Computed Properties

**Fichier** : `epaf/frontend/src/views/amendements/AvisAmendement.vue`

**Lignes 483-508 doivent contenir** :
```javascript
// Déterminer le type d'amendement et le titre approprié
const typeAmendement = computed(() => {
    if (!amendement.value?.motif) return 'MODIFICATION';
    
    const motif = amendement.value.motif.toUpperCase();
    
    if (motif.includes('PROROGATION')) {
        return 'PROROGATION';
    } else if (motif.includes('ANNULATION')) {
        return 'ANNULATION';
    } else {
        return 'MODIFICATION';
    }
});

const titreAvis = computed(() => {
    const type = typeAmendement.value;
    
    if (type === 'PROROGATION') {
        return "AVIS DE PROROGATION FACULTES À L'IMPORTATION";
    } else if (type === 'ANNULATION') {
        return "AVIS D'ANNULATION FACULTES À L'IMPORTATION";
    } else {
        return "AVIS DE MODIFICATION FACULTES À L'IMPORTATION";
    }
});
```

### Étape 3 : Recompiler le Frontend

```bash
cd "G:\PROJET 2025\AMENDEMENT EPAF\EPAF en ligne\epaf\frontend"

# Vider le cache npm
npm cache clean --force

# Supprimer node_modules et dist (optionnel, si le problème persiste)
Remove-Item -Recurse -Force node_modules, dist

# Réinstaller (si node_modules supprimé)
npm install

# Compiler pour la production
npm run build

# Vérifier que dist a été créé
dir dist
```

### Étape 4 : Tester en Local (Développement)

```bash
# Démarrer le serveur de développement
npm run dev

# Ouvrir http://localhost:3000
# Créer/Afficher un amendement
# Vérifier le titre du PDF
```

### Étape 5 : Vérifier le Motif de l'Amendement

Le titre dynamique dépend du champ `motif` de l'amendement.

**Exemple de motifs** :
- Modification : `"Modification des données du contrat"`
- Prorogation : `"PROROGATION - Extension du délai"`
- Annulation : `"ANNULATION - Contrat annulé"`

**Vérifier dans la console du navigateur** :
```javascript
// Ouvrir F12 > Console
// Taper :
console.log(amendement.value.motif);

// Le résultat devrait être le motif complet
// Si c'est une prorogation, il devrait contenir "PROROGATION"
```

---

## 📋 Checklist de Résolution

- [ ] Vérifier que `{{ titreAvis }}` est bien dans le template (ligne 43)
- [ ] Vérifier que les computed properties `typeAmendement` et `titreAvis` existent
- [ ] Supprimer le dossier `dist`
- [ ] Recompiler avec `npm run build`
- [ ] Vider le cache du navigateur (Ctrl + Shift + Delete)
- [ ] Recharger la page avec Ctrl + F5
- [ ] Vérifier le motif de l'amendement (doit contenir "PROROGATION" ou "ANNULATION")
- [ ] Tester en créant un nouvel amendement de chaque type
- [ ] Redémarrer le serveur web (Apache/Nginx) si en production

---

## 🎯 Test Final

### Créer 3 Amendements de Test

1. **Modification**
   - Motif : "Test modification valeur"
   - Générer PDF → Titre attendu : "AVIS DE MODIFICATION FACULTES À L'IMPORTATION"

2. **Prorogation**
   - Motif : "PROROGATION - Test extension"
   - Générer PDF → Titre attendu : "AVIS DE PROROGATION FACULTES À L'IMPORTATION"

3. **Annulation**
   - Motif : "ANNULATION - Test annulation"
   - Générer PDF → Titre attendu : "AVIS D'ANNULATION FACULTES À L'IMPORTATION"

---

## 🚨 Si le Problème Persiste

Si après toutes ces étapes le PDF affiche toujours "AVIS D'AMENDEMENT" :

1. **Vérifier le fichier source sur le serveur** :
   ```bash
   cat /var/www/epaf/frontend/dist/assets/index-*.js | grep "AVIS D'AMENDEMENT"
   ```

2. **Inspecter l'élément dans le navigateur** :
   - Clic droit sur le titre du PDF
   - "Inspecter l'élément"
   - Vérifier si `{{ titreAvis }}` est bien remplacé par le titre

3. **Vérifier la version de Vue.js** :
   ```javascript
   // Console du navigateur
   console.log(Vue.version);
   ```

---

## ✅ Confirmation que le Code est Correct

Les modifications ont été vérifiées et sont correctes dans les fichiers suivants :

- ✅ `AvisAmendement.vue` - Titre dynamique implémenté
- ✅ `AvisAmendementPDF.vue` - Titre dynamique implémenté
- ✅ Computed properties `typeAmendement` et `titreAvis` créées
- ✅ Aucune erreur de linting

**Le problème est très probablement lié au cache du navigateur ou au fait que le frontend n'a pas été recompilé.**

---

## 🔧 Solution Rapide

```bash
# 1. Recompiler le frontend
cd "G:\PROJET 2025\AMENDEMENT EPAF\EPAF en ligne\epaf\frontend"
npm run build

# 2. Vider le cache du navigateur
# Ctrl + Shift + Delete → Cocher "Images et fichiers en cache" → Effacer

# 3. Recharger la page
# Ctrl + F5

# 4. Tester en créant un nouvel amendement
```

---

**Si vous avez suivi toutes ces étapes et que le problème persiste, merci de fournir :**
1. Une capture d'écran du PDF généré
2. Le contenu du champ `motif` de l'amendement (visible dans la console : `console.log(amendement.value.motif)`)
3. La version du navigateur utilisé

---

**Développé avec ❤️ pour Owen Paye 2.0 v3 - République du Congo 🇨🇬**

