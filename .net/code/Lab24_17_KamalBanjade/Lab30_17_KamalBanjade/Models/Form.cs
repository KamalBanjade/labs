using System.ComponentModel.DataAnnotations;

namespace Lab30_17_KamalBanjade.Models
{
    public class Form
    {
        public int Id { get; set; }

        [Required(ErrorMessage = "Name is required")]
        public string Name { get; set; }

        [Range(1, 99, ErrorMessage = "Age must be between 1 and 99")]
        public int Age { get; set; }

        [Required(ErrorMessage = "Gender is required")]
        public string Gender { get; set; }

        [Required(ErrorMessage = "Country is required")]
        public string Country { get; set; }
    }

}
