#include "database.h"

#include <QSqlDatabase>
#include <QSqlQuery>
#include <QSqlError>
#include <QSqlRecord>
#include <QVariant>

bool Database::connecter(QString *erreur)
{
    if(QSqlDatabase::contains("connexion_mysql"))
    {
        QSqlDatabase db = QSqlDatabase::database("connexion_mysql");
        if(db.isOpen()) return true;
    }

    QSqlDatabase db = QSqlDatabase::addDatabase("QMYSQL", "connexion_mysql");
    db.setHostName("127.0.0.1");
    db.setPort(3306);
    db.setDatabaseName("PS");
    db.setUserName("root");
    db.setPassword("");

    if(!db.open())
    {
        if(erreur) *erreur = db.lastError().text();
        return false;
    }

    return true;
}

QVector<Commande> Database::chargerCommandes(QString *erreur)
{
    QVector<Commande> commandes;

    if(!connecter(erreur)) return commandes;

    QSqlDatabase db = QSqlDatabase::database("connexion_mysql");

    QString sql =
        "SELECT "
        "c.idCommande, "
        "cc.nom, "
        "cc.telephone, "
        "cc.email, "
        "c.mesure, "
        "c.quantite, "
        "CASE WHEN pp.idPatchPerso IS NULL THEN 'template' ELSE 'personnalise' END AS typeCommande, "
        "sc.libelle, "
        "IFNULL(pp.prixcalculer, 0) AS prixcalculer "
        "FROM Commande c "
        "INNER JOIN CompteClient cc ON c.idCompte = cc.idCompte "
        "LEFT JOIN statusCmd sc ON c.idstatues = sc.idstatues "
        "LEFT JOIN PatchPersonaliser pp ON c.idCommande = pp.idCommande "
        "ORDER BY c.idCommande DESC";

    QSqlQuery query(db);

    if(!query.exec(sql))
    {
        if(erreur) *erreur = query.lastError().text();
        return commandes;
    }

    while(query.next())
    {
        Commande c;
        c.idCommande = query.value(0).toInt();
        c.nomClient = query.value(1).toString();
        c.telephone = query.value(2).toString();
        c.email = query.value(3).toString();
        c.mesure = query.value(4).toString();
        c.quantite = query.value(5).toInt();
        c.typeCommande = query.value(6).toString();
        c.etat = query.value(7).toString();
        c.prixCalcule = query.value(8).toDouble();
        commandes.push_back(c);
    }

    return commandes;
}

bool Database::changerStatus(int idCommande, const QString &status, QString *erreur)
{
    if(!connecter(erreur)) return false;

    QSqlDatabase db = QSqlDatabase::database("connexion_mysql");

    QSqlQuery query(db);
    query.prepare(
        "UPDATE Commande "
        "SET idstatues = (SELECT idstatues FROM statusCmd WHERE libelle = :status LIMIT 1) "
        "WHERE idCommande = :idCommande"
    );

    query.bindValue(":status", status);
    query.bindValue(":idCommande", idCommande);

    if(!query.exec())
    {
        if(erreur) *erreur = query.lastError().text();
        return false;
    }

    return true;
}

bool Database::envoyerPrixPatchPerso(int idCommande, double prix, QString *erreur)
{
    if(!connecter(erreur)) return false;

    QSqlDatabase db = QSqlDatabase::database("connexion_mysql");

    QSqlQuery query(db);
    query.prepare(
        "UPDATE PatchPersonaliser "
        "SET prixcalculer = :prix "
        "WHERE idCommande = :idCommande"
    );

    query.bindValue(":prix", prix);
    query.bindValue(":idCommande", idCommande);

    if(!query.exec())
    {
        if(erreur) *erreur = query.lastError().text();
        return false;
    }

    return true;
}

bool Database::ajouterProduitRealise(int idCommande, int quantiteRealisee, QString *erreur)
{
    if(!connecter(erreur)) return false;

    QSqlDatabase db = QSqlDatabase::database("connexion_mysql");

    QSqlQuery query(db);
    query.prepare(
        "INSERT INTO ProduitRealise (quantiteRealisee, dateRealisation, idCommande) "
        "VALUES (:quantiteRealisee, CURRENT_DATE, :idCommande)"
    );

    query.bindValue(":quantiteRealisee", quantiteRealisee);
    query.bindValue(":idCommande", idCommande);

    if(!query.exec())
    {
        if(erreur) *erreur = query.lastError().text();
        return false;
    }

    return true;
}

int Database::getQuantiteCommande(int idCommande, QString *erreur)
{
    if(!connecter(erreur)) return -1;

    QSqlDatabase db = QSqlDatabase::database("connexion_mysql");

    QSqlQuery query(db);
    query.prepare("SELECT quantite FROM Commande WHERE idCommande = :idCommande");
    query.bindValue(":idCommande", idCommande);

    if(!query.exec())
    {
        if(erreur) *erreur = query.lastError().text();
        return -1;
    }

    if(query.next()) return query.value(0).toInt();

    if(erreur) *erreur = "Commande introuvable.";
    return -1;
}


bool Database::estCommandePersonnalisee(int idCommande, QString *erreur)
{
    if(!connecter(erreur)) return false;

    QSqlDatabase db = QSqlDatabase::database("connexion_mysql");

    QSqlQuery query(db);
    query.prepare("SELECT COUNT(*) FROM PatchPersonaliser WHERE idCommande = :idCommande");
    query.bindValue(":idCommande", idCommande);

    if(!query.exec())
    {
        if(erreur) *erreur = query.lastError().text();
        return false;
    }

    if(query.next()) return query.value(0).toInt() > 0;

    if(erreur) *erreur = "Commande introuvable.";
    return false;
}
