using System;
using System.Collections.Generic;

namespace Lab19_17_KamalBanjade
{
    internal class Program
    {
        static void Main(string[] args)
        {
            // Array demonstration
            string[] fruitsArray = new string[3];
            fruitsArray[0] = "Apple";
            fruitsArray[1] = "Banana";
            fruitsArray[2] = "Cherry";
            Console.WriteLine("Array contents:");
            foreach (var fruit in fruitsArray)
            {
                Console.WriteLine(fruit);
            }

            // List demonstration
            List<string> fruitsList = new List<string>();
            fruitsList.Add("Apple");
            fruitsList.Add("Banana");
            fruitsList.Add("Cherry");
            fruitsList.Add("Date"); // Dynamically added

            Console.WriteLine("\nList contents after adding 'Date':");
            foreach (var fruit in fruitsList)
            {
                Console.WriteLine(fruit);
            }

            // Remove an item
            fruitsList.Remove("Banana");
            Console.WriteLine("\nList contents after removing 'Banana':");
            foreach (var fruit in fruitsList)
            {
                Console.WriteLine(fruit);
            }

            string searchItem = "Cherry";
            if (fruitsList.Contains(searchItem))
            {
                Console.WriteLine($"\n'{searchItem}' found in the list.");
            }
            else
            {
                Console.WriteLine($"\n'{searchItem}' not found in the list.");
            }

            Console.ReadLine();
        }
    }
}
