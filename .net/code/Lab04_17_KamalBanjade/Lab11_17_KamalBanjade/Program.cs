using System;
using System.Collections.Generic;
using System.Linq;
using System.Text;
using System.Threading.Tasks;

namespace Lab11_17_CasualExample
{
    public delegate void ComputeDelegate(int x, int y);
    public class Calculator
    {
        public void Add(int x, int y)
        {
            Console.WriteLine("Addition result: " + (x + y));
        }
        public void Subtract(int x, int y)
        {
            Console.WriteLine("Subtraction result: " + (x - y));
        }
    }
    internal class Program
    {
        static void Main(string[] args)
        {
            Calculator calc = new Calculator();
            ComputeDelegate operations = calc.Add;
            operations += calc.Subtract;
            operations(15, 5);
            Console.ReadLine();
        }
    }
}
