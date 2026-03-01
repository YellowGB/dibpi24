using System;

class Program
{
    static (double, string, bool) Prc(double[] sg, double[] wg)
    {
        double tw = 0;
        double ts = 0;
        for (int i = 0; i < sg.Length; i++)
        {
            ts += sg[i] * wg[i];
            tw += wg[i];
        }
        double fg = ts / tw;
        double thr = 10;
        string lt = "";
        if (fg >= 16)
            lt = "A";
        else if (fg >= 14)
            lt = "B";
        else if (fg >= 12)
            lt = "C";
        else if (fg >= thr)
            lt = "D";
        else
            lt = "F";
        bool p = fg >= thr;
        return (fg, lt, p);
    }

    static void Main()
    {
        var r = Prc(new double[] { 15, 12, 18, 9 }, new double[] { 2, 3, 4, 1 });
        Console.WriteLine(r.Item1 + " " + r.Item2 + " " + r.Item3);
    }
}
