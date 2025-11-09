using System.ComponentModel.DataAnnotations;

namespace Lab41_17_KamalBanjade.Models
{
    public class RegistrationDetails
    {
        [Required(ErrorMessage = "Email is required.")]
        [EmailAddress(ErrorMessage = "Please enter a valid email address.")]
        public string email { get; set; }

        [Required(ErrorMessage = "Age is required.")]
        [Range(16, 32, ErrorMessage = "Age must be between 16 and 32.")]
        public int age { get; set; }

        [Required(ErrorMessage = "Code is required")]
        [StringLength(8, MinimumLength = 8, ErrorMessage = "Code must be exactly 8 digits")]
        public string code { get; set; }

        [Required(ErrorMessage = "Password is required.")]
        [StringLength(20, MinimumLength = 6, ErrorMessage = "Password must be between 6 and 20 characters.")]
        public string password { get; set; }

        [Required(ErrorMessage = "Confirm Password is required.")]
        [Compare("password", ErrorMessage = "Confirm Password must match Password.")]
        public string confirmPassword { get; set; }

        [Required(ErrorMessage = "Numeric Value is required.")]
        [RegularExpression(@"^\d+$", ErrorMessage = "Numeric Value must be a number.")]
        public string numericValue { get; set; }
    }
}
