using Microsoft.AspNetCore.Mvc;
using Lab36_17_KamalBanjade.Models;
using Microsoft.Data.SqlClient;

namespace Lab36_17_KamalBanjade.Controllers
{
    public class LoginController : Controller
    {
        private readonly string connStr = "Server=(localdb)\\MSSQLLocalDB;Database=kathforddb;Trusted_Connection=true;";

        [HttpGet]
        public IActionResult Index() => View(new LoginModel());

        [HttpPost]
        public IActionResult Index(LoginModel model)
        {
            bool authenticated = false;
            using (SqlConnection con = new SqlConnection(connStr))
            {
                var sql = "SELECT COUNT(*) FROM tblUsers WHERE Username=@username AND Password=@password";
                SqlCommand cmd = new SqlCommand(sql, con);
                cmd.Parameters.AddWithValue("@username", model.Username);
                cmd.Parameters.AddWithValue("@password", model.Password);
                con.Open();
                var count = (int)cmd.ExecuteScalar();
                authenticated = count > 0;
            }
            ViewBag.Message = authenticated ? "Login Success!" : "Login Failed.";
            return View(model);
        }
    }
}
