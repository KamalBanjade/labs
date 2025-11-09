using Microsoft.AspNetCore.Mvc;

namespace Lab32_17_KamalBanjade.Controllers
{
    public class SessionController : Controller
    {
        public IActionResult SetSession()
        {
            HttpContext.Session.SetString("FullName", "Kamal Banjade");
            HttpContext.Session.SetInt32("Age", 22);
            return RedirectToAction("ShowSession");
        }

        public IActionResult ShowSession()
        {
            string fullName = HttpContext.Session.GetString("FullName");
            int? age = HttpContext.Session.GetInt32("Age");
            TempData["FullName"] = fullName;
            TempData["Age"] = age;
            return View();
        }

        public IActionResult DeleteSession()
        {
            HttpContext.Session.Remove("FullName");
            HttpContext.Session.Remove("Age");
            return RedirectToAction("ShowSession");
        }
    }
}
