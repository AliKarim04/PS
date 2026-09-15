#ifndef COMMANDE_H
#define COMMANDE_H

#include <QString>

struct Commande
{
    int idCommande = 0;
    QString nomClient;
    QString telephone;
    QString email;
    QString mesure;
    int quantite = 0;
    QString typeCommande;
    QString etat;
    double prixCalcule = 0.0;
};

#endif
