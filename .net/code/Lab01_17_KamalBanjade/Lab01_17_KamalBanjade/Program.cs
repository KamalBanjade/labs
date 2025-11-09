using System;

namespace Lab01_17_KamalBanjade
{
    internal class Program
    {
        static void Main(string[] args)
        {
            Console.WriteLine("Enter the first to add : ");
            int x = Convert.ToInt32(Console.ReadLine());
            Console.WriteLine("Enter the second number to add : ");
            int y = Convert.ToInt32(Console.ReadLine());
            Operation ope = new Operation(x, y);
            ope.Addition();
            Console.ReadLine();
        }
    }
    public class Operation
    {
        int a;
        int b;

        public Operation(int a, int b)
        {
            this.a = a;
            this.b = b;
        }
        public void Addition()
        {
            Console.WriteLine($"The sum of {a} and {b} is {a + b}");
        }
    }
}