# BIHELIA — Évaluation 2
Copie de travail indépendante du dépôt `123ouma/BIHELIA.`, snapshot source du commit GitHub `fb1d947e28ff972312c3ba968ec0bf4c497ce65b`. Aucun changement publié sur GitHub, Jira ou SCRUM. Ce dossier ne contient ni la base d'origine, ni le .env d'origine, ni les images privées uploadées dans l'ancienne base. La copie possède les assets versionnés du dépôt.

## 1. Démarrer localement (Windows / VS Code)
Pré-requis : PHP 8.1–8.3 avec extensions Laravel (pdo_mysql, mbstring, openssl, xml, ctype, curl, fileinfo, etc.), Composer 2, MySQL 8, Node.js 20+ et npm, Python 3.11/3.12 pour l'IA. Démarrer MySQL (XAMPP/WAMP ou serveur local compatible MySQL 8). Le projet est Laravel 9.52.

**Ne jamais copier l'ancien .env ; ne jamais exécuter migrate:fresh sur une base existante.**
Créer deux bases neuves dans phpMyAdmin (onglet SQL) ou MySQL :
```sql
CREATE DATABASE bihelia_eval2 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE bihelia_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'bihelia_eval'@'localhost' IDENTIFIED BY 'REMPLACER_PAR_MOT_DE_PASSE_FORT_1';
CREATE USER 'bihelia_test'@'localhost' IDENTIFIED BY 'REMPLACER_PAR_MOT_DE_PASSE_FORT_2';
GRANT ALL PRIVILEGES ON bihelia_eval2.* TO 'bihelia_eval'@'localhost';
GRANT ALL PRIVILEGES ON bihelia_test.* TO 'bihelia_test'@'localhost';
```
Si ces bases existent déjà, vérifier qu'elles sont bien les bases de l'évaluation ; ne pas supprimer leurs données. Si MySQL distingue localhost et 127.0.0.1, créer les comptes avec le host correspondant à la connexion locale. Remplacer les deux mots de passe avant exécution.

Dans PowerShell, ouvrir le dossier **BIHELIA-eval2** (pas le projet initial) :
```powershell
composer install
Copy-Item .env.example .env
Copy-Item .env.testing.example .env.testing
npm ci
npm run build
php artisan key:generate
php artisan key:generate --env=testing
```
Éditer .env : DB_DATABASE=bihelia_eval2, DB_USERNAME=bihelia_eval, DB_PASSWORD=mot de passe 1, DB_HOST=127.0.0.1, DB_PORT=3306, APP_URL=http://127.0.0.1:8000, BIHELIA_DEMO_PASSWORD=un mot de passe de démo de 12 caractères minimum. Conserver MAIL_MAILER=log (aucun mail réel). Dans .env.testing : DB_DATABASE=bihelia_test, DB_USERNAME=bihelia_test, DB_PASSWORD=mot de passe 2. Ne pas partager ces fichiers.
```powershell
php artisan config:clear
php artisan migrate
php artisan storage:link
php artisan db:seed --class=EvaluationDemoSeeder
php artisan serve --host=127.0.0.1 --port=8000
```
Vérifier la base et le compte dédiés avant les migrations. Le seeder refuse toute base autre que bihelia_eval2. Comptes fictifs : admin@bihelia.test et client@bihelia.test, chacun utilise le mot de passe défini. Pour l'inscription normale, le lien de vérification se trouve dans storage/logs/laravel.log (mailer log). Les produits démo sont fictifs ; tu peux ajouter des photos via l'administration. Pour reprendre les vraies données, réaliser un export séparé autorisé, sans écraser le projet initial, importer uniquement dans un autre environnement de test adapté et vérifier les quantités réelles. Ne pas partager de données personnelles.

## 2. Tests PHPUnit (base jetable exclusivement)
```powershell
php artisan config:clear
New-Item -ItemType Directory -Force docs/evidence
php artisan test --filter=Evaluation2 --log-junit docs/evidence/phpunit-eval2.xml
# Si le filtre de classe ne sélectionne pas les 16 méthodes :
vendor/bin/phpunit tests/Feature/Evaluation2 --log-junit docs/evidence/phpunit-eval2.xml
```
Commande Windows alternative : `vendor\bin\phpunit.bat tests/Feature/Evaluation2 --log-junit docs/evidence/phpunit-eval2.xml`.
Le bootstrap de test vérifie APP_ENV=testing et la base MySQL bihelia_test ; RefreshDatabase peut effacer cette base dédiée. Le compte de test ne doit avoir aucun droit ailleurs. Pour lancer les tests sans filtre ambigu, préférer la commande vendor/bin/phpunit ciblée. Les 16 cas sont écrits mais **non exécutés dans l'environnement de préparation (PHP/Composer/MySQL absents)**. Les rapports ne sont à produire qu'après exécution locale. Les tests d'origine sont conservés ; ils ne constituent pas la campagne Xray ciblée.

