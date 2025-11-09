using System;
using System.Collections.Generic;
using System.Linq;

namespace Lab24_17_KamalBanjade
{
    internal class Program
    {
        static void Main(string[] args)
        {
            CreateStudent("Aarav", 22, "Male", "Nepal");
            GetAllStudents();
            UpdateStudent(1, "Aarav Updated", 23);
            DeleteStudent(1);

            Console.ReadKey();
        }

        // CREATE
        public static void CreateStudent(string name, int age, string gender, string country)
        {
            using (var db = new kathforddbEntities())
            {
                var student = new tblStudent
                {
                    name = name,
                    age = age,
                    gender = gender,
                    country = country
                };
                db.tblStudents.Add(student);
                db.SaveChanges();
                Console.WriteLine("Student added.");
            }
        }

        // READ
        public static void GetAllStudents()
        {
            using (var db = new kathforddbEntities())
            {
                var students = db.tblStudents.ToList();
                Console.WriteLine("All Student Records (from Entity Framework):");
                foreach (var s in students)
                {
                    Console.WriteLine($"ID: {s.Id}, Name: {s.name}, Age: {s.age}, Gender: {s.gender}, Country: {s.country}");
                }
            }
        }

        // UPDATE
        public static void UpdateStudent(int id, string newName, int newAge)
        {
            using (var db = new kathforddbEntities())
            {
                var student = db.tblStudents.Find(id);
                if (student != null)
                {
                    student.name = newName;
                    student.age = newAge;
                    db.SaveChanges();
                    Console.WriteLine("Student updated.");
                }
                else
                {
                    Console.WriteLine("Student not found!");
                }
            }
        }

        // DELETE
        public static void DeleteStudent(int id)
        {
            using (var db = new kathforddbEntities())
            {
                var student = db.tblStudents.Find(id);
                if (student != null)
                {
                    db.tblStudents.Remove(student);
                    db.SaveChanges();
                    Console.WriteLine("Student deleted.");
                }
                else
                {
                    Console.WriteLine("Student not found!");
                }
            }
        }
    }
}
