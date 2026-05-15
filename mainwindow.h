#ifndef MAINWINDOW_H
#define MAINWINDOW_H

#include <QMainWindow>
#include <QTableWidget>
#include <QPushButton>
#include <QLabel>

class MainWindow : public QMainWindow
{
    Q_OBJECT

private:
    QTableWidget *tableCommandes;
    QPushButton *btnCharger;
    QPushButton *btnAccepter;
    QPushButton *btnRefuser;
    QPushButton *btnCalculerPrix;
    QPushButton *btnTerminer;
    QLabel *lblInfo;

    int getIdCommandeSelectionnee();
    int getQuantiteSelectionnee();
    QString getTypeCommandeSelectionnee();

private slots:
    void chargerCommandes();
    void accepterCommande();
    void refuserCommande();
    void calculerPrixPatch();
    void terminerCommande();

public:
    explicit MainWindow(QWidget *parent = nullptr);
};

#endif
