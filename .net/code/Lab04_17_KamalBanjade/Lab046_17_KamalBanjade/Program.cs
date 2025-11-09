using System;


namespace Lab06_17_KamalBanjade
{
    internal class Program
    {
        static void Main(string[] args)
        {
            Car car = new Car();
            Console.WriteLine($"Car Model: {car.model}, Speed: {car.speed}");
            Console.ReadLine();
        }
    }
    class Vehicle
    {
        public int speed;
        public Vehicle()
        {
            this.speed = 10;
        }
    }

    class Car : Vehicle
    {
        public string model;

        public Car() : base()
        {
            this.model = "BMW";
        }
    }

}
