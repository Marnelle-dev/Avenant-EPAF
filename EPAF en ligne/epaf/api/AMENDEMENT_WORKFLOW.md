# 📋 WORKFLOW DE VISIBILITÉ DES AMENDEMENTS

## 🎯 Principe Général
La visibilité des amendements est basée sur **le statut de l'amendement** et **le rôle de l'utilisateur**, similaire au système de cotations/contrats.

---

## 📊 RÈGLES DE VISIBILITÉ PAR STATUT

### 1️⃣ **ÉLABORÉ (statut_id = 18)** - 🔒 PRIVÉ

**Qui peut voir ?**
- ✅ **Créateur** (user_id de l'amendement)
- ✅ **Même organisation** (utilisateurs avec le même `assure_id` que le contrat)
- ❌ **Partenaire validateur** NE VOIT PAS
- ❌ **GUOT** NE VOIT PAS
- ❌ **Autres organisations** NE VOIENT PAS

**Logique :**
```
SI amendement.statut_id == 18 ALORS
    Visible UNIQUEMENT par :
    - user_id == amendement.user_id
    - user.assure_id == contrat.assure_id
```

---

### 2️⃣ **SOUMIS (statut_id = 19)** - 🔓 VISIBLE PAR LE PARTENAIRE

**Qui peut voir ?**
- ✅ **Créateur** (user_id)
- ✅ **Même organisation** (assure_id)
- ✅ **PARTENAIRE MENTIONNÉ** (`partenaire_id` de l'amendement)
- ✅ **GUOT** (team_id 1, 3, 6) - supervision
- ❌ **Autres partenaires** NE VOIENT PAS

**Logique :**
```
SI amendement.statut_id == 19 ALORS
    Visible par :
    - user_id == amendement.user_id
    - user.assure_id == contrat.assure_id
    - user.partenaire_id == amendement.partenaire_id (le partenaire validateur)
    - user.team_id IN (1, 3, 6) (GUOT)
```

---

### 3️⃣ **VALIDÉ (20) ou REJETÉ (21)** - 📖 VISIBLE PAR TOUS LES CONCERNÉS

**Qui peut voir ?**
- ✅ **Créateur**
- ✅ **Même organisation**
- ✅ **Partenaire concerné**
- ✅ **GUOT**

**Logique :**
```
SI amendement.statut_id IN (20, 21) ALORS
    Visible par :
    - user_id == amendement.user_id
    - user.assure_id == contrat.assure_id
    - user.partenaire_id == amendement.partenaire_id
    - user.team_id IN (1, 3, 6)
```

---

## 👥 RÈGLES PAR TYPE D'UTILISATEUR (team_id)

### 🏢 **Team 1, 3, 6** (GUOT, Direction Assurances, APSA)
**Rôle :** Superviseurs / Validateurs
**Accès :**
- ❌ NE VOIENT PAS les amendements ÉLABORÉS (18)
- ✅ VOIENT les amendements SOUMIS (19)
- ✅ VOIENT les amendements VALIDÉS/REJETÉS (20, 21)

### 🏢 **Team 2, 4, 5, 7** (Assurances, Agents, Courtiers, Transitaires)
**Rôle :** Partenaires validateurs
**Accès :**
- ❌ NE VOIENT PAS les amendements ÉLABORÉS (18)
- ✅ VOIENT les amendements SOUMIS (19) **de leur partenaire uniquement**
  - Filtre : `amendement.partenaire_id == user.partenaire_id`
- ✅ VOIENT les amendements VALIDÉS/REJETÉS (20, 21) de leur partenaire

### 🏢 **Team 8** (Assurés / Importateurs)
**Rôle :** Créateurs d'amendements
**Accès :**
- ✅ VOIENT **TOUS** leurs amendements (tous statuts)
- ✅ VOIENT les amendements de leur organisation (même `assure_id`)
  - Filtre : `contrat.assure_id == user.assure_id`

---

## 🔄 WORKFLOW COMPLET

```
┌─────────────────────────────────────────────────────────────┐
│                    CRÉATION D'AMENDEMENT                     │
│                     (Team 8 - Assuré)                       │
└──────────────────────┬──────────────────────────────────────┘
                       │
                       ▼
            ┌──────────────────────┐
            │   ÉLABORÉ (18)       │  🔒 PRIVÉ
            │  ❌ Partenaire       │  ✅ Créateur
            │  ❌ GUOT             │  ✅ Organisation
            └──────────┬───────────┘
                       │ [Soumettre]
                       ▼
            ┌──────────────────────┐
            │   SOUMIS (19)        │  🔓 SEMI-PUBLIC
            │  ✅ Partenaire       │  ✅ Créateur
            │  ✅ GUOT             │  ✅ Organisation
            └──────────┬───────────┘
                       │
            ┌──────────┴──────────┐
            │                     │
            ▼                     ▼
    ┌──────────────┐      ┌──────────────┐
    │  VALIDÉ (20) │      │  REJETÉ (21) │  📖 PUBLIC
    │  ✅ Tous les │      │  ✅ Tous les │
    │     concernés│      │     concernés│
    └──────────────┘      └──────────────┘
```

---

## 💡 EXEMPLE CONCRET

### Scénario :
- **Amendement** : NSC100148240723-AM001
- **Créé par** : ALVES CLAUDE (user_id: 910, assure_id: 100, team_id: 8)
- **Partenaire** : NSIA CONGO ASSURANCES (partenaire_id: 3)
- **Statut** : ÉLABORÉ (18)

### Qui peut le voir ?

| Utilisateur | team_id | assure_id | partenaire_id | Peut voir ? | Raison |
|------------|---------|-----------|---------------|-------------|--------|
| ALVES CLAUDE | 8 | 100 | - | ✅ OUI | Créateur |
| Collègue BRASSERIES | 8 | 100 | - | ✅ OUI | Même organisation |
| Autre importateur | 8 | 201 | - | ❌ NON | Autre organisation |
| NSIA (validateur) | 2 | - | 3 | ❌ NON | Pas encore soumis |
| Yves NDINGA (GUOT) | 1 | - | - | ❌ NON | Pas encore soumis |

### Après soumission (statut → 19) :

| Utilisateur | Peut voir ? | Raison |
|------------|-------------|--------|
| ALVES CLAUDE | ✅ OUI | Créateur |
| Collègue BRASSERIES | ✅ OUI | Même organisation |
| NSIA (validateur) | ✅ OUI | Partenaire mentionné |
| Yves NDINGA (GUOT) | ✅ OUI | Superviseur |
| Autre partenaire | ❌ NON | Pas le partenaire mentionné |

---

## 🔧 IMPLÉMENTATION TECHNIQUE

### Fichier : `AmendementController.php`

#### Méthode `index()` (Liste)
```php
// Filtre selon team_id
if (team_id in [1,3,6]) {
    // GUOT : voit SOUMIS + TERMINÉS
    WHERE statut_id IN (19, 20, 21)
}
elseif (team_id in [2,4,5,7]) {
    // Partenaires : voient SOUMIS + TERMINÉS de leur partenaire
    WHERE partenaire_id = user.partenaire_id
    AND statut_id IN (19, 20, 21)
}
elseif (team_id == 8) {
    // Assurés : voient TOUS leurs amendements + ceux de leur organisation
    WHERE user_id = user.id
    OR NoPolice IN (SELECT NoPolice FROM contrats WHERE assure_id = user.assure_id)
}
```

#### Méthode `show()` (Détail)
```php
// Vérification selon le statut
IF statut == 18 THEN
    // ÉLABORÉ : créateur + organisation uniquement
    allowed = (user_id == amendement.user_id OR user.assure_id == contrat.assure_id)

ELSEIF statut == 19 THEN
    // SOUMIS : + partenaire + GUOT
    allowed = (créateur OR organisation OR partenaire_validateur OR GUOT)

ELSEIF statut IN (20, 21) THEN
    // VALIDÉ/REJETÉ : tous les concernés
    allowed = (créateur OR organisation OR partenaire OR GUOT)
```

---

## ✅ AVANTAGES DE CE SYSTÈME

1. **Confidentialité** : Les brouillons restent privés
2. **Transparence** : Une fois soumis, le partenaire peut traiter
3. **Traçabilité** : GUOT supervise tous les amendements soumis
4. **Collaboration** : Les organisations partagent leurs amendements
5. **Sécurité** : Chaque acteur voit uniquement ce qui le concerne

---

## 🚀 PROCHAINES ÉTAPES

- [ ] Tester avec différents utilisateurs
- [ ] Vérifier les notifications (email/système)
- [ ] Documenter le workflow côté frontend
- [ ] Ajouter des logs de traçabilité

