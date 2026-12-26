# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** |ETU003659 |
| **Nom et prénom** |RANDRIAMANANTSOA Christian |
| **Date** |26/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/RaChriss/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | |
| **Système et version de PHP** |Windows , php 8.5.14 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | X | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | X | ☐ |
| Requêtes préparées | ☐ | ☐ | X | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | X |
| Échappement et failles XSS |☐ | X | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 15:15| 1 | creation des fichier et ajout des attribut manquantes, execution de init.php : Base créée : 4 équipements| | |
| 15:35| 2 | tableau dynamique avec les donnee recuprerer depuis sqlite, ajout des attribut manquant dans  la requete et aussi dans le tableau pour afficher les valeurs, ajout de conditions pour les messages et couleurs de pastille| | |
| 18:30 | 3 | Liste deroulante lue en base (2 equipements disponibles sur 4), preselection `?equipement=` testee | Equipements prêtes et en panne affiches | `WHERE etat = 'Disponible'` ajoute |
| 18:35 | 3 | GET affiche, POST reçoit ; 6 champs conserves après envoi et echappes avec `e()`, test `<script>` passe | Bouton sans effet : `type="button"` | Remplace par `type="submit"` |
| 18:40 | 3 | Validation serveur : nom, e-mail, dates, equipement disponible (`prepare`) ; alerte avec toutes les erreurs, 5 cas d'erreur testes | `isset()` acceptait les champs vides | `validateForm()` remplacee par `validerPret()` |
| 18:51 | 3 | Ajout du prêt + changement d'etat en une transaction, redirection vers `liste.php` ; annulation testee | Risque : etat change sans prêt ajoute si l'INSERT echoue | `beginTransaction()`, `commit()`, `rollBack()` |
| 18:58 | 4 | Fiche lue en base avec `?id=` (`prepare`) ; id 999, abc et vide : message + code 404 | Page fixe, toujours VP-001 | `filter_input()` + `http_response_code(404)` |
| 19:09 | 4 | Historique du plus recent au plus ancien, date de retour effective ou "en cours" ; nom `<script>` affiche en texte | Date de retour vide si prêt en cours | Test `!== null` avant affichage |
| 19:19 | 4 | Bouton Emprunter si disponible, vers `formulaire.php?equipement=id` ; après un prêt, redirection vers `detail.php?id=` | Bouton visible même si non disponible | Condition sur `etat` |
| 19:24 | 5 | 34 lignes identiques comptees (28 en-tête + navigation, 6 pied) ; `inc/header.php` et `inc/footer.php` branches sur `liste.php` | Titre et lien actif differents selon la page | Variables `$titre` et `$pageActive` |
|  | 5 | `formulaire.php` et `detail.php` branches sur les fichiers communs ; HTML compare avant/après, redirection et 404 toujours bons | `header()` et code 404 à envoyer avant tout HTML | `require` de l'en-tête place après le traitement PHP |
| 19:30 | 5 | Accueil ajoute dans `index.php` ; les 4 pages utilisent `header.php` et `footer.php` | `index.php` vide : page blanche depuis le menu | Titre + 2 boutons vers la liste et le formulaire |
| 19:38 | 6 | Recherche `liste.php?q=` avec concatenation ; injection `' OR '1'='1` reussie : 4 articles affiches | Message de liste vide jamais affiche (`<= 0` sur un tableau) | Test `=== []` |
| 19:50 | 6 | Injection corrigee : `' OR '1'='1` ne trouve plus rien, recherche normale toujours bonne | Une apostrophe seule provoquait une erreur SQL | `prepare()` + `execute()`, `%` ajoutes dans la valeur |
| 19:55 | 6 | `e()` retire du nom dans `detail.php`, prêt au nom de `<script>alert('XSS')</script>` : balise presente telle quelle dans le HTML | | |
| 20:00 | 6 | `e()` remis : le nom `<script>` sort en texte, plus de balise active | Fenêtre `XSS` ouverte sur la fiche sans `e()` | `<?= e($pret['emprunteur']) ?>` |
| 20:05 | 7 | `retour.php` : POST seulement (GET = 405), date de retour + etat Disponible en une transaction ; annulation testee | Double envoi possible | `AND date_retour_effective IS NULL` |
| 20:10 | 7 | Bouton "Enregistrer le retour" sur les prêts en cours ; parcours emprunt puis retour teste, article de nouveau disponible | Un lien envoie en GET, refuse par `retour.php` | Petit `<form method="post">` avec l'id du prêt en champ `hidden` |
| 20:20 | 7 | Date de retour effective saisie à côté du bouton, validation serveur : vide, avant la sortie ou future = refus | La date du jour etait mise automatiquement | Champ `date_retour` ; `dateValide()` place dans `inc/db.php` pour les 2 pages |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : la premiere fois , elle cree le fichier pret.sqlite puis le script cree les deux tables et insere les donnees. la seconde fois : le fichier existe deja et le drop table est execute pour supprimer les tables pour ensuite recreer et remplir a nouveau.
Si il y a une erreur sql PDO::ERRMODE_EXCEPTION leve une exception , le script s'arrete et elle indique la cause.
le fichier .sqlite n'est pas verionne car il est generer a chaque modification du script ou l'execution de init.php.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse :  aucune difference entre `<?= ... ?>` et `<?php echo ... ?>` ,  `<?= ... ?>` est juste un racourcci.
$eq['id'] est en char or , on a le id est de type integer dans la base sqltie donc on doit le caster avant de l'envoyer

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : F5 recharge seulement la page d'arrivee (GET), aucun prêt en plus. Non : sans redirection, F5 renvoie le POST, donc risque de doublon ici bloque car l'equipement n'est plus disponible.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : 34 lignes identiques (28 en-tête et navigation, 6 pied de page).
`include` : simple avertissement si le fichier manque, la page continue. `require` : erreur fatale, le script s'arrête.
Fragile : `header.php` compte sur `$titre` et `$pageActive`, donc un oubli, une faute de frappe ou un nom repris ailleurs casse l'affichage.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : non, la requête preparee suffit seulement contre l'injection SQL (valeur envoyee à la base). L'echappement HTML reste necessaire dès qu'une valeur s'affiche dans une page.
Pas interchangeables : le nom `<script>` est bien enregistre par une requête preparee, seul `e()` l'empêche de s'executer.

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | Alerte avec 5 erreurs (nom, e-mail, 2 dates, equipement), aucun prêt ajoute | Oui |
| E-mail invalide | `rabe` : "L'adresse e-mail n'est pas valide.", valeurs conservees | Oui |
| Retour antérieur à la sortie | Sortie 26/12, retour 20/12 : "Le retour ne peut pas avoir lieu avant la sortie.", aucun prêt ajoute | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Prêt ajoute, VP-001 passe de `Disponible` à `Prêté`, redirection vers `detail.php?id=1` | Oui |
| Actualisation (F5) après enregistrement | La fiche se recharge (GET), toujours un seul prêt | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Id 2 envoye de force : "Choisissez un article disponible dans la liste.", aucun prêt ajoute | Oui |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : `$sql = "SELECT * FROM equipements WHERE designation LIKE '%" . $q . "%' ORDER BY reference";`
- **Recherche normale** (valeur saisie et résultat) : `Raspberry` : 1 article, Raspberry Pi 4
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :
  - Requête : `SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference`
  - Affichage : les 4 articles, alors qu'aucun ne porte ce nom
  - Explication : l'apostrophe saisie ferme le texte, la suite devient du SQL. `LIKE '%'` accepte toutes les lignes.
