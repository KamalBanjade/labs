using System;
using System.Collections.Generic;
using System.Linq;
using System.Text;
using System.Threading.Tasks;

namespace Lab05_17_KamalBanjade
{
    internal class Program
    {
        static void Main(string[] args)
        {
            Rectangle Rect = new Rectangle();
            int area;
            Rect.setWidth(10);
            Rect.setHeight(7);
            area = Rect.getArea();

            Console.WriteLine("Total area:" + Rect.getArea());
            Console.WriteLine("Total paint cost:" + Rect.getCost(area));
            Console.ReadLine();
        }
    }
    class Shape
    {
        protected int width;
        protected int height;

        public void setWidth(int w)
        {
            width = w;
        }
        public void setHeight(int h)
        {
            height = h;
        }
    }

    public interface PaintCost
    {
        int getCost(int area);
    }

    class Rectangle : Shape, PaintCost
    {
        public int getArea()
        {
            return (width * height);
        }
        public int getCost(int area)
        {
            return area * 70;
        }
    }
}
