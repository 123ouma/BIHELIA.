# Évaluation 2 — Matrice de traçabilité
Projet Jira BIH uniquement. Quatre epics BIH-1 à BIH-4. Toutes les stories et les 16 tests existaient dans Jira lors de la vérification du 27/12/2026. Le backlog validé est dans Backlog_valide.csv ; les clés effectives ci-dessous correspondent aux éléments de Jira. Aucun statut externe modifié.

| Sprint | Story | Corrections / contrôle | Cas PHPUnit / Xray |
|---|---|---|---|
| 1 | BIH-5 Inscription | Validation d'un e-mail unique, parcours d'inscription existant contrôlé par tests | T01 BIH-17, T02 BIH-18 |
| 1 | BIH-6 Authentification | Accès selon le rôle, mot de passe invalide, déconnexion ; test de non-régression | T03 BIH-19, T04 BIH-20 |
| 1 | BIH-7 Profil | Nom et e-mail obligatoires, validation et persistance ; vérification d'e-mail | T05 BIH-21 |
| 1 | BIH-8 Catalogue | Visibilité : disponible et stock positif, pagination ; catégories corrigées | T06 BIH-22 |
| 1 | BIH-9 Fiche | Fiche existante, identifiant absent donne 404, prix cohérent | T07 BIH-23 |
| 1 | BIH-10 Recherche | Recherche par nom/description, catégories ID/nom compatibles, résultat vide | T08 BIH-24 |
| 1 | BIH-14 CRUD | Stock admin, prix valide, catégories, création/modification/suppression | T14 BIH-30 |
| 2 | BIH-11 Panier | Quantité minimale 1, stock maximum, prix serveur | T09 BIH-25, T10 BIH-26 |
| 2 | BIH-12 Coupon | Coupon actif, dates, limite, réductions plafonnées, type amount/percent | T11 BIH-27, T12 BIH-28 |
| 2 | BIH-13 Commande | Transaction, verrouillage, lignes et stock, coupon, total serveur, paiement carte simulé | T13 BIH-29 |
| 2 | BIH-15 Statuts | Rôle admin, statuts cohérents et affichage | T15 BIH-31 |
| 2 | BIH-16 Offres | Pivot FK corrigé, promotion active et coupon unique | T16 BIH-32 |

Toutes les assertions PHPUnit ci-dessus sont **à exécuter**. Il s'agit d'une implémentation et non d'une preuve de conformité. Tests de régression inclus quand une fonctionnalité existait déjà. Les prix sont en TND, livraison originale de 7 TND préservée dans le checkout. Les ventes confirmées seulement sont utilisées pour les agrégats IA. Le paiement carte est une simulation, aucun prestataire de paiement.

## Xray — exécutions réelles
- Plan BIH-34 : 16 tests. Exécution prévue BIH-33 existante ; ne pas la marquer PASS sans preuves.
- Faire deux campagnes distinctes : Sprint 1 T01–T08 et T14 (9 tests), Sprint 2 T09–T13, T15–T16 (7 tests). Réutiliser BIH-33 pour la première si son périmètre peut être ajusté ; créer une autre Test Execution BIH pour Sprint 2, l'associer à BIH-34. Sinon conserver BIH-33 comme campagne globale et créer les deux exécutions par sprint.
- Pour chaque test manuel lancer la procédure dans Jira, joindre capture ou trace réelle (console PHPUnit XML, état avant/après, éventuels défauts). Reporter Pass/Fail/Blocked seulement si constaté, sinon To Do. Si échec, créer un Bug BIH, lier le Test et la Story, corriger sur branche BIH, rejouer. Ne pas créer de faux bug.
- Exporter les résultats effectifs, détails des défauts et couverture puis clôturer les stories uniquement une fois DoD satisfaite. Les suites PHPUnit fournissent une vérification complémentaire et ne mettent pas automatiquement à jour les tests Xray de type manuel.

## Git — branches
La copie comporte des patchs locaux numérotés avec les clés BIH, sur la base du snapshot. Pour conserver les vrais commits du dépôt GitHub :
1. Extraire le ZIP dans un dossier séparé. Depuis un autre dossier, cloner le vrai dépôt : `git clone https://github.com/123ouma/BIHELIA..git BIHELIA-evaluation2-git`.
2. Dans ce clone, vérifier `git status`, `git log -1 --oneline`, `git branch -a`. Le SHA de référence est fb1d947e28ff972312c3ba968ec0bf4c497ce65b. Ne pas écraser une branche existante. Si le SHA a changé, vérifier le diff avant d'appliquer.
3. Créer `git switch -c evaluation-2`. Avec Git Bash, appliquer les fichiers `git am "/chemin/vers/archive-extraite/patches/"*.patch`. Si conflit : `git am --abort`, examiner l'écart et appliquer les fichiers individuellement dans la branche, sans toucher main.
4. Exemple de branches futures pour les véritables corrections : `BIH-10/recherche-catalogue`, `BIH-13/checkout`, `BIH-16/offres`. Commits et PR citent les clés Jira. Intégrer les branches vers evaluation-2, pas main. Les patchs regroupent déjà les changements par étape (Sprint 1, Sprint 2, tests et bonus).
5. Après vérification locale, pour publier seulement la branche de copie : `git push -u origin evaluation-2`. Ne pas ouvrir de PR ciblant main ; ne jamais utiliser force-push.
6. Les bonus IA sont des extensions d'évaluation, pas des tickets inventés ; les changements sont documentés sans créer de fausse clé Jira.

L'intégration GitHub/Jira était connectée, mais les commits locaux ne sont pas encore poussés : ils ne constituent pas des preuves Jira. Aucun changement au projet SCRUM.

## Definition of Done à vérifier
- [ ] Chaque Given/When/Then vérifié.
- [ ] Tests réels Xray, avec preuve et résultat non inventé.
- [ ] Commit ou PR associé à la clé BIH.
- [ ] Aucun effet sur base ou main originales.
- [ ] Vérification locale et validation du PO ; rapport d'évaluation complété.
