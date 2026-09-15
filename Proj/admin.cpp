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
    if(!Database::estCommandePersonnalisee(idCommande, erreur))
    {
        if(erreur && erreur->isEmpty()) *erreur = "Cette action est reservee aux patchs personnalises.";
        return false;
    }

    Patch p(stitches, colors, quantity);
    double prix = p.totalPrice();

    if(prixTotal) *prixTotal = prix;

    return Database::envoyerPrixPatchPerso(idCommande, prix, erreur);
}

bool Admin::terminerCommande(int idCommande, int quantiteRealisee, QString *erreur)
{
    if(!Database::estCommandePersonnalisee(idCommande, erreur))
    {
        if(erreur && erreur->isEmpty()) *erreur = "La validation du produit est reservee uniquement aux patchs personnalises.";
        return false;
    }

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
