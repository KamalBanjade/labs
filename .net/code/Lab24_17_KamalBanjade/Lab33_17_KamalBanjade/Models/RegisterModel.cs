using System.ComponentModel.DataAnnotations;

namespace Lab33_17_KamalBanjade.Models
{
    public class RegisterModel
    {
        [Required(ErrorMessage = "Username is required")]
        public string Username { get; set; }

        [Required(ErrorMessage = "Number is required")]
        [RegularExpression(@"^\d+$", ErrorMessage = "Only digits allowed")]
        public string Number { get; set; }

        [Required(ErrorMessage = "Password is required")]
        [StringLength(8, MinimumLength = 8, ErrorMessage = "Password must be exactly 8 characters")]
        public string Password { get; set; }

        [Required(ErrorMessage = "Confirm password is required")]
        [Compare("Password", ErrorMessage = "Passwords do not match")]
        public string ConfirmPassword { get; set; }
    }
}
