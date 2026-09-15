#ifndef DATABASE_H
#define DATABASE_H

#include <QString>
#include <QVector>
#include "commande.h"

class Database
{
public:
    static bool connecter(QString *erreur = nullptr);
    static QVector<Commande> chargerCommandes(QString *erreur = nullptr);
    static bool changerStatus(int idCommande, const QString &status, QString *erreur = nullptr);
    static bool envoyerPrixPatchPerso(int idCommande, double prix, QString *erreur = nullptr);
    static bool ajouterProduitRealise(int idCommande, int quantiteRealisee, QString *erreur = nullptr);
    static int getQuantiteCommande(int idCommande, QString *erreur = nullptr);
    static bool estCommandePersonnalisee(int idCommande, QString *erreur = nullptr);
};

#endif
