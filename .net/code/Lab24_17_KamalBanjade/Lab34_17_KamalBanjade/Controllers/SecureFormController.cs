using Microsoft.AspNetCore.Mvc;

namespace Lab34_17_KamalBanjade.Controllers
{
    public class SecureFormController : Controller
    {
        [HttpGet]
        public IActionResult Index()
        {
            return View();
        }

        [HttpPost]
        [ValidateAntiForgeryToken]
        public IActionResult Index(string message)
        {
            ViewBag.Message = "Form submitted safely! Value: " + message;
            return View();
        }
    }
}
