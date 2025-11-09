using System;
using System.Collections.Generic;
using System.Linq;
using System.Text;
using System.Threading.Tasks;

namespace Lab04_17_KamalBanjade
{
    internal class Program
    {
        static void Main(string[] args)
        {
            Rectangle rectangle = new Rectangle();
            rectangle.SetWidth(10);
            rectangle.SetHeight(10);
            Console.WriteLine($"Total area is : " + rectangle.getShape());
            Console.ReadLine();
        }
    }
    class Shape
    {
        protected int width;
        protected int height;
        public void SetWidth(int w) 
        {
            width =w;
        }
        public void SetHeight(int h)
        {
            height = h;
        }

    }
    class Rectangle: Shape
    {
        public int getShape()
        {
            return (width * height);
        }
    }
}
