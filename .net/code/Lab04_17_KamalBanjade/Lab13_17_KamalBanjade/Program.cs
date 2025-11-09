using System;
using System.Collections.Generic;
using System.Linq;
using System.Text;
using System.Threading.Tasks;

namespace Lab13_17_CasualExample
{
    internal class Program
    {
        static void Main(string[] args)
        {
            int numerator, denominator, result;
            Console.WriteLine("Enter denominator:");
            denominator = Int32.Parse(Console.ReadLine());
            Console.WriteLine("Enter numerator:");
            numerator = Int32.Parse(Console.ReadLine());
            try
            {
                if (denominator == 0)
                {
                    throw new ZeroDivisionException();
                }
                result = numerator / denominator;
                Console.WriteLine("Computed Value: {0}", result);
            }
            catch (ZeroDivisionException e)
            {
                e.DisplayError();
            }
            Console.ReadLine();
        }
    }
    class ZeroDivisionException : Exception
    {
        public void DisplayError()
        {
            Console.WriteLine("Error: Cannot divide by zero!");
        }
    }
}
