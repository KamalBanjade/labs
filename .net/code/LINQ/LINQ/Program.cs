using System;
using System.Collections.Generic;
using System.Linq;

namespace LINQ
{
    class Employee
    {
        public int Id { get; set; }
        public string Name { get; set; }
        public string Gender { get; set; }
        public string Country { get; set; }
        public int Salary { get; set; }
        public DateTime RegDate { get; set; }
        public DateTime Dob { get; set; }
    }

    internal class Program
    {
        static void Main(string[] args)
        {
            List<Employee> employees = new List<Employee>
            {
                new Employee { Id = 1, Name = "Sunil Chaudhary", Gender = "Male", Country = "Nepal", Salary = 40000, RegDate = DateTime.Parse("2024-08-27"), Dob = DateTime.Parse("1999-08-27") },
                new Employee { Id = 2, Name = "Suraj Sapkota", Gender = "Male", Country = "Nepal", Salary = 50000, RegDate = DateTime.Parse("2024-08-27"), Dob = DateTime.Parse("1998-01-03") },
                new Employee { Id = 3, Name = "Sita Thapa", Gender = "Female", Country = "China", Salary = 80000, RegDate = DateTime.Parse("2024-08-27"), Dob = DateTime.Parse("1997-02-24") },
                new Employee { Id = 4, Name = "Mohan Ghimire", Gender = "Male", Country = "India", Salary = 30000, RegDate = DateTime.Parse("2024-08-26"), Dob = DateTime.Parse("1995-05-26") },
                new Employee { Id = 5, Name = "Dina Shrestha", Gender = "Female", Country = "Nepal", Salary = 20000, RegDate = DateTime.Parse("2024-08-25"), Dob = DateTime.Parse("1994-08-27") },
                new Employee { Id = 6, Name = "Ritesh Kafle", Gender = "Male", Country = "India", Salary = 50000, RegDate = DateTime.Parse("2024-08-25"), Dob = DateTime.Parse("1997-08-27") },
                new Employee { Id = 7, Name = "Rima Nepal", Gender = "Female", Country = "India", Salary = 90000, RegDate = DateTime.Parse("2024-08-26"), Dob = DateTime.Parse("2000-08-27") }
            };
            Console.WriteLine("1. Fetch all records from table.");
            var allEmployees = employees.ToList();

            foreach (var emp in allEmployees)
            {
                Console.WriteLine($"ID: {emp.Id}, Name: {emp.Name}, Gender: {emp.Gender}, Country: {emp.Country}, Salary: {emp.Salary}, RegDate: {emp.RegDate.ToShortDateString()}, DOB: {emp.Dob.ToShortDateString()}");
            }

            Console.WriteLine("\n 2. Fetch all records from table with Name asc order.");
            List<Employee> sortedByName = employees.OrderBy(e => e.Name).ToList();
            foreach (var emp in sortedByName)
            {
                Console.WriteLine($"ID: {emp.Id}, Name: {emp.Name}, Gender: {emp.Gender}, Country: {emp.Country}, Salary: {emp.Salary}, RegDate: {emp.RegDate.ToShortDateString()}, DOB: {emp.Dob.ToShortDateString()}");
            }
            
            Console.WriteLine("\n 3. Fetch all records from table with Name desc order.");
            List<Employee> sortedByNameDesc = employees.OrderByDescending(e => e.Name).ToList();
            foreach (var emp in sortedByNameDesc)
            {
                Console.WriteLine($"ID: {emp.Id}, Name: {emp.Name}, Gender: {emp.Gender}, Country: {emp.Country}, Salary: {emp.Salary}, RegDate: {emp.RegDate.ToShortDateString()}, DOB: {emp.Dob.ToShortDateString()}");
            }
            
            Console.WriteLine("\n 4. Fetch top 3 records from table.");
            List<Employee> Top3 = employees.Take(3).ToList();
            foreach (var emp in Top3)
            {
                Console.WriteLine($"ID: {emp.Id}, Name: {emp.Name}, Gender: {emp.Gender}, Country: {emp.Country}, Salary: {emp.Salary}, RegDate: {emp.RegDate.ToShortDateString()}, DOB: {emp.Dob.ToShortDateString()}"); 
            }
            
            Console.WriteLine("\n 5. Find average salary from given table.");
            double avgSalary = employees.Average(e => e.Salary);
            Console.WriteLine($"Average Salary: {avgSalary}");
            
            Console.WriteLine("\n 6. Fetch all employee whose country is Nepal and China.");
            List<Employee> nepAndChina = employees.Where(e => e.Country == "Nepal"|| e.Country=="China").ToList();
            foreach (var emp in nepAndChina)
            {
                Console.WriteLine($"ID: {emp.Id}, Name: {emp.Name}, Gender: {emp.Gender}, Country: {emp.Country}, Salary: {emp.Salary}, RegDate: {emp.RegDate.ToShortDateString()}, DOB: {emp.Dob.ToShortDateString()}"); 
            }
            
            Console.WriteLine("\n 7. Fetch all employees registered in August.");
            List<Employee> augustEmployees = employees
                .Where(e => e.RegDate.Month == 8)
                .ToList();

            foreach (var emp in augustEmployees)
            {
                Console.WriteLine($"ID: {emp.Id}, Name: {emp.Name}, Gender: {emp.Gender}, Country: {emp.Country}, Salary: {emp.Salary}, RegDate: {emp.RegDate.ToShortDateString()}, DOB: {emp.Dob.ToShortDateString()}"); 
            }

            Console.WriteLine("\n 8. Fetch all records of employees registered between 8/26/2024 and 8/28/2024.");
            DateTime startDate = new DateTime(2024, 8, 26);
            DateTime endDate = new DateTime(2024, 8, 28);

            List<Employee> betEmployees = employees
                .Where(e => e.RegDate >= startDate && e.RegDate <= endDate).ToList();

            foreach (var emp in betEmployees)
            {
                Console.WriteLine(
                    $"ID: {emp.Id}, Name: {emp.Name}, Gender: {emp.Gender}, Country: {emp.Country}, Salary: {emp.Salary}, RegDate: {emp.RegDate.ToShortDateString()}, DOB: {emp.Dob.ToShortDateString()}");
            }

            Console.WriteLine("\n 9. Order by Name (asc) then by Salary:");
            var orderedEmp = employees
                .OrderBy(e => e.Name)
                .ThenBy(e => e.Salary)
                .ToList();

            foreach (var emp in orderedEmp)
            {
                Console.WriteLine($"ID: {emp.Id}, Name: {emp.Name}, Gender: {emp.Gender}, Country: {emp.Country}, Salary: {emp.Salary}, RegDate: {emp.RegDate.ToShortDateString()}, DOB: {emp.Dob.ToShortDateString()}");
            }

            Console.WriteLine("\n10. Employees from Nepal with salary above 60000:");
            var highNepali = employees
                .Where(e => e.Country == "Nepal" && e.Salary > 60000)
                .ToList();

            foreach (var emp in highNepali)
            {
                Console.WriteLine($"ID: {emp.Id}, Name: {emp.Name}, Gender: {emp.Gender}, Country: {emp.Country}, Salary: {emp.Salary}, RegDate: {emp.RegDate.ToShortDateString()}, DOB: {emp.Dob.ToShortDateString()}");
            }

            Console.WriteLine("\n11. Sum of all employee salaries:");
            int totalSalary = employees.Sum(e => e.Salary);
            Console.WriteLine($"Total Salary = {totalSalary}");

            Console.WriteLine("\n12. Max salary:");
            int maxSalary = employees.Max(e => e.Salary);
            Console.WriteLine($"Maximum Salary = {maxSalary}");


            Console.WriteLine("\n13. Min salary:");
            int minSalary = employees.Min(e => e.Salary);
            Console.WriteLine($"Minimum Salary = {minSalary}");


            Console.WriteLine("\n14. Get Id, Name, Salary:");
            foreach (var emp in employees)
            {
                Console.WriteLine($"ID: {emp.Id}, Name: {emp.Name}, Salary: {emp.Salary}");
            }
            
            Console.WriteLine("\n15. Get Id, Name, 30% of Salary:");
            foreach (var emp in employees)
            {
                double thirtyPercent = emp.Salary * 0.3;
                Console.WriteLine($"ID: {emp.Id}, Name: {emp.Name}, 30% Salary: {thirtyPercent}");
            }


            Console.WriteLine("\n16. Employees whose name starts with 'S':");
            var sNames = employees
                .Where(e => e.Name.StartsWith("S", StringComparison.OrdinalIgnoreCase))
                .ToList();

            foreach (var emp in sNames)
            {
                Console.WriteLine($"ID: {emp.Id}, Name: {emp.Name}, Gender: {emp.Gender}, Country: {emp.Country}, Salary: {emp.Salary}, RegDate: {emp.RegDate.ToShortDateString()}, DOB: {emp.Dob.ToShortDateString()}");
            }


            Console.WriteLine("\n17. Number of female employees:");
            int femaleCount = employees.Count(e => e.Gender.Equals("Female", StringComparison.OrdinalIgnoreCase));
            Console.WriteLine($"Female Employees = {femaleCount}");


            Console.WriteLine("\n18. Count of Male and Female employees:");
            var genderCount = employees
                .GroupBy(e => e.Gender)
                .Select(g => new { Gender = g.Key, Count = g.Count() });

            foreach (var g in genderCount)
            {
                Console.WriteLine($"Gender: {g.Gender}, Count: {g.Count}");
            }

            Console.WriteLine("\n19. Sum of Salaries by Gender:");
            var salaryByGender = employees
                .GroupBy(e => e.Gender)
                .Select(g => new { Gender = g.Key, TotalSalary = g.Sum(e => e.Salary) });

            foreach (var g in salaryByGender)
            {
                Console.WriteLine($"Gender: {g.Gender}, Total Salary: {g.TotalSalary}");
            }
            Console.ReadLine();
        } 
    }
}