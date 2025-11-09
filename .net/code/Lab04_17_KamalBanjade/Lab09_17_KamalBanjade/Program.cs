using System;
using System.Collections.Generic;
using System.Linq;
using System.Text;
using System.Threading.Tasks;

namespace Lab09_17_KamalBanjade
{
    internal class Program
    {
        static void Main(string[] args)
        {
            IPerson personA = new Student();
            personA.ShowName();
            IPerson personB = new Teacher();
            personB.ShowName();
            Console.ReadLine();
        }
    }

    interface IPerson
    {
        void ShowName();
    }

    class Student : IPerson
    {
        public void ShowName()
        {
            Console.WriteLine("Alice (Student)");
        }
    }

    class Teacher : IPerson
    {
        public void ShowName()
        {
            Console.WriteLine("Mr. Smith (Teacher)");
        }
    }
}
