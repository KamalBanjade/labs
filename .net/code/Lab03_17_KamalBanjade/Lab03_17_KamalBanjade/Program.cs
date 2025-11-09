using System;

namespace Lab03_17_KamalBanjade
{
    internal class Program
    {
        static void Main(string[] args)
        {
            int sum = 0;
            int[][] scores = new int[3][]
            {
                new int[] {1, 2, 3},new int[] {4, 5,6,7},new int[] {8,9,10} };
            for (int i = 0; i < scores.Length; i++)
            {
                for(int j=0; j< scores[i].Length; j++)
                {
                    Console.Write(scores[i][j]+" ");
                    sum+= scores[i][j];
                }
                Console.Write("=" +sum);
                sum = 0;
                Console.WriteLine();
            }
            Console.ReadLine();
        }
    }
}
