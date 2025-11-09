using Microsoft.AspNetCore.Mvc;

namespace Lab31_17_KamalBanjade.Controllers
{
    public class CookieController : Controller
    {
        public IActionResult CreateCookie()
        {
            // Create cookies
            Response.Cookies.Append("FullName", "Kamal Banjade");
            Response.Cookies.Append("Age", "22");
            return RedirectToAction("RetrieveCookie");
        }

        public IActionResult RetrieveCookie()
        {
            // Retrieve cookies
            var fullName = Request.Cookies["FullName"];
            var age = Request.Cookies["Age"];

            TempData["FullName"] = fullName;
            TempData["Age"] = age;
            return View();
        }

        public IActionResult DeleteCookie()
        {
            // Delete cookies
            Response.Cookies.Delete("FullName");
            Response.Cookies.Delete("Age");
            return RedirectToAction("RetrieveCookie");
        }
    }
}
