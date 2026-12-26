# Préparation de la séance 2 : installation de PHP

| | |
|---|---|
| **Numéro ETU** |ETU003659 |
| **Système** (Windows, macOS, Linux et version) | Windows|
| **Méthode d'installation** |Installation rapide avec winget |
| **Durée de l'installation** |5 min |

## Résultats des tests

**Test 1, `php -v` :**

PS C:\Users\randr> php -v
PHP 8.5.14 (cli) (built: Dec 15 2026 22:46:35) (ZTS Visual C++ 2022 x64)
Copyright (c) The PHP Group
Built by The PHP Group
Zend Engine v4.5.14, Copyright (c) Zend Technologies
    with Zend OPcache v8.5.14, Copyright (c), by Zend Technologies

**Test 2, extensions :**

PS C:\Users\randr> php -m
[PHP Modules]
bcmath
calendar
Core
ctype
curl
date
dom
exif
fileinfo
filter
gd
hash
iconv
intl
json
lexbor
libxml
mbstring
mysqli
mysqlnd
odbc
openssl
pcre
PDO
pdo_mysql
PDO_ODBC
pdo_pgsql
pdo_sqlite
pgsql
Phar
random
readline
Reflection
session
SimpleXML
SPL
sqlite3
standard
tokenizer
uri
xml
xmlreader
xmlwriter
Zend OPcache
zip
zlib

[Zend Modules]
Zend OPcache

**Test 3, `php test.php` :**

PS C:\Users\randr\Documents\test> php test.php
PHP 8.5.14 fonctionne
SQLite OK : Aina

**Test 4, serveur intégré** (fonctionne : oui ou non) : oui

## Difficultés rencontrées

| Message d'erreur exact | Cause trouvée | Solution appliquée |
|---|---|---|
| | | |

## Usage de l'IA (si utilisée)

Prompt envoyé, réponse retenue, vérification effectuée :
donne moi la liste des extension necessaire a installer sur php, la liste des extensions a decommenter dans le fichier de configurations , verification par ligne de commande : php -m qui donne la liste des extensiions installe
