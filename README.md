* Gestion de Bibliothèque - Projet PHP

* Description

Ce projet est une application web de gestion de bibliothèque développée en **PHP (MVC)** avec **MySQL**.

Il permet aux utilisateurs de :

+ Consulter les livres 
+ Ajouter au panier 
+ Emprunter des livres 
+ Voir leurs emprunts
+ Générer une facture

---

* Technologies utilisées

+ PHP (MVC)
+ MySQL
+ HTML / CSS
+ JavaScript

---

* Installation du projet

* Cloner le projet

```bash
git clone https://github.com/TON-USERNAME/gestion-du-biblio-projet-php.git
```

---

* Placer le projet

Mettre le dossier dans :

```
htdocs (XAMPP)
```

Exemple :

```
C:\xampp\htdocs\gestion_biblio
```

---

* Démarrer les services

Lancer :

* Apache 
* MySQL 

---

* Configuration de la base de données

* Créer la base

Ouvrir **phpMyAdmin** puis créer une base :

```
library
```

---

* Importer le dump SQL

Créer un fichier `library.sql` avec ce contenu 

```sql
CREATE DATABASE IF NOT EXISTS library;
USE library;

-- Table users
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    password VARCHAR(255)
);

-- Table books
CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    author VARCHAR(255),
    image VARCHAR(255),
    price DECIMAL(10,2),
    borrow_price DECIMAL(10,2)
);

-- Table borrowings
CREATE TABLE borrowings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    book_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


puis : 
 Import DANS phpMyAdmin



* Configuration base de données




config/database.php




```php
private static $host = 'localhost';
private static $dbname = 'library';
private static $username = 'root';
private static $password = '';




* Lancer le projet

navigateur:


http://localhost/gestion_biblio




* Fonctionnalités

- Gestion des livres (CRUD)
- Panier
- Emprunt avec prix spécial
- Facture dynamique
- Paiement (simulation)
- Interface moderne



*  Améliorations possibles

+ Authentification avancée 
+ Dashboard admin 
+ Paiement réel (Stripe) 
+ Notifications 
+ API REST



*  Auteur

RAYEN MZID. ANAS LOUHICHI



* Licence

Projet académique - usage éducatif.
