using Microsoft.AspNetCore.Mvc;
using Lab35_17_KamalBanjade.Models;

namespace Lab35_17_KamalBanjade.Controllers
{
    public class XSSDemoController : Controller
    {
        [HttpGet]
        public IActionResult Index()
        {
            return View(new CommentModel());
        }

        [HttpPost]
        public IActionResult Index(CommentModel model)
        {
            return View(model);
        }
    }
}
