#include "mainwindow.h"
#include "database.h"
#include "admin.h"
#include "commande.h"

#include <QWidget>
#include <QVBoxLayout>
#include <QHBoxLayout>
#include <QHeaderView>
#include <QMessageBox>
#include <QInputDialog>
#include <QAbstractItemView>

MainWindow::MainWindow(QWidget *parent)
    : QMainWindow(parent)
{
    setWindowTitle("Administration des commandes");
    resize(1050, 600);

    QWidget *central = new QWidget(this);
    QVBoxLayout *mainLayout = new QVBoxLayout(central);

    lblInfo = new QLabel("Selectionnez une commande puis choisissez une action.", this);

    tableCommandes = new QTableWidget(this);
    tableCommandes->setColumnCount(9);
    tableCommandes->setHorizontalHeaderLabels({
        "ID", "Client", "Telephone", "Email", "Mesure", "Quantite", "Type", "Etat", "Prix calcule"
    });
    tableCommandes->horizontalHeader()->setSectionResizeMode(QHeaderView::Stretch);
    tableCommandes->setSelectionBehavior(QAbstractItemView::SelectRows);
    tableCommandes->setSelectionMode(QAbstractItemView::SingleSelection);
    tableCommandes->setEditTriggers(QAbstractItemView::NoEditTriggers);

    btnCharger = new QPushButton("Charger", this);
    btnAccepter = new QPushButton("Accepter", this);
    btnRefuser = new QPushButton("Refuser", this);
    btnCalculerPrix = new QPushButton("Calculer prix patch personnalise", this);
    btnTerminer = new QPushButton("Terminer commande", this);

    QHBoxLayout *buttonsLayout = new QHBoxLayout();
    buttonsLayout->addWidget(btnCharger);
    buttonsLayout->addWidget(btnAccepter);
    buttonsLayout->addWidget(btnRefuser);
    buttonsLayout->addWidget(btnCalculerPrix);
    buttonsLayout->addWidget(btnTerminer);

    mainLayout->addWidget(lblInfo);
    mainLayout->addWidget(tableCommandes);
    mainLayout->addLayout(buttonsLayout);

    setCentralWidget(central);

    connect(btnCharger, &QPushButton::clicked, this, &MainWindow::chargerCommandes);
    connect(btnAccepter, &QPushButton::clicked, this, &MainWindow::accepterCommande);
    connect(btnRefuser, &QPushButton::clicked, this, &MainWindow::refuserCommande);
    connect(btnCalculerPrix, &QPushButton::clicked, this, &MainWindow::calculerPrixPatch);
    connect(btnTerminer, &QPushButton::clicked, this, &MainWindow::terminerCommande);

    chargerCommandes();
}

int MainWindow::getIdCommandeSelectionnee()
{
    int row = tableCommandes->currentRow();

    if(row < 0)
    {
        QMessageBox::warning(this, "Erreur", "Veuillez selectionner une commande.");
        return -1;
    }

    return tableCommandes->item(row, 0)->text().toInt();
}

int MainWindow::getQuantiteSelectionnee()
{
    int row = tableCommandes->currentRow();
    if(row < 0) return -1;
    return tableCommandes->item(row, 5)->text().toInt();
}

QString MainWindow::getTypeCommandeSelectionnee()
{
    int row = tableCommandes->currentRow();
    if(row < 0) return "";
    return tableCommandes->item(row, 6)->text();
}

void MainWindow::chargerCommandes()
{
    QString erreur;
    QVector<Commande> commandes = Database::chargerCommandes(&erreur);

    if(!erreur.isEmpty())
    {
        QMessageBox::critical(this, "Erreur BD", erreur);
        return;
    }

    tableCommandes->setRowCount(commandes.size());

    for(int i = 0; i < commandes.size(); i++)
    {
        const Commande &c = commandes[i];

        tableCommandes->setItem(i, 0, new QTableWidgetItem(QString::number(c.idCommande)));
        tableCommandes->setItem(i, 1, new QTableWidgetItem(c.nomClient));
        tableCommandes->setItem(i, 2, new QTableWidgetItem(c.telephone));
        tableCommandes->setItem(i, 3, new QTableWidgetItem(c.email));
        tableCommandes->setItem(i, 4, new QTableWidgetItem(c.mesure));
        tableCommandes->setItem(i, 5, new QTableWidgetItem(QString::number(c.quantite)));
        tableCommandes->setItem(i, 6, new QTableWidgetItem(c.typeCommande));
        tableCommandes->setItem(i, 7, new QTableWidgetItem(c.etat));
        tableCommandes->setItem(i, 8, new QTableWidgetItem(QString::number(c.prixCalcule, 'f', 2)));
    }

    lblInfo->setText("Commandes chargees : " + QString::number(commandes.size()));
}

void MainWindow::accepterCommande()
{
    int id = getIdCommandeSelectionnee();
    if(id == -1) return;

    QString erreur;
    Admin admin;

    if(!admin.accepterCommande(id, &erreur))
    {
        QMessageBox::critical(this, "Erreur", erreur);
        return;
    }

    QMessageBox::information(this, "Succes", "Commande acceptee.");
    chargerCommandes();
}

void MainWindow::refuserCommande()
{
    int id = getIdCommandeSelectionnee();
    if(id == -1) return;

    QString erreur;
    Admin admin;

    if(!admin.refuserCommande(id, &erreur))
    {
        QMessageBox::critical(this, "Erreur", erreur);
        return;
    }

    QMessageBox::information(this, "Succes", "Commande refusee.");
    chargerCommandes();
}

void MainWindow::calculerPrixPatch()
{
    int id = getIdCommandeSelectionnee();
    if(id == -1) return;

    if(getTypeCommandeSelectionnee().trimmed().toLower() != "personnalise")
    {
        QMessageBox::warning(this, "Attention", "Le calcul du prix est uniquement disponible pour les patchs personnalises.");
        return;
    }

    bool ok;

    int stitches = QInputDialog::getInt(this, "Patch personnalise", "Nombre de stitches :", 1000, 1, 1000000, 1, &ok);
    if(!ok) return;

    int colors = QInputDialog::getInt(this, "Patch personnalise", "Nombre de couleurs :", 1, 1, 100, 1, &ok);
    if(!ok) return;

    int quantity = getQuantiteSelectionnee();

    QString erreur;
    double prixTotal = 0.0;
    Admin admin;

    if(!admin.calculerPrixPatchPerso(id, stitches, colors, quantity, &prixTotal, &erreur))
    {
        QMessageBox::critical(this, "Erreur", erreur);
        return;
    }

    QMessageBox::information(this, "Prix calcule", "Prix total : " + QString::number(prixTotal, 'f', 2) + " DH");
    chargerCommandes();
}

void MainWindow::terminerCommande()
{
    int id = getIdCommandeSelectionnee();
    if(id == -1) return;

    if(getTypeCommandeSelectionnee().trimmed().toLower() != "personnalise")
    {
        QMessageBox::warning(this, "Attention", "La validation du produit est reservee uniquement aux patchs personnalises.");
        return;
    }

    bool ok;
    int defaultQuantity = getQuantiteSelectionnee();

    int quantiteRealisee = QInputDialog::getInt(this, "Production", "Quantite realisee :", defaultQuantity, 1, 100000, 1, &ok);
    if(!ok) return;

    QString erreur;
    Admin admin;

    if(!admin.terminerCommande(id, quantiteRealisee, &erreur))
    {
        QMessageBox::critical(this, "Erreur", erreur);
        return;
    }

    QMessageBox::information(this, "Succes", "Commande terminee.");
    chargerCommandes();
}
