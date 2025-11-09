using System;
namespace Lab15_17_KamalBanjade
{
    class Group
    {
        private string[] members = new string[5];
        public string this[int index]
        {
            get { return members[index]; }
            set { members[index] = value; }
        }
    }
    internal class Program
    {
        static void Main(string[] args)
        {
            Group group = new Group();
            group[0] = "Tom";
            group[1] = "Sara";
            group[2] = "Liam";
            group[3] = "Nina";
            group[4] = "Cleo";
            for (int i = 0; i < 5; i++)
            {
                Console.WriteLine($"Participant {i}: {group[i]}");
            }
            Console.ReadLine();
        }
    }
}
