# 📄 Titres Dynamiques des Avis d'Amendement

## 📅 Date : 5 Novembre 2025
## ✅ Statut : **IMPLÉMENTÉ**

---

## 🎯 Objectif

Les PDF d'avis d'amendement doivent afficher un titre différent selon le type d'opération effectuée :

| Type d'Amendement | Titre du PDF |
|-------------------|--------------|
| **Modification** | AVIS DE MODIFICATION FACULTES À L'IMPORTATION |
| **Prorogation** | AVIS DE PROROGATION FACULTES À L'IMPORTATION |
| **Annulation** | AVIS D'ANNULATION FACULTES À L'IMPORTATION |

---

## 🔍 Logique de Détection

Le type d'amendement est déterminé à partir du champ `motif` de l'amendement :

```javascript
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
```

### Détection basée sur le motif

Lorsqu'un amendement est créé :

1. **Modification** : Le motif est libre, entré par l'utilisateur (ex: "Modification des données du contrat")
2. **Prorogation** : Le motif commence par `"PROROGATION - "` (défini dans `AmendementController::proroger()`)
3. **Annulation** : Le motif commence par `"ANNULATION - "` (défini dans `AmendementController::annuler()`)

---

## 🛠️ Implémentation

### Fichiers Modifiés

#### 1. `epaf/frontend/src/views/amendements/AvisAmendement.vue`

**Ajout des computed properties** :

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

**Modification du template** :

```vue
<!-- AVANT -->
<p style='margin-right:0cm; text-align:left;'>
  <b><span lang=EN-US style='font-size:18.0pt; margin-bottom: 0.1rem'>
    AVIS D'AMENDEMENT FACULTES À L'IMPORTATION
  </span></b>
</p>

<!-- APRÈS -->
<p style='margin-right:0cm; text-align:left;'>
  <b><span lang=EN-US style='font-size:18.0pt; margin-bottom: 0.1rem'>
    {{ titreAvis }}
  </span></b>
</p>
```

#### 2. `epaf/frontend/src/views/amendements/AvisAmendementPDF.vue`

**Même modification** pour le composant PDF avec titre "VALIDÉ" :

```javascript
const titreAvis = computed(() => {
    const type = typeAmendement.value;
    
    if (type === 'PROROGATION') {
        return "AVIS DE PROROGATION VALIDÉ";
    } else if (type === 'ANNULATION') {
        return "AVIS D'ANNULATION VALIDÉ";
    } else {
        return "AVIS DE MODIFICATION VALIDÉ";
    }
});
```

**Template** :

```vue
<p class="title-text">
  <b><span lang="EN-US" class="title-span">{{ titreAvis }}</span></b>
</p>
```

---

## 📋 Exemples de Titres Générés

### Exemple 1 : Modification

**Motif** : `"Modification des données du contrat"`  
**Titre PDF** : `AVIS DE MODIFICATION FACULTES À L'IMPORTATION`

---

### Exemple 2 : Prorogation

**Motif** : `"PROROGATION - Extension de la date de fin pour finaliser le transport"`  
**Titre PDF** : `AVIS DE PROROGATION FACULTES À L'IMPORTATION`

---

### Exemple 3 : Annulation

**Motif** : `"ANNULATION - Marchandise non livrée, contrat annulé"`  
**Titre PDF** : `AVIS D'ANNULATION FACULTES À L'IMPORTATION`

---

## 🔗 Relation avec le Backend

### Backend (`AmendementController.php`)

Lors de la création d'un amendement, le backend préfixe automatiquement le motif :

```php
// Prorogation
'motif' => 'PROROGATION - ' . $request->motif,

// Annulation
'motif' => 'ANNULATION - ' . $request->motif,

// Modification
'motif' => $request->motif, // Pas de préfixe
```

### Frontend

Le frontend lit le champ `motif` de l'amendement et détecte automatiquement le type grâce à la présence des mots-clés `"PROROGATION"` ou `"ANNULATION"`.

---

## ✅ Tests de Validation

### Scénario 1 : Modification

1. Créer un amendement de type Modification
2. Soumettre et valider l'amendement
3. Générer le PDF
4. **Vérifier** : Le titre doit être `"AVIS DE MODIFICATION FACULTES À L'IMPORTATION"`

### Scénario 2 : Prorogation

1. Créer une prorogation avec motif "Extension délai"
2. Soumettre et valider
3. Générer le PDF
4. **Vérifier** : Le titre doit être `"AVIS DE PROROGATION FACULTES À L'IMPORTATION"`

### Scénario 3 : Annulation

1. Créer une annulation avec motif "Contrat annulé"
2. Soumettre et valider
3. Générer le PDF
4. **Vérifier** : Le titre doit être `"AVIS D'ANNULATION FACULTES À L'IMPORTATION"`

---

## 🚀 Déploiement

### Frontend

```bash
cd "G:\PROJET 2025\AMENDEMENT EPAF\EPAF en ligne\epaf\frontend"
npm run build
```

Puis transférer le dossier `dist` sur le serveur.

### Pas de Modification Backend

Aucune modification backend n'est nécessaire pour cette fonctionnalité. Le backend continue de préfixer les motifs comme avant.

---

## 📊 Récapitulatif

| Composant | Fichier | Modification |
|-----------|---------|--------------|
| Frontend | `AvisAmendement.vue` | Ajout de `typeAmendement` et `titreAvis` computed properties, remplacement du titre statique par `{{ titreAvis }}` |
| Frontend | `AvisAmendementPDF.vue` | Ajout de `typeAmendement` et `titreAvis` computed properties, remplacement du titre statique par `{{ titreAvis }}` |
| Backend | Aucun | Pas de modification nécessaire |

---

## 🎉 Conclusion

Le système de titres dynamiques est maintenant opérationnel. Les PDF d'avis d'amendement afficheront automatiquement le bon titre selon le type d'opération :

- ✅ **Modification** → AVIS DE MODIFICATION
- ✅ **Prorogation** → AVIS DE PROROGATION
- ✅ **Annulation** → AVIS D'ANNULATION

**Implémentation terminée et prête pour la production ! 🚀**

---

**Développé avec ❤️ pour Owen Paye 2.0 v3 - République du Congo 🇨🇬**

