using Microsoft.AspNetCore.Mvc;
using Lab26_17_KamalBanjade.Models;

namespace Lab26_17_KamalBanjade.Controllers
{
    public class Student : Controller
    {
        [HttpGet]
        public IActionResult Create()
        {
            return View();
        }

        [HttpPost]
        public IActionResult Create(StudentDetails obj)
        {
            return View("ViewDetails", obj);
        }

        [HttpGet]
        public IActionResult ViewDetails()
        {
            return View();
        }
    }
}
