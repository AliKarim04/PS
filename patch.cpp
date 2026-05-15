#include "patch.h"

Patch::Patch(int s, int c, int q)
{
    stitches = s;
    colors = c;
    quantity = q;

    machineSpeed = 800.0;
    timePerColor = 0.5;
    hourlyCost = 60.0;
    consumables = 2.0;
    markup = 2.0;
}

double Patch::calculateTime() const
{
    return (stitches / machineSpeed) + (colors * timePerColor);
}

double Patch::patchesPerHour() const
{
    double time = calculateTime();
    if(time <= 0) return 0;
    return 60.0 / time;
}

double Patch::costPerPatch() const
{
    double pph = patchesPerHour();
    if(pph <= 0) return 0;
    return consumables + (hourlyCost / pph);
}

double Patch::pricePerPatch() const
{
    return costPerPatch() * markup;
}

double Patch::totalPrice() const
{
    return pricePerPatch() * quantity;
}
