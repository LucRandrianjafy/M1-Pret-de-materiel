# Journal de la séance 1 : HTML, CSS et Bootstrap

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU002587 |
| **Nom et prénom** | RANDRIANJAFY Luc Andriamandimby |
| **Date** | 21/12/26 |
| **Durée réelle** | 2h30 |
| **Dépôt public** | [M1-Pret-de-materiel](https://github.com/LucRandrianjafy/M1-Pret-de-materiel) |
| **Chemin de ce journal** | `seance-01\journal\seance-01.md` |
| **Dernier commit** |  |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☒ | ☐ |
| Tests responsive | ☐ | ☐ | ☒ | ☐ |

---

## 2\. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 18h | 1 | Remplacer les ___ dans liste.html avec les 3 autres équipements | validator.w3.org ne marche pas | Utilisation d'une alternative cssportal.com |
| 18h30 | 2 | Completer le formulaire et test de la validation native |  |  |
| 19h30 | 3 | Habiller avec bootstrap |  |  |
| 20h | 4 | Tester le responsive |  |  |
| 20h15 | 5 | Page détails |  |  |
| 20h30 | 6 | Mode sombre | Difficulté lors de la développement de la fonction en JS | Recherche d'un extrait de code  |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

**Réponse :**

- La balise `meta viewport` permet d'adapter l'affichage de la page à la largeur de l'écran utilisé (ordinateur, tablette ou téléphone).
- On sépare `thead` et `tbody` pour distinguer les en-têtes du tableau des données qu'il contient. Cela permet de mieux organiser et structurer le tableau.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

**Réponse :**
- `id` est plutôt utilisé en HTML, CSS et JavaScript pour identifier un élément de manière unique dans une page
- `name` est surtout utilisé dans les formulaires pour identifier les données envoyées au serveur et pouvoir les récupérer, par exemple avec PHP 

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

**Réponse :**
- La navigation se replie sous 992px
- C'est `navbar-expand-lg` sur la balise `<nav>`

---

## 3\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- Partie / niveau : Partie 1 · Niveau 1
- Essai seul avant le prompt (durée, résultat) : 15 min. Je voulais comprendre la différence entre HTML simple et HTML sémantique.
- Prompt envoyé : Donne-moi la différence entre HTML simple et HTML sémantique.
- Réponse retenue (résumé) : C'est comme le HTML classique, mais avec des balises plus descriptives.
- Réponse rejetée ou modifiée, avec la raison :
- Vérification effectuée (documentation, test dans le navigateur, validateur) :
- Apprentissage (une phrase, avec vos mots) : Le HTML sémantique permet de mieux structurer une page à l'aide de balises plus claires et plus précises, au lieu d'utiliser uniquement des balises générales.

### Échange n° 2

- **Partie / niveau** : Partie 2 · Niveau 1
- **Essai seul avant le prompt** : 5 min. Test de la différence entre `name` et `id`
- **Prompt envoyé** : C'est quoi la différence entre `name` et `id` dans un HTML
- **Réponse retenue** : `id` est plutôt utilisé en HTML, CSS et JavaScript pour identifier un élément de manière unique dans une page. `name` est surtout utilisé dans les formulaires pour identifier les données envoyées au serveur et pouvoir les récupérer, par exemple avec PHP.
- **Réponse rejetée ou modifiée** :  
- **Vérification effectuée** : Test si `id` marche dans un formulaire ou pas
- **Apprentissage** : Il faut savoir utiliser ces attributs lors d'un formulaire

### Échange n° 3

- **Partie / niveau** : Partie 6 · Niveau 3
- **Essai seul avant le prompt** : 15 min. Essaie pour rendre mode sombre
- **Prompt envoyé** : Donner moi un code JS qui permet de rendre en mode sombre une page en html sémantique et bootstrap
- **Réponse retenue** : Extrait code en JS qui explique la logique 
- **Réponse rejetée ou modifiée** :  
- **Vérification effectuée** : Intégrqtion du code dans mes pages et test
- **Apprentissage** : Seulement quelques ligne en JS permet de gérer la fonctionnalité mode sombre

---

## 4\. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
|  |  |  |  |

---

## 5\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  A
- **Démarche suivie** :  J'ai cherché la logique pour le faire facilement via JS et après j'ai intégrer dans mes pages
- **Résultat** (captures dans `journal/seance-01/captures/`) :  
- **Limites constatées** : Il y a certaine texte à modifier manuellement pour que ça soit vraiment visible 

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
| :---- | :---- | :---- |
| Nombre de classes sur la page liste |  |  |
| Lisibilité du HTML |  |  |
| Rapidité pour obtenir un premier résultat |  |  |
| Liberté de personnalisation |  |  |

---

## 6\. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle :**
- `header` : en-tête de page ou de section
- `main` : contenu principal et unique de la page
- `footer` : pied de page
- `nav` : zone de navigation pour distinguer chaque section

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**
- Pour que le champ soit directement en focus si on clique sur le `label`

**3. Effet de `col-md-6` à 500 px, puis à 900 px :**
- À 500 px, `col-md-6` ne s'applique pas
- À 900 px, `col-md-6` s'applique

**4. Différence entre `container` et `container-fluid` :**
- `container` : largeur max fixe
- `container-fluid` : largeur 100 % à toutes les tailles d'écran

**5. Priorité entre `style.css` et Bootstrap pour une même propriété :**
- C'est celui qui est déclaré en dernier qui gagne

**6\. Intérêt et coût d'un framework CSS**

---

## 7\. Bilan

- **Une notion maintenant claire** :  Grilles bootstrap
- **Une notion encore floue** :  
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) :  50% de la fonction pour le mode sombre 
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☒ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☒ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☒ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☒ | ☐ |
| Tests responsive | ☐ | ☐ | ☐ | ☒ |

---

## 8\. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur  
- [ ] Numéro ETU renseigné en tête de journal  
- [ ] Journal placé dans `journal/seance-01/` du dépôt public  
- [ ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`  
- [ ] Sources placées dans `seance-01/`, commits poussés  
- [ ] Tag `seance-01` créé et poussé