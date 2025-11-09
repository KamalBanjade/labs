using Microsoft.AspNetCore.Mvc;
using Lab41_17_KamalBanjade.Models;

namespace Lab41_17_KamalBanjade.Controllers
{
    public class RegistrationController : Controller
    {
        public IActionResult Register()
        {
            return View(new RegistrationDetails());
        }

        [HttpPost]
        public IActionResult Register(RegistrationDetails registrationDetails)
        {
            if (ModelState.IsValid)
            {
                ViewBag.Message = "Registration successful!";
                return View("Success");
            }
            else
            {
                return View(registrationDetails);
            }
        }
        public IActionResult Success()
        {
            return View();
        }
    }
}
