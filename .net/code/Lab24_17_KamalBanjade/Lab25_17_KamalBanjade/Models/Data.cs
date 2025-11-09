namespace Lab25_17_KamalBanjade.Models
{
    public class Data
    {
        public int Principal { get; set; }
        public int Rate { get; set; }
        public int Time { get; set; }

        public double SimpleInterest
        {
            get { return (Principal * Rate * Time) / 100.0; }
        }
    }
}
