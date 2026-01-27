# 📸 Album Photos

![LARAVEL](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)

> **Album Photos** est une application web dynamique permettant de stocker, visualiser et organiser une galerie d'images personnelle. Ce projet a été conçu pour mettre en pratique les interactions entre PHP et une base de données MySQL (upload de fichiers, affichage dynamique, gestion CRUD).

---

## 🎯 Fonctionnalités

* 📤 **Upload d'images** : Interface d'ajout de fichiers (JPG, PNG, GIF) avec vérification des extensions.
* 🖼️ **Galerie Responsive** : Affichage des photos sous forme de grille adaptative (CSS Grid/Flexbox).
* 🔍 **Vue Détail** : Affichage des images en taille réelle.
* 🗑️ **Gestion** : Possibilité de supprimer des images de la galerie (suppression en BDD et du fichier serveur).
* 💾 **Persistance** : Stockage des chemins et métadonnées en base de données MySQL.

---

## 🛠️ Stack Technique

* **Back-End** : PHP 8 (Natif)
* **Base de données** : MySQL
* **Front-End** : Laravel / Blade / CSS3
* **Environnement de Dev** : WAMP / Laragon (Apache)

---

## 🚀 Installation et Lancement

Pour tester le projet en local sur votre machine :

### 1. Cloner le dépôt
Rendez-vous dans votre dossier serveur `www` (WAMP) ou `htdocs` (XAMPP) et lancez la commande suivante :

```bash
git clone https://github.com/LucasTernel/Album-Photos.git
```

### 2. Configuration de la Base de Données
1. Ouvrez **phpMyAdmin** (généralement sur `http://localhost/phpmyadmin`).
2. Créez une nouvelle base de données nommée : `album_photos`.
3. Cliquez sur l'onglet **Importer**.
4. Sélectionnez le fichier SQL situé à la racine du projet : `database.sql`.
5. Cliquez sur **Exécuter** pour créer les tables.

### 3. Connexion
Vérifiez les paramètres de connexion dans votre fichier de configuration PHP (souvent `db.php` ou en haut de `index.php`) :

```php
// Exemple de configuration (à adapter selon votre WAMP/XAMPP)
$host = 'localhost';
$dbname = 'album_photos';
$username = 'root';
$password = ''; // Souvent vide sur WAMP, 'root' sur MAMP
```

### 4. Accès
Ouvrez votre navigateur et accédez à l'URL suivante :
`http://localhost/Album-Photos`

---

## 📂 Structure du Projet

```text
Album-Photos/
├── css/             # Feuilles de style (style.css)
├── img/             # Dossier de stockage des uploads
├── includes/        # Fichiers PHP réutilisables (header, footer, db)
├── index.php        # Page d'accueil (Galerie)
├── upload.php       # Script de traitement d'envoi
├── delete.php       # Script de suppression
├── database.sql     # Structure SQL à importer
└── README.md        # Documentation
```

## 👤 Auteur

**Lucas Ternel**

* 🌍 [Mon Portfolio](https://lucasternel.com)
* 💼 [LinkedIn](https://www.linkedin.com/in/lucas-ternel-9017762bb/)
* 🐙 [GitHub](https://github.com/LucasTernel)
