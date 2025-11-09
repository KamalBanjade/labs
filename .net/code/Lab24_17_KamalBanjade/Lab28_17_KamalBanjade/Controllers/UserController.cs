using Lab28_17_KamalBanjade.Models;
using Microsoft.AspNetCore.Mvc;

namespace Lab28_17_KamalBanjade.Controllers
{
    public class UserController : Controller
    {
        [HttpGet]
        public IActionResult Register()
        {
            return View();
        }

        [HttpPost]
        public IActionResult Register(User user)
        {
            if (ModelState.IsValid)
            {
                return View("Success", user);
            }

            return View(user);
        }
    }
}
