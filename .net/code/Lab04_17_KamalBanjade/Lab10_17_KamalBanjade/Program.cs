using System;

namespace Lab10_17_CasualExample
{
    internal class Program
    {
        static void Main(string[] args)
        {
            PersonDelegate personAction;

            personAction = new Student().ShowName;
            personAction();
            personAction = new Teacher().ShowName;
            personAction();
            Console.ReadLine();
        }
    }

    delegate void PersonDelegate();

    class Student
    {
        public void ShowName()
        {
            Console.WriteLine("Student: Kamal");
        }
    }

    class Teacher
    {
        public void ShowName()
        {
            Console.WriteLine("Teacher: Mr. Sunil");
        }
    }
}
