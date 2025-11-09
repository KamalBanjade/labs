using System;
using System.Collections.Generic;
using System.Linq;
using System.Text;
using System.Threading.Tasks;

namespace ORM
{
    class dog
    {
        public string Name { get; set; }
        public int Age { get; set; }
    }
    class Program
    {
        static void Main(string[] args)
        {
            List<dog> dogs = new List<dog>
            {
                new dog { Name = "Buddy", Age = 3 },
                new dog { Name = "Max", Age = 5 },
                new dog { Name = "Bella", Age = 2 },
                new dog { Name = "Charlie", Age = 4 }
            };
           List<dog> filter = dogs.OrderBy(d => d.Age).ToList();
            foreach (var name in filter) {
                Console.WriteLine($"Name:{ name.Name} Age={name.Age}");
            }
            Console.ReadLine();
        }
    }
}
