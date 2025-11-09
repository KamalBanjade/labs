using Lab27_17_KamalBanjade.Models;
using Microsoft.AspNetCore.Mvc;

namespace Lab27_17_KamalBanjade.Controllers
{
    public class CarController : Controller
    {
        [HttpGet]
        public IActionResult EnterDetails()
        {
            return View();
        }

        [HttpPost]
        public IActionResult EnterDetails(Car car)
        {
            return View("ShowDetails", car);
        }

        public IActionResult ShowDetails()
        {
            return View();
        }
    }
}
