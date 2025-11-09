using Lab25_17_KamalBanjade.Models;
using Microsoft.AspNetCore.Mvc;
using static System.Runtime.InteropServices.JavaScript.JSType;

namespace Lab25_17_KamalBanjade.Controllers
{
    public class SimpleInterestController : Controller
    {
        [HttpGet]
        public IActionResult Calculate()
        {
            return View();
        }

        [HttpPost]
        public IActionResult Calculate(Data obj)
        {
            return View("ViewDetails", obj);
        }

        public IActionResult ViewDetails()
        {
            return View();
        }
    }
}
