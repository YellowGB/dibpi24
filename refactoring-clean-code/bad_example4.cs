using System;

class Program
{
    static string ProcessOrder(string name, string phone, string addr, string[] items, string code, double dist)
    {
        // check the name
        if (name == "" || name == null)
        {
            return "error";
        }

        // check the phone
        if (phone.Length < 10)
        {
            return "error";
        }

        // check the address
        if (addr == "" || addr == null)
        {
            return "error";
        }

        double total = 0;

        for (int i = 0; i < items.Length; i++)
        {
            if (items[i] == "pizza_s")
                total += 8.99;
            else if (items[i] == "pizza_m")
                total += 12.99;
            else if (items[i] == "pizza_l")
                total += 15.99;
            else if (items[i] == "topping")
                total += 1.50;
            else if (items[i] == "drink_s")
                total += 1.99;
            else if (items[i] == "drink_l")
                total += 2.99;
            else if (items[i] == "fries")
                total += 3.99;
            else if (items[i] == "salad")
                total += 5.49;
            else
                total += 0;
        }

        if (total == 0)
        {
            return "error";
        }

        // apply discount
        double disc = 0;
        if (code == "SAVE10")
        {
            if (total >= 20)
            {
                disc = total * 0.10;
                total = total - disc;
            }
        }
        else if (code == "SAVE20")
        {
            if (total >= 40)
            {
                disc = total * 0.20;
                total = total - disc;
            }
        }
        else if (code == "FLAT5")
        {
            if (total >= 15)
            {
                disc = 5;
                total = total - disc;
            }
        }

        // delivery
        double fee = 0;
        if (dist <= 5)
            fee = 2.99;
        else if (dist <= 15)
            fee = 5.99;
        else if (dist <= 30)
            fee = 8.99;
        else
            return "error";
        total += fee;

        // tax
        double tax = total * 0.13;
        total += tax;

        total = Math.Round(total, 2);

        // build invoice
        string inv = "=== ORDER ===\n";
        inv += "Customer: " + name + "\n";
        inv += "Phone: " + phone + "\n";
        inv += "Address: " + addr + "\n";
        inv += "Items: ";
        for (int i = 0; i < items.Length; i++)
        {
            inv += items[i];
            if (i < items.Length - 1)
                inv += ", ";
        }
        inv += "\n";
        if (disc > 0)
            inv += "Discount (" + code + "): -$" + disc.ToString("F2") + "\n";
        inv += "Delivery fee: $" + fee.ToString("F2") + "\n";
        inv += "Tax (13%): $" + tax.ToString("F2") + "\n";
        inv += "Total: $" + total.ToString("F2") + "\n";
        inv += "=============\n";

        return inv;
    }

    static void Main()
    {
        string result = ProcessOrder(
            "John Doe",
            "5141234567",
            "123 Main St",
            new string[] { "pizza_l", "pizza_m", "topping", "topping", "drink_l", "fries" },
            "SAVE10",
            8
        );
        Console.WriteLine(result);
    }
}
