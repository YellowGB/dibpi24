using System;

class Program
{
    static double[] Calc(double a, double b, double c)
    {
        double r = b / 12 / 100;
        double n = c * 12;
        double x = Math.Pow(1 + r, n);
        double res = a * (r * x) / (x - 1);
        double t = res * n;
        double d = t - a;
        return new double[] { res, t, d };
    }

    static void Main()
    {
        double[] vals = Calc(200000, 3.5, 25);
        Console.WriteLine(vals[0]);
        Console.WriteLine(vals[1]);
        Console.WriteLine(vals[2]);
    }
}
