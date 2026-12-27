# Bonus IA — résultats et limites
## A. Prédiction de rupture
Dataset synthétique de 5 000 produits/situations indépendantes, seed 42. Les variables sont stock initial 0–99, demande moyenne/jour (Gamma plafonnée à 25), délai 1–14 jours, réapprovisionnement 0/10/20/40/80 unités, promotion binaire (30 %). La simulation jour par jour ajoute les réceptions à la date prévue puis retire une demande Poisson avec bruit log-normal, augmentée de 35 % en promo. La classe cible vaut 1 si le stock atteint zéro ou moins à n'importe quel jour de l'horizon de sept jours, sinon 0. Les futures ventes aléatoires ne sont pas des variables d'entrée.
Classes : 2 938 sans rupture (58,76 %), 2 062 avec rupture (41,24 %). Train stratifié 4 000, dont validation 1 000 et apprentissage 3 000 pour la sélection. Test indépendant 1 000 ; refit du modèle sélectionné sur les 4 000. Validation F1 : forêt aléatoire 0,9136 ; régression logistique 0,8845. Seuil décisionnel 0,5.
| Métrique (test) | Baseline stock < 20 | Random Forest |
|---|---:|---:|
| Accuracy | 73,70 % | 93,40 % |
| Precision | 84,33 % | 91,99 % |
| Recall | 44,42 % | 91,99 % |
| F1 | 58,19 % | 91,99 % |
| Faux positifs | 34 | 33 |
| Faux négatifs | 229 | 33 |

Matrice RF (lignes réelles 0/1, colonnes prédites 0/1) : [[555,33],[33,379]]. Baseline [[554,34],[229,183]]. Les faux négatifs peuvent manquer une rupture et les faux positifs conduire à du surstock. Le bruit simulé et les délais de livraison expliquent des erreurs ; le choix du seuil doit être réévalué sur des historiques réels. Ces métriques effectivement calculées ne prouvent pas une performance sur BIHELIA réelle. Fichiers CSV/JSON et script reproductibles dans ai/artifacts et ai/train_stock.py.
Le score de service est la sortie predict_proba non calibrée. Intégration admin, lecture des ventes récentes et seuil stock ; les données de réapprovisionnement sont saisies par l'admin. Pas de commande d'achat automatique.

## B. Text-to-SQL
LLM Ollama local (qwen2.5:3b par défaut), prompt avec schéma logique et six SELECT exacts. Le modèle reçoit la question et les requêtes autorisées, pas les données clients. Le choix doit correspondre à une requête précise, sinon refus. Après validation exacte, l'application exécute la chaîne SQL détenue par le serveur et non la chaîne produite par le LLM. Un compte limité aux trois vues, transaction read-only, timeouts, LIMIT <= 50, authentification par token, accès admin, validation de longueur, rejet des questions destructives ou sensibles. Ce choix restrictif interdit les requêtes SQL arbitraires, même bénignes hors liste.
| Question | Requête attendue | Résultat attendu fixture |
|---|---|---|
| Stock < 10 | low_stock | Huile 3 ; Savon 8 |
| Stocks de tous les produits | all_stock | Eau 45 ; Huile 3 ; Savon 8 |
| Chiffre d'affaires total (livraison incluse, commandes confirmées/expédiées/livrées) | revenue | 120 |
| Nombre de commandes par statut | order_status | cancelled 1, confirmed 1, delivered 1, pending 1 |
| Catalogue disponible | catalogue | Eau 20 ; Huile 15 |
| 5 produits les plus vendus ce mois | top_sales | Huile 5 ; Eau 3 |
Trois méthodes unitaires Python exécutées avec succès : fixture SQLite et générateur simulé (6 questions, résultats exacts), blocage de requêtes et questions interdites, endpoint de stock et authentification. Journal réel ai/artifacts/python_test_run.txt. Un avertissement de dépréciation du TestClient n'a pas bloqué l'exécution.
**LLM réel et MySQL : non exécutés ici.** Exécuter validate_llm.py avec Ollama puis vérifier les mêmes SELECT en MySQL via les vues. La validation SQLite remplace l'expression de date MySQL par son équivalent SQLite ; la syntaxe MySQL n'est donc pas certifiée par ces tests. Le script calcule par question l'exécution, la sélection sémantique et l'exactitude par comparaison au résultat attendu ; compléter la preuve de refus par tests d'injection et absence de droits d'écriture.
