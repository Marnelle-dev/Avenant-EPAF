# 💰 SYSTÈME DE CALCUL DES PRIMES ET IMPACT DES AMENDEMENTS

## 📋 TABLE DES MATIÈRES
1. [Formule de calcul des primes](#formule)
2. [Rôle des intermédiaires](#intermediaires)
3. [Impact des amendements sur les primes](#impact-amendements)
4. [Exemples concrets](#exemples)

---

## 💰 1. FORMULE DE CALCUL DES PRIMES {#formule}

### **Étapes du calcul**

```
┌─────────────────────────────────────────────────────────────┐
│  1️⃣  CONVERSION EN FCFA (si devise étrangère)              │
│     valeur_fcfa = ValeurDevise × TauxDeChange               │
└─────────────────────────────────────────────────────────────┘
                           ↓
┌─────────────────────────────────────────────────────────────┐
│  2️⃣  CALCUL DE LA PRIME NETTE                              │
│     prime_nette = valeur_fcfa × Taux (de la garantie)       │
└─────────────────────────────────────────────────────────────┘
                           ↓
┌─────────────────────────────────────────────────────────────┐
│  3️⃣  APPLICATION DES MINIMA OBLIGATOIRES                   │
│     • Si Taux = 0.002 (0.2%) et prime < 10 000 → 10 000     │
│     • Si Taux = 0.0035 (0.35%) et prime < 17 500 → 17 500   │
└─────────────────────────────────────────────────────────────┘
                           ↓
┌─────────────────────────────────────────────────────────────┐
│  4️⃣  CALCUL DE LA TAXE (15%)                               │
│     taxe = (Accessoires + prime_nette) × 0.15               │
└─────────────────────────────────────────────────────────────┘
                           ↓
┌─────────────────────────────────────────────────────────────┐
│  5️⃣  CALCUL DU TOTAL À PAYER                               │
│     prime_totale = prime_nette + taxe + Accessoires         │
└─────────────────────────────────────────────────────────────┘
```

### **Garanties disponibles**

| ID | Garantie | Taux | Accessoires | Prime min |
|----|----------|------|-------------|-----------|
| 1 | FAP Sauf | 0.20% | 25 000 FCFA | 10 000 FCFA |
| 2 | Tous risques | 0.35% | 25 000 FCFA | 17 500 FCFA |
| 3 | Accident caractérisé | 0.20% | 25 000 FCFA | 10 000 FCFA |
| 4 | Risque de guerre | 0.20% | 25 000 FCFA | 10 000 FCFA |
| 5 | Autres | 0.20% | 25 000 FCFA | 10 000 FCFA |

### **Exemple de calcul**

**Données** :
- Valeur marchandise : 100 000 000 FCFA
- Garantie : FAP Sauf (0.2%)
- Accessoires : 25 000 FCFA

**Calcul** :
1. Prime nette : 100 000 000 × 0.002 = **200 000 FCFA**
2. Taxe : (200 000 + 25 000) × 0.15 = **33 750 FCFA**
3. **PRIME TOTALE : 258 750 FCFA**

---

## 🤝 2. RÔLE DES INTERMÉDIAIRES {#intermediaires}

### **Qui sont-ils ?**

| Team ID | Rôle | Type |
|---------|------|------|
| 4 | Agents Généraux | Intermédiaire |
| 5 | Courtiers | Intermédiaire |

### **Workflow avec intermédiaire**

```
                    ASSURÉ (Importateur)
                           │
                           │ Crée une demande
                           ↓
              ┌────────────────────────────┐
              │   INTERMÉDIAIRE (optionnel) │
              │   • Courtier                │
              │   • Agent Général           │
              └────────────┬───────────────┘
                           │
                           │ Sélectionne plusieurs assureurs
                           ↓
         ┌─────────────────┼─────────────────┐
         ↓                 ↓                 ↓
    ASSUREUR 1        ASSUREUR 2        ASSUREUR 3
    (NSIA)            (AMC)             (SUNU)
         │                 │                 │
         │ Proposent       │ leurs           │ primes
         └─────────────────┼─────────────────┘
                           ↓
                   COMPARAISON DES OFFRES
                           ↓
                   CHOIX DE LA MEILLEURE
                           ↓
                  VALIDATION DU CONTRAT
```

### **Avantages**

✅ **Pour l'assuré** :
- Comparaison de plusieurs offres
- Expertise professionnelle
- Gain de temps
- Négociation des conditions

✅ **Pour l'intermédiaire** :
- Commission sur la prime (via Accessoires)
- Fidélisation de la clientèle
- Volume d'affaires

### **Commission**

- Incluse dans les **"Accessoires"** (25 000 FCFA)
- Enregistrée dans `contrats.intermediaire` (ID du partenaire)
- **34 802 contrats** (46%) passent par un intermédiaire

---

## 🔄 3. IMPACT DES AMENDEMENTS SUR LES PRIMES {#impact-amendements}

### ⚠️ **IMPORTANT : RECALCUL AUTOMATIQUE**

Lorsqu'un amendement est **VALIDÉ**, le système :

1. ✅ **Met à jour le contrat** avec les nouvelles valeurs
2. ✅ **Met à jour la marchandise** avec les nouvelles informations
3. ✅ **RECALCULE la prime** si la valeur ou la garantie a changé
4. ✅ **Met à jour la table `prime_contrats`**

### **Code implémenté**

```php
// Dans AmendementController::valider()
if ($contrat) {
    // Mise à jour du contrat
    $contrat->update([
        'DateDebut' => $amendement->DateDebut,
        'DateFin' => $amendement->DateFin,
        'ValeurAssurance' => $amendement->ValeurDevise,
        'garantie_id' => $amendement->garantie_id,
    ]);
    
    // Mise à jour de la marchandise
    $marchandise->update([
        'Designation' => $amendement->Designation,
        'Nature' => $amendement->Nature,
        'Conditionnement' => $amendement->Conditionnement,
        // ... autres champs
    ]);
    
    // RECALCUL AUTOMATIQUE DE LA PRIME
    $this->recalculerPrime($contrat, $amendement);
}
```

### **Champs qui déclenchent un recalcul de prime**

| Champ amendé | Impact sur la prime | Recalculé ? |
|--------------|---------------------|-------------|
| **ValeurDevise** | ✅ Direct | OUI |
| **garantie_id** | ✅ Change le taux | OUI |
| DateDebut/DateFin | ❌ Aucun | NON (mais mis à jour) |
| Designation | ❌ Aucun | NON |
| Nature | ❌ Aucun | NON |
| Conditionnement | ❌ Aucun | NON |
| Poids | ❌ Aucun | NON |

### **Formule de recalcul** (identique au calcul initial)

```php
$prime = $valeur × $taux;

// Minima
if ($prime < 10000 && $taux == 0.002) {
    $prime = 10000;
} elseif ($prime < 17500 && $taux == 0.0035) {
    $prime = 17500;
}

$taxe = ($accessoires + $prime) × 0.15;
$total = $prime + $taxe + $accessoires;

// Mise à jour de prime_contrats
UPDATE prime_contrats SET
    Montant = nouvelle_valeur,
    Taux = nouveau_taux,
    PrimeNette = prime,
    Taxe = taxe,
    PrimeTotale = total
WHERE contrat_id = ...
```

---

## 📊 4. EXEMPLES CONCRETS {#exemples}

### **Exemple 1 : Modification de la valeur**

**Situation** :
- Contrat initial : 100 000 000 FCFA
- Prime initiale : 258 750 FCFA
- **Amendement** : Valeur → 150 000 000 FCFA

**Résultat après validation** :
- Nouvelle prime : 373 750 FCFA (+44.44%)
- ✅ Contrat mis à jour
- ✅ Prime recalculée automatiquement

---

### **Exemple 2 : Changement de garantie**

**Situation** :
- Contrat initial : 100 000 000 FCFA, FAP Sauf (0.2%)
- Prime initiale : 258 750 FCFA
- **Amendement** : Garantie → Tous risques (0.35%)

**Résultat après validation** :
- Nouvelle prime : 406 250 FCFA (+57%)
- ✅ Taux mis à jour (0.2% → 0.35%)
- ✅ Prime recalculée automatiquement

---

### **Exemple 3 : Prorogation (date uniquement)**

**Situation** :
- Contrat initial : Date fin 30/09/2025
- **Amendement** : Prorogation → 31/12/2025

**Résultat après validation** :
- Prime : **INCHANGÉE** (même valeur, même garantie)
- ✅ Date mise à jour
- ✅ Contrat prolongé

---

## 🎯 **RÉSUMÉ**

### ✅ **CE QUI EST PRIS EN CHARGE**

1. **Recalcul automatique de la prime** lors de la validation de l'amendement
2. **Mise à jour du contrat** avec toutes les valeurs amendées
3. **Mise à jour de la marchandise** avec les nouvelles informations
4. **Application des mêmes règles** que lors de la création initiale :
   - Minima de prime
   - Taxe à 15%
   - Accessoires fixes

### 📌 **POINTS CLÉS**

- ✅ La prime est recalculée **uniquement lors de la VALIDATION** (pas lors de la création ou soumission)
- ✅ Le calcul utilise la **même formule** que pour les contrats initiaux
- ✅ Les **intermédiaires** conservent leur rôle (le champ `intermediaire` n'est pas modifié par l'amendement)
- ✅ L'**assureur** (`partenaire_id`) peut être le même ou différent selon l'amendement

---

## 🔍 **TRAÇABILITÉ**

Tout est enregistré dans les logs Laravel :
```
"Prime recalculée pour le contrat NSC100148240723 suite à l'amendement NSC100148240723_001. 
Nouvelle prime totale: 373 750 FCFA"
```

---

**Le système gère maintenant parfaitement le recalcul des primes lors des amendements !** ✅

