using System;
using System.Collections.Generic;
using System.Linq;
using System.Text;
using System.Threading.Tasks;

namespace Lab08_17_KamalBanjade
{
    internal class Program
    {
        static void Main(string[] args)
        {
            Person personOne = new Student();
            Person personTwo = new Teacher();
            Console.WriteLine(personOne.GetName());
            Console.WriteLine(personTwo.GetName());
            Console.ReadLine();
        }
    }

    public class Person
    {
        public virtual string GetName()
        {
            return "Person";
        }
    }

    public class Student : Person
    {
        public override string GetName()
        {
            return "Kamal";
        }
    }

    public class Teacher : Person
    {
        public override string GetName()
        {
            return "Mr. Don";
        }
    }
}
