# 📚 GUIDE COMPLET DES AMENDEMENTS

## 🎯 Vue d'ensemble

Le module **Amendements** permet de gérer 3 types d'opérations sur les contrats validés :

1. **MODIFICATION** - Modifier les données d'un contrat
2. **PROROGATION** - Étendre la date de fin d'un contrat
3. **ANNULATION** - Annuler un contrat validé

---

## 📋 1. MODIFICATION DE CONTRAT

### Qui peut créer ?
- ✅ Assurés (team_id = 8)
- ❌ Autres utilisateurs

### Workflow :
```
1. Rechercher le contrat (NoPolice)
2. Modifier les champs souhaités
3. Créer l'amendement → Statut ÉLABORÉ (18)
4. Soumettre → Statut SOUMIS (19)
5. Validation/Rejet par le partenaire → VALIDÉ (20) ou REJETÉ (21)
```

### Champs modifiables :
- Désignation
- Nature
- Conditionnement
- Description conditionnement
- Marque
- Poids
- Valeur assurée
- Date début/fin de garantie

### Visibilité :
| Statut | Créateur | Organisation | Partenaire | GUOT |
|--------|----------|--------------|------------|------|
| ÉLABORÉ (18) | ✅ | ✅ | ❌ | ❌ |
| SOUMIS (19) | ✅ | ✅ | ✅* | ✅ |
| VALIDÉ/REJETÉ | ✅ | ✅ | ✅* | ✅ |

*\*uniquement le partenaire du contrat (`contrat.partenaire_id`)*

---

## 📅 2. PROROGATION DE CONTRAT

### Qui peut créer ?
- ✅ Assurés (team_id = 8)
- ❌ Autres utilisateurs

### Conditions :
- ✅ Le contrat doit être VALIDÉ (statut_id = 10)
- ✅ La date de fin doit être **NON EXPIRÉE** (`DateFin >= aujourd'hui`)
- ✅ Aucun autre amendement en cours pour cette police

### Workflow :
```
1. Rechercher le contrat non expiré (NoPolice)
2. Saisir la nouvelle date de fin (> date fin actuelle)
3. Saisir le motif de la prorogation
4. Créer → Statut ÉLABORÉ (18)
5. Suivre le même workflow qu'une modification
```

### Numérotation :
- Format : `NoPolice-AM###` (ex: NSC100148240723-AM002)

### API Endpoint :
```
POST /api/contrats/proroger
{
    "NoPolice": "NSC100148240723",
    "NouvelleDateFin": "2024-12-31",
    "motif": "Extension de couverture pour la période de transit"
}
```

---

## ❌ 3. ANNULATION DE CONTRAT

### Qui peut créer ?
- ✅ Assurés (team_id = 8)
- ❌ Autres utilisateurs

### Qui peut valider ?
- ✅ Validateurs (team_id 1-7)
  - GUOT, Direction Assurances, APSA
  - Assurances, Agents, Courtiers, Transitaires

### Conditions :
- ✅ Le contrat doit être VALIDÉ (statut_id = 10)
- ✅ Aucun autre amendement en cours

### Workflow :
```
1. ASSURÉ recherche le contrat (NoPolice)
2. ASSURÉ saisit le motif d'annulation
3. ASSURÉ crée la demande → Statut ÉLABORÉ (18)
4. ASSURÉ soumet → Statut SOUMIS (19)
5. VALIDATEUR valide → Statut VALIDÉ (20)
6. Le contrat passe à statut ANNULÉ (23) ⚠️ IRRÉVERSIBLE
```

### Conséquences (après validation) :
- ⚠️ **IRRÉVERSIBLE** : Le contrat passe au statut "Annulé" (23)
- 📝 L'amendement d'annulation est créé pour traçabilité
- 🔒 Le contrat ne peut plus être modifié

### Numérotation :
- Format : `NoPolice-AM###` (ex: NSC100148240723-AM002)
- Numéro généré lors de la validation (pas à la création)

### API Endpoint :
```
POST /api/contrats/annuler
{
    "NoPolice": "NSC100148240723",
    "motif": "Contrat non conforme aux exigences"
}
```

---

## 🎨 INTERFACE UTILISATEUR

### Menu Principal : Liste des Amendements

Bouton : **"Nouvelle Opération"** (dropdown)
- 📝 Modification
- 📅 Prorogation
- ❌ Annulation (visible uniquement pour validateurs)

### Navigation :
```
/amendements                  → Liste
/amendements/create          → Modification
/contrats/prorogation        → Prorogation
/contrats/annulation         → Annulation
/amendements/:id             → Détail
/amendements/:id/avis        → PDF Avis
```

---

## 📊 STATUTS

### Pour Amendements :
| ID | Nom | Description |
|----|-----|-------------|
| 18 | ÉLABORÉ | Amendement en cours de rédaction |
| 19 | SOUMIS | Amendement soumis au partenaire |
| 20 | VALIDÉ | Amendement validé par le partenaire |
| 21 | REJETÉ | Amendement rejeté par le partenaire |

