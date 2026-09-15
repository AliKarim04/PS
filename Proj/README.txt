PROJET QT - ADMIN COMMANDES

1) Importer la base de donnees
- Ouvrir MySQL/phpMyAdmin
- Executer le fichier schema.sql

2) Ouvrir le projet
- Ouvrir Qt Creator
- File > Open File or Project
- Choisir proj.pro

3) Important
Ce projet utilise QtSql avec le driver QMYSQL.
Si Qt affiche une erreur du type: Driver not loaded QMYSQL,
il faut installer/activer le driver MySQL de Qt.

4) Connexion BD dans database.cpp
Par defaut:
Host: 127.0.0.1
Port: 3306
Database: PS
User: root
Password: vide

5) Fonctionnalites
- Afficher les commandes avec les infos client
- Accepter une commande
- Refuser une commande
- Calculer le prix d'un patch personnalise et l'envoyer a la BD
- Terminer une commande seulement si quantite realisee = quantite commandee
- Changer automatiquement l'etat de la commande

6) Etats utilises
1: en_attente
2: acceptee
3: refusee
4: terminee
