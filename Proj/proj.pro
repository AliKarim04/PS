QT += core gui sql widgets

CONFIG += c++17

TARGET = proj
TEMPLATE = app

SOURCES += \
    main.cpp \
    mainwindow.cpp \
    database.cpp \
    admin.cpp \
    patch.cpp

HEADERS += \
    mainwindow.h \
    database.h \
    admin.h \
    patch.h \
    commande.h
