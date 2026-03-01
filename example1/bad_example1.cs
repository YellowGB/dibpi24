using System;

class Program
{
    static string Battle()
    {
        return ((Func<int, int, string>)((a, b) => (a == b ? "Draw" : (a > b ? "Player 1 wins" : "Player 2 wins")) + ": " + (a <= 10 ? a.ToString() : (a == 11 ? "Jack" : (a == 12 ? "Queen" : (a == 13 ? "King" : "Ace")))) + " vs " + (b <= 10 ? b.ToString() : (b == 11 ? "Jack" : (b == 12 ? "Queen" : (b == 13 ? "King" : "Ace"))))))(new Random().Next(2, 15), new Random().Next(2, 15));
    }

    static void Main()
    {
        Console.WriteLine(Battle());
        Console.WriteLine(Battle());
        Console.WriteLine(Battle());
    }
}
