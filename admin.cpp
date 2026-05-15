#include "admin.h"
#include "database.h"
#include "patch.h"

bool Admin::accepterCommande(int idCommande, QString *erreur)
{
    return Database::changerStatus(idCommande, "acceptee", erreur);
}

bool Admin::refuserCommande(int idCommande, QString *erreur)
{
    return Database::changerStatus(idCommande, "refusee", erreur);
}

bool Admin::calculerPrixPatchPerso(int idCommande, int stitches, int colors, int quantity, double *prixTotal, QString *erreur)
{
    Patch p(stitches, colors, quantity);
    double prix = p.totalPrice();

    if(prixTotal) *prixTotal = prix;

    return Database::envoyerPrixPatchPerso(idCommande, prix, erreur);
}

bool Admin::terminerCommande(int idCommande, int quantiteRealisee, QString *erreur)
{
    int quantiteCommande = Database::getQuantiteCommande(idCommande, erreur);
    if(quantiteCommande < 0) return false;

    if(quantiteRealisee != quantiteCommande)
    {
        if(erreur) *erreur = "La quantite realisee doit etre egale a la quantite commandee.";
        return false;
    }

    if(!Database::ajouterProduitRealise(idCommande, quantiteRealisee, erreur)) return false;

    return Database::changerStatus(idCommande, "terminee", erreur);
}
