using System;
using System.Collections.Generic;
using System.Linq;
using System.Text;
using System.Threading.Tasks;

namespace Lab14_17_CasualExample
{
    internal class Program
    {
        static void Main(string[] args)
        {
            RunLongProcess();
            RunShortProcess();
            Console.ReadLine();
        }
        static async void RunLongProcess()
        {
            Console.WriteLine("Starting time-consuming process...");
            await Task.Delay(3000);
            Console.WriteLine("Finished time-consuming process.");
        }
        static void RunShortProcess()
        {
            Console.WriteLine("Starting quick process...");
            Console.WriteLine("Quick process completed.");
        }
    }
}
