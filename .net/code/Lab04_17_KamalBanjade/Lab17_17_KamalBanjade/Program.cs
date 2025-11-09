using System;

namespace Lab17_17_KamalBanjade
{
    public class EMPLOYEE
    {
        public string Name { get; set; }
        public int Age { get; set; }

        public EMPLOYEE(string name, int age)
        {
            Name = name;
            Age = age;
        }

        public virtual void ShowInfo()
        {
            Console.WriteLine($"Name: {Name}, Age: {Age}");
        }
    }

    public class ENGINEER : EMPLOYEE
    {
        public string Specialization { get; set; }

        public ENGINEER(string name, int age, string specialization) : base(name, age)
        {
            Specialization = specialization;
        }

        public override void ShowInfo()
        {
            base.ShowInfo();
            Console.WriteLine($"Role: Engineer, Specialization: {Specialization}");
        }

        public void DesignProject()
        {
            Console.WriteLine($"{Name} is designing a project in {Specialization}.");
        }
    }

    public class DOCTOR : EMPLOYEE
    {
        public string Field { get; set; }

        public DOCTOR(string name, int age, string field) : base(name, age)
        {
            Field = field;
        }

        public override void ShowInfo()
        {
            base.ShowInfo();
            Console.WriteLine($"Role: Doctor, Field: {Field}");
        }

        public void TreatPatient()
        {
            Console.WriteLine($"{Name} is treating a patient in {Field}.");
        }
    }

    internal class Program
    {
        static void Main(string[] args)
        {
            ENGINEER eng = new ENGINEER("Kamal", 21, "Software");
            DOCTOR doc = new DOCTOR("Ram", 40, "Cardiology");

            eng.ShowInfo();
            eng.DesignProject();

            Console.WriteLine();

            doc.ShowInfo();
            doc.TreatPatient();

            Console.ReadLine();
        }
    }
}
