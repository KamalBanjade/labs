using System;
using System.Collections.Generic;
using System.Linq;
using System.Text;
using System.Threading.Tasks;

namespace Lab12_17_CasualExample
{
    public abstract class Animal
    {
        public abstract void Speak();
    }
    public class Dog : Animal
    {
        public override void Speak()
        {
            Console.WriteLine("Dog says: Woof!");
        }
    }
    public class Cat : Animal
    {
        public override void Speak()
        {
            Console.WriteLine("Cat says: Meow!");
        }
    }
    internal class Program
    {
        static void Main(string[] args)
        {
            Animal a;
            a = new Dog();
            a.Speak();
            a = new Cat();
            a.Speak();
            Console.ReadLine();
        }
    }
}
