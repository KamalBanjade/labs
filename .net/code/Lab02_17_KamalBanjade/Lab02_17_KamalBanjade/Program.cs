using System;

namespace Lab02_17_KamalBanjade
{
    internal class Program
    {
        static void Main(string[] args)
        {
            int sum = 0;
            int[,] a = new int[2, 4] {
                {1, 2, 3, 4},
                {5, 6, 7, 8}
            };

            for (int i = 0; i < 2; i++)
            {
                for (int j = 0; j < 4; j++)
                {
                    Console.Write($"Adding: {a[i, j]}  ");
                    sum += a[i, j];
                }
                Console.WriteLine($"=> Row sum: {sum}");
            }
            Console.ReadLine();
        }
    }
}