- **Correction appliquée** (copiez la ligne de code) : `$req = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');` puis `$req->execute(['%' . $q . '%']);`
- **Résultat après correction** : 0 article pour `' OR '1'='1`, la saisie est lue comme un simple texte

### Expérience B : faille XSS

- **Ligne de code sans échappement** : `<?= $pret['emprunteur'] ?>`
- **Valeur enregistrée** : `<script>alert('XSS')</script>`
- **Comportement observé dans la page** : une fenêtre `XSS` s'ouvre sur la fiche
- **Explication** : le nom sort tel quel dans le HTML, le navigateur le lit comme du code et l'execute. Le script est en base, donc il touche chaque visiteur de la fiche.
- **Correction appliquée et résultat** : `<?= e($pret['emprunteur']) ?>` ; `<` devient `&lt;`, le nom s'affiche comme du texte

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.


### Échange n° 1

- **Partie / niveau** : partie 3, niveau 2 (traitement du formulaire)
- **Essai seul avant le prompt** (durée, résultat) : liste lue en base et preselection `?equipement=` faites ; `validateForm()` testait seulement `isset()`, `preterEquipement()` etait vide. Temps :  
- **Prompt envoyé** :  Explique comment remplir ces 9 exigences 
- **Réponse retenue** (résumé) : code en 4 groupes : liste filtree, valeurs conservees, validation serveur, transaction puis redirection. 
- **Réponse rejetée ou modifiée**, avec la raison : 
- **Vérification effectuée** : relecture des proposition et test reel dans le navigateur
- **Apprentissage** (une phrase, avec vos mots) :  


### Échange n° 2

- **Partie / niveau** : partie 6, niveau 2 (injection SQL et XSS)
- **Essai seul avant le prompt** (durée, résultat) :  
- **Prompt envoyé** : « Sur mon application locale, ajoute à `liste.php` une recherche avec concatenation pour reproduire l'injection `' OR '1'='1`, puis corrige avec une requête preparee. Retire ensuite `e()` du nom dans `detail.php` pour observer la faille XSS, puis remets-le. Une faille à la fois, avec explication et journal. »
- **Réponse retenue** (résumé) : faille ouverte puis corrigee, une à la fois : `prepare()` contre l'injection SQL, `e()` contre le XSS
- **Réponse rejetée ou modifiée**, avec la raison : aucune
- **Vérification effectuée** : fenêtre `XSS` vue dans mon navigateur ; injection SQL testee  dans mon navigateur . 
- **Apprentissage** (une phrase, avec vos mots) :  

### Échange n° 3

