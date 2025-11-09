using System;
using System.Collections.Generic;

namespace Lab18_17_KamalBanjade
{
    internal class Program
    {
        static void Main(string[] args)
        {
            Dictionary<int, string> courses = new Dictionary<int, string>();
            courses.Add(1, "Mathematics");
            courses.Add(2, "Physics");
            courses.Add(3, "Chemistry");
            courses.Add(4, "Biology");

            Console.WriteLine("Dictionary contents:");
            foreach (KeyValuePair<int, string> kvp in courses)
            {
                Console.WriteLine($"{kvp.Key}: {kvp.Value}");
            }

            if (courses.ContainsKey(2))
            {
                courses.Remove(2);
                Console.WriteLine("\nRemoved item with key 2.");
            }

            Console.WriteLine("\nDictionary after removal:");
            foreach (var kvp in courses)
            {
                Console.WriteLine($"{kvp.Key}: {kvp.Value}");
            }

            string checkCourse = "Mathematics";
            if (courses.ContainsValue(checkCourse))
            {
                Console.WriteLine($"\nCourse \"{checkCourse}\" exists in the dictionary.");
            }
            else
            {
                Console.WriteLine($"\nCourse \"{checkCourse}\" does not exist in the dictionary.");
            }

            Console.ReadLine();
        }
    }
}
