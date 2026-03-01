using System;

class Program
{
    static double Calc(double weight, double distance, int zone)
    {
        double rate = 0;
        if (zone == 1)
            rate = 5.0;
        else if (zone == 2)
            rate = 8.5;
        else if (zone == 3)
            rate = 12.0;

        double baseCost = weight * 0.5;
        if (weight > 50)
            baseCost += (weight - 50) * 0.25;

        double distCost = distance * 0.01 * rate;
        double total = baseCost + distCost;

        if (weight > 100)
            total *= 1.15;
        if (distance > 1000)
            total *= 0.95;

        double tax = total * 0.2;
        total += tax;

        return Math.Round(total, 2);
    }

    static void Main()
    {
        Console.WriteLine(Calc(75, 500, 2));
        Console.WriteLine(Calc(120, 1500, 1));
        Console.WriteLine(Calc(30, 200, 3));
    }
}