- **Partie / niveau** : partie 7, niveau 3 (defi A, retour de prêt)
- **Essai seul avant le prompt** (durée, résultat) :  
- **Prompt envoyé** : Ajoute dans l'historique un bouton Enregistrer le retour pour les prêts en cours. `retour.php` accepte seulement POST, renseigne la date de retour effective et remet l'equipement à `Disponible` dans une transaction. 
- **Réponse retenue** (résumé) : `retour.php` en POST seulement, date et etat dans une transaction, bouton dans l'historique. Code ecrit par l'IA
- **Réponse rejetée ou modifiée**, avec la raison : l'IA mettait la date du jour automatiquement. Modifie : la consigne demande de la renseigner, donc champ date + validation serveur
- **Vérification effectuée** : retour du Raspberry Pi 4 au 18/12 dans mon navigateur, avec 2 captures
- **Apprentissage** (une phrase, avec vos mots) :  



*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `PHP Fatal error: Uncaught PDOException: SQLSTATE[HY000]: General error: 1 unrecognized token: "' ORDER BY reference"` in `liste.php:9` | Recherche d'une apostrophe seule : `$q` colle dans le SQL, l'apostrophe ferme le texte trop tôt | `prepare()` avec `LIKE ?`, puis `execute()` | Ne jamais coller une valeur saisie dans une requête |
| Aucun message : le bouton du formulaire n'envoie rien (`formulaire.php`) | `type="button"` n'envoie pas un formulaire | `type="submit"` | Tester l'envoi avant d'ecrire le traitement |
| Aucun message : la ligne de liste vide ne s'affiche jamais (`liste.php`) | `$equipements <= 0` compare un tableau à un nombre, toujours faux | `$equipements === []` | Tester aussi le cas sans aucun article |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A, retour de prêt
- **Démarche suivie** :
  1. `retour.php` : POST seulement (GET = 405), prêt inconnu = 404
  2. Date de retour et etat `Disponible` dans une seule transaction, `rollBack()` en cas de panne
  3. Bouton et champ date dans l'historique, seulement pour les prêts en cours
  4. Validation serveur : date vide, avant la sortie ou future = refus
- **Résultat** (captures dans `journal/seance-02/captures/`) : prêt du 01/12 rendu le 18/12, Raspberry Pi 4 passe de `Prêté` à `Disponible`, bouton Emprunter de retour
  - Avant : ![Avant le retour](<captures/bouton et date de retour.png>)
  - Après : ![Après le retour](<captures/details rendu.png>)
- **Limites constatées** : pas de connexion, donc n'importe qui peut enregistrer un retour ; un retour saisi avec une mauvaise date ne se corrige pas ; un prêt prevu plus tard ne peut pas être annule

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

*Reponses redigees avec l'aide de l'IA.*

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET lit : les valeurs sont dans l'adresse, par exemple `liste.php?q=` ou `detail.php?id=1`. POST modifie : les valeurs sont dans le corps de la requête, par exemple l'ajout d'un prêt ou `retour.php`.

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Avec une concatenation, la saisie peut devenir du SQL (`' OR '1'='1`). Avec une requête preparee, la valeur part à part et reste une simple valeur.

**3. Rôle de `htmlspecialchars`, et faille évitée**

> Il transforme les caractères speciaux (`<` devient `&lt;`) avant l'affichage. Le navigateur montre le texte au lieu de l'executer : il evite la faille XSS.

**4. Pourquoi rediriger après un POST réussi ?**

> Pour que F5 recharge une page en GET, sans renvoyer le formulaire. Cela evite un double enregistrement.

**5. Différence entre `include` et `require`**

> Fichier absent : `include` donne un avertissement et la page continue, `require` donne une erreur fatale et le script s'arrête.

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> 1. Chaque page melange SQL, traitement et HTML, donc elle est difficile à relire et à tester. 2. Les requêtes sur `equipements` et `prets` sont dispersees dans plusieurs pages : changer une table oblige à toutes les modifier.

---

## 9. Bilan

- **Une notion maintenant claire** : les injections sql
- **Une notion encore floue** : 
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : 
- **Part du travail assistée par l'IA** (estimation en %) : environ 40 % 
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. Couleurs de pastille selon l'etat ecrites deux fois : `liste.php` et `detail.php`
  2. Même structure de transaction (`beginTransaction`, `commit`, `rollBack`) repetee dans `formulaire.php` et `retour.php`
  3. SQL, traitement et HTML melanges dans chaque page ; requêtes sur `equipements` dispersees dans 4 pages
- **Question à poser en début de séance 3** : où placer les requêtes SQL pour ne plus les repeter dans chaque page ? 

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | X |
| Connexion et requêtes avec PDO | ☐ | ☐ | X | ☐ |
| Requêtes préparées | ☐ | ☐ | X | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | X | ☐ |
| Échappement et failles XSS | ☐ | ☐ | X | ☐ |

---

## 10. Liste de contrôle avant rendu

- [X] `php init.php` recrée la base sans erreur
- [X] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-02/` du dépôt public
- [ ] Captures dans `journal/seance-02/captures/`
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
