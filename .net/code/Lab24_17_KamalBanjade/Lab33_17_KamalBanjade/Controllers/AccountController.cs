using Lab33_17_KamalBanjade.Models;
using Microsoft.AspNetCore.Mvc;

namespace Lab33_17_KamalBanjade.Controllers
{
    public class AccountController : Controller
    {
        [HttpGet]
        public IActionResult Register()
        {
            return View();
        }

        [HttpPost]
        public IActionResult Register(RegisterModel model)
        {
            if (!ModelState.IsValid)
                return View(model);

            ViewBag.Message = "Registration successful!";
            return View();
        }
    }
}