### Pour Contrats :
| ID | Nom | Description |
|----|-----|-------------|
| 10 | Validé (V) | Contrat actif |
| 23 | Annulé | Contrat annulé (nouveau) |

---

## 🔐 CONTRÔLE D'ACCÈS

### Création d'Amendement/Prorogation :
```php
// Seuls les assurés (team_id >= 8)
if ($user->team_id < 8) {
    return 403; // Forbidden
}

// Vérification d'accès au contrat
if ($contrat->assure_id != $user->assure_id) {
    return 403; // Forbidden
}
```

### Annulation de Contrat :
```php
// Seuls les validateurs (team_id 1-7)
if ($user->team_id < 1 || $user->team_id > 7) {
    return 403; // Forbidden
}
```

### Visibilité par Statut :
```php
// ÉLABORÉ (18) : Créateur + Organisation uniquement
// SOUMIS (19) : + Partenaire du contrat + GUOT
// VALIDÉ/REJETÉ (20,21) : Tous les concernés
```

---

## 🧪 EXEMPLES D'UTILISATION

### 1. Modifier un contrat (Assuré)
```
1. Menu → Nouvelle Opération → Modification
2. Saisir : NSC100148240723
3. Modifier : DescriptionConditionnement
4. Créer l'amendement
5. Soumettre au partenaire
```

### 2. Proroger un contrat expiré (Assuré)
```
1. Menu → Nouvelle Opération → Prorogation
2. Saisir : NSC100148240723
3. Nouvelle date fin : 31/12/2024
4. Motif : "Extension pour transit retardé"
5. Créer la demande
6. Soumettre au partenaire
```

### 3. Annuler un contrat (Validateur)
```
1. Menu → Nouvelle Opération → Annulation
2. Saisir : NSC100148240723
3. Motif : "Contrat non conforme"
4. Cocher la confirmation
5. Annuler (immédiat, pas de soumission)
```

---

## 📄 GÉNÉRATION DE PDF

### Avis d'Amendement
- Disponible pour les amendements VALIDÉS (statut 20)
- Format identique au certificat d'assurance
- Numéro amendé : `NoPolice_NuméroAvenant`
- Affiche les valeurs AMENDÉES (nouvelles valeurs)

### Accès :
```
Amendement → Détail → Bouton "Voir l'avis d'amendement"
```

---

## 🔍 API ENDPOINTS

### Amendements (Modification)
```
GET    /api/amendements                          → Liste
GET    /api/amendements/{id}                     → Détail
POST   /api/amendements                          → Créer
PUT    /api/amendements/{id}                     → Modifier
DELETE /api/amendements/{id}                     → Supprimer
POST   /api/amendements/{id}/soumettre           → Soumettre
POST   /api/amendements/{id}/valider             → Valider
POST   /api/amendements/{id}/rejeter             → Rejeter
GET    /api/amendements/rechercher-contrat/{NoPolice} → Rechercher
```

### Prorogation
```
POST   /api/contrats/proroger
Body: { NoPolice, NouvelleDateFin, motif }
```

### Annulation
```
POST   /api/contrats/annuler
Body: { NoPolice, motif }
```

---

## ⚠️ RÈGLES IMPORTANTES

### Pour la Modification :
1. Le contrat doit être VALIDÉ (statut_id = 10)
2. Pas d'amendement en cours pour la même police
3. L'utilisateur doit avoir accès au contrat

### Pour la Prorogation :
1. Toutes les règles de modification +
2. **La date de fin ne doit PAS être expirée** (`DateFin >= aujourd'hui`)
3. La nouvelle date doit être > date fin actuelle

### Pour l'Annulation :
1. Seuls les validateurs peuvent annuler
2. Le contrat doit être VALIDÉ
3. Action irréversible (pas de retour possible)
4. L'amendement d'annulation est créé directement VALIDÉ

---

## 📝 FICHIERS CRÉÉS/MODIFIÉS

### Backend
- `app/Http/Controllers/Api/AmendementController.php`
  - `proroger()` - Nouvelle méthode
  - `annuler()` - Nouvelle méthode
  - `show()` - Modifié pour charger voyages + primeContrats

- `routes/api.php`
  - Route POST `/contrats/proroger`
  - Route POST `/contrats/annuler`

- `database/migrations/2025_11_04_145708_create_statut_annule_contrats.php`
  - Création du statut "Annulé" (ID: 23)

### Frontend
- `views/amendements/ProrogationAmendement.vue` - Nouveau
- `views/amendements/AnnulationAmendement.vue` - Nouveau
- `views/amendements/AvisAmendement.vue` - Nouveau (PDF)
- `views/amendements/Amendement.vue` - Modifié (menu dropdown)
- `router/index.js` - Routes ajoutées

---

## 🚀 PROCHAINES ÉTAPES

1. **Tester la prorogation** avec un contrat expiré
2. **Tester l'annulation** avec un validateur
3. **Vérifier les permissions** pour chaque opération
4. **Valider le PDF** de l'avis d'amendement

---

✅ **TOUTES LES FONCTIONNALITÉS SONT IMPLÉMENTÉES !**

