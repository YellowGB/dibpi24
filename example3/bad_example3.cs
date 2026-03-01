using System;

class Program
{
    static double Calc(double w, double d, int z)
    {
        double b = 0;
        if (z == 1)
            b = 5.0;
        else if (z == 2)
            b = 8.5;
        else if (z == 3)
            b = 12.0;
        double v = w * 0.5;
        if (w > 50)
            v += (w - 50) * 0.25;
        double k = d * 0.01 * b;
        double m = v + k;
        if (w > 100)
            m *= 1.15;
        if (d > 1000)
            m *= 0.95;
        double tx = m * 0.2;
        m += tx;
        return Math.Round(m, 2);
    }

    static void Main()
    {
        Console.WriteLine(Calc(75, 500, 2));
        Console.WriteLine(Calc(120, 1500, 1));
        Console.WriteLine(Calc(30, 200, 3));
    }
}