## 3. Bonus IA A — risque de rupture à 7 jours
```powershell
cd ai
py -3.12 -m venv .venv
.\.venv\Scripts\Activate.ps1
python -m pip install -r requirements.txt
python train_stock.py
python -m unittest discover -s tests -v
```
Un modèle entraîné, le dataset fictif, les prédictions de test et les métriques réelles sont déjà dans ai/artifacts. Ne charger que le fichier joblib fourni par ce projet, jamais un modèle non fiable.
Créer un token local de 32+ caractères avec `python -c "import secrets; print(secrets.token_hex(32))"`. Le copier dans .env Laravel (BIHELIA_AI_TOKEN) et dans la variable d'environnement Python :
```powershell
$env:BIHELIA_AI_TOKEN="REMPLACER_PAR_LE_TOKEN"
python -m uvicorn main:app --host 127.0.0.1 --port 8001
```
Redémarrer Laravel si nécessaire (`php artisan config:clear`). Ouvrir http://127.0.0.1:8000/admin/intelligence comme admin. La prédiction nécessite les délais et commandes de réapprovisionnement renseignés manuellement ; ce ne sont pas des informations présentes dans l'ancien modèle de données. Les ventes moyennes = unités des commandes confirmées, expédiées ou livrées sur les 30 derniers jours / 30. Le score est un résultat synthétique, pas une probabilité calibrée sur BIHELIA.

## 4. Bonus IA B — Text-to-SQL sécurisé
Installer Ollama sur la machine locale, puis :
```powershell
ollama pull qwen2.5:3b
ollama serve
```
Si Ollama est déjà démarré, ne pas lancer une autre instance. Dans MySQL, exécuter database/evaluation/read_only_views.sql **après les migrations**, via un compte administrateur de la base dédiée. Créer un compte séparé :
```sql
CREATE USER 'bihelia_reader'@'localhost' IDENTIFIED BY 'REMPLACER_PAR_MOT_DE_PASSE_FORT_3';
GRANT SELECT ON bihelia_eval2.bi_product_stock TO 'bihelia_reader'@'localhost';
GRANT SELECT ON bihelia_eval2.bi_sales_monthly TO 'bihelia_reader'@'localhost';
GRANT SELECT ON bihelia_eval2.bi_order_summary TO 'bihelia_reader'@'localhost';
SHOW GRANTS FOR 'bihelia_reader'@'localhost';
```
Aucun privilège global, aucun accès à users, ni UPDATE, DELETE, INSERT, DDL. Si le host local est différent, adapter le compte au host réel de connexion. Relancer le serveur Python depuis ai, terminal avec venv active :
```powershell
$env:BIHELIA_AI_TOKEN="MEME_TOKEN_QUE_LARAVEL"
$env:SQL_DATABASE="bihelia_eval2"
$env:SQL_HOST="127.0.0.1"
$env:SQL_USER="bihelia_reader"
$env:SQL_PASSWORD="MOT_DE_PASSE_3"
$env:OLLAMA_URL="http://127.0.0.1:11434"
$env:OLLAMA_MODEL="qwen2.5:3b"
python -m uvicorn main:app --host 127.0.0.1 --port 8001
```
Dans un autre terminal ai (venv active), lancer `python validate_llm.py` : mesure la sélection réelle du modèle sur 6 questions connues, avec fixture SQLite et résultats attendus, génère artifacts/llm_validation_local.json. Ne pas confondre avec la validation SQL MySQL réelle : tester ensuite les 6 questions via l'interface sur la base neuve, vérifier les résultats directement dans les vues et tester une tentative destructive et une question sensible. Le LLM local et MySQL n'ont pas été exécutés ici. Les 3 tests unitaires Python exécutés incluent le contrôle de 6 questions avec un générateur simulé (pas un LLM).

## 5. Jira / Xray / Git
Voir docs/TRACEABILITE.md et docs/EVALUATION_IA.md. Les patchs Git sont livrés à côté du dossier de code. Ils sont optionnels et permettent de conserver l'historique Git d'origine.
