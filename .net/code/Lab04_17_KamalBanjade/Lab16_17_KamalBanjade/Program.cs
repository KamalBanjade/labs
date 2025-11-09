using System;

namespace Lab16_17_KamalBanjade
{
    public partial class ExamplePartial
    {
        public void ShowPartA()
        {
            Console.WriteLine("Executing method from part A");
        }
    }

    public partial class ExamplePartial
    {
        public void ShowPartB()
        {
            Console.WriteLine("Executing method from part B");
        }
    }

    internal class Program
    {
        static void Main(string[] args)
        {
            ExamplePartial obj = new ExamplePartial();
            obj.ShowPartA();
            obj.ShowPartB();
            Console.ReadLine();
        }
    }
}
