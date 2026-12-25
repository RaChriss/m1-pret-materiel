# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** |ETU003659 |
| **Nom et prénom** |Christian RANDRIMANANTSOA |
| **Date** |25/12/2026 |
| **Durée réelle** | |
| **Dépôt public** |https://github.com/RaChriss/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | X | ☐ |
| Formulaire HTML | ☐ | ☐ | X | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | X | ☐ |
| Grille Bootstrap | ☐ | ☐ | X | ☐ |
| Tests responsive | ☐ | X | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|21:05 | 1 |creation de la page. ajout des attribut manquant et creation des 3 autres equipements | | |
|21:30 | 2 |copier et changer la partie <main> de la page liste par le formulaire d'ajout. ajout des equipement dans la liste et les attribut des balises | | |
|22:00 | 3 |ajout de bootstrap dans les pages liste et formulaire : navigation, tableau, pastilles pour les etats, boutons, champs du formulaire et pied de page |la couleur warning de bootstrap est jaune et non orange |modifier la couleur de text-bg-warning dans style.css |
|22:50 | 4 |capture des ecran dans les dimensions demandes | | |
|22:51 | 5 |creation de la page detail a partir de la maquette : lien de retour, carte de l'equipement avec son etat, bouton emprunter vers le formulaire et historique des prets | | |
|23:20 | 6 |defi A : ajout du theme sombre avec l'aide de l'IA. bouton « Changer de theme » dans la navigation des pages liste, formulaire et detail, et fichier js/theme.js qui change data-bs-theme et garde le choix dans localStorage | | |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : la balise meta viewport permet de controler la responsivite de la page.On a separer thead et tbody pour mieux structurer et controler le tableau html.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse :id sert a identifier un element HTML, tandis que name sert de cle pour les donnees a envoyer. C'est l'attribut name qui servira a PHP.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse :elle se replie en dessous de 768 px, et c'est navbar-expand-md qui commande ce seuil.

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 3, niveau 2
- **Essai seul avant le prompt** : aucun sur ce point..
- **Prompt envoyé** : « Comment je fais pour que la navigation se replie sur mobile avec Bootstrap 5 ?»
- **Réponse retenue** : navbar-expand-md affiche les liens en ligne à partir de 768 px. En dessous, ils sont cachés et le bouton navbar-toggler permet de les ouvrir.
- **Réponse rejetée ou modifiée** : l'IA citait aussi navbar-expand-lg (seuil à 992 px). Non retenue : la page garde navbar-expand-md.
- **Vérification effectuée** : test fait a 767 px, le menu est caché et le bouton l'ouvre puis le referme. À 768 px, les liens s'affichent et le bouton disparaît.
- **Apprentissage** : 

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** : A, thème sombre
- **Démarche suivie** :ajout d'un bouton « Changer de theme » dans la navigation des 3 pages. Au clic, js/theme.js change data-bs-theme sur la balise html et garde le choix dans localStorage.
- **Résultat** (captures dans `journal/seance-01/captures/`) : le thème change dans les deux sens et reste le même d'une page à l'autre. Captures : `defi-a-liste-sombre.png`, `defi-a-formulaire-sombre.png` et `defi-a-detail-sombre.png`.
- **Limites constatées** : le contour bleu des boutons « Voir » est moins contrasté sur fond sombre. Le thème du système n'est pas pris en compte : la première visite est toujours en clair.

---

## 6. Auto-évaluation finale  (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> header : en-tete de la page. nav : liens de navigation. main : contenu principal. footer : pied de page.

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> un clic sur le label active le champ, et un lecteur d'ecran peut lire le nom du champ.

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> a 500 px la colonne prend toute la largeur. a 900 px elle prend la moitie, car le seuil md est a 768 px.

**4. Différence entre `container` et `container-fluid`**

> container a une largeur maximale et reste centre. container-fluid prend toujours toute la largeur.

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> a priorite egale, style.css gagne car il est charge apres bootstrap. mais text-bg-warning utilise !important dans bootstrap, donc il en faut aussi dans style.css.

**6. Intérêt et coût d'un framework CSS**

> interet : on va vite et la page est responsive. cout : un fichier en plus a charger, des classes a apprendre et des sites qui se ressemblent.

---

## 7. Bilan

- **Une notion maintenant claire** : le repli de la navigation avec navbar-expand-md. 
- **Une notion encore floue** : 
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : 
- **Part du travail assistée par l'IA** (estimation en %) : environ 30 % : style bootstrap.
- **Question à poser en début de séance 2** : quand faut-il utiliser !important, et comment l'eviter ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | X | ☐ |
| Formulaire HTML | ☐ | ☐ | ☐ | X |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | X | ☐ |
| Grille Bootstrap | ☐ | ☐ | X | ☐ |
| Tests responsive | ☐ | ☐ | X | ☐ |

---

## 8. Liste de contrôle avant rendu

- [X] Pages validées sans erreur
- [X] Numéro ETU renseigné en tête de journal
- [X] Journal placé dans `journal/seance-01/` du dépôt public
- [X] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [X] Sources placées dans `seance-01/`, commits poussés
- [X] Tag `seance-01` créé et poussé
