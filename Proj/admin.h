#ifndef ADMIN_H
#define ADMIN_H

#include <QString>

class Admin
{
public:
    bool accepterCommande(int idCommande, QString *erreur = nullptr);
    bool refuserCommande(int idCommande, QString *erreur = nullptr);
    bool calculerPrixPatchPerso(int idCommande, int stitches, int colors, int quantity, double *prixTotal = nullptr, QString *erreur = nullptr);
    bool terminerCommande(int idCommande, int quantiteRealisee, QString *erreur = nullptr);
};

#endif
