#ifndef PATCH_H
#define PATCH_H

class Patch
{
private:
    int stitches;
    int colors;
    int quantity;
    double machineSpeed;
    double timePerColor;
    double hourlyCost;
    double consumables;
    double markup;

public:
    Patch(int s, int c, int q);

    double calculateTime() const;
    double patchesPerHour() const;
    double costPerPatch() const;
    double pricePerPatch() const;
    double totalPrice() const;
};

#endif
