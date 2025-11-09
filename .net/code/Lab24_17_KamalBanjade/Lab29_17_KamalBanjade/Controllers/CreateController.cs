using Microsoft.AspNetCore.Mvc;
using System.Data;
using Microsoft.Data.SqlClient;

namespace Lab29_17_KamalBanjade.Controllers
{
    public class CreateController : Controller
    {
        private readonly string connectionString = "Server=(localdb)\\MSSQLLocalDB;Database=kathforddb;Trusted_Connection=true;";

        public IActionResult Create()
        {
            ViewBag.Students = GetAllStudent();
            return View();
        }

        [HttpPost]
        public IActionResult Create(IFormCollection form)
        {
            string name = form["Name"].ToString();

            if (!int.TryParse(form["Age"], out int age))
            {
                TempData["Message"] = "Please enter a valid age";
                ViewBag.Students = GetAllStudent();
                return View();
            }

            string gender = form["Gender"].ToString();
            string country = form["Country"].ToString();

            using (SqlConnection con = new SqlConnection(connectionString))
            {
                using (SqlCommand cmd = new SqlCommand("INSERT INTO tblStudent (Name, Age, Gender, Country) VALUES (@a, @b, @c, @d)", con))
                {
                    cmd.Parameters.AddWithValue("@a", name);
                    cmd.Parameters.AddWithValue("@b", age);
                    cmd.Parameters.AddWithValue("@c", gender);
                    cmd.Parameters.AddWithValue("@d", country);
                    con.Open();
                    cmd.ExecuteNonQuery();
                }
            }

            TempData["Message"] = "Record Inserted Successfully";
            ViewBag.Students = GetAllStudent();
            return View("Create");
        }

        public DataTable GetAllStudent()
        {
            SqlConnection con = new SqlConnection("Server=(localdb)\\MSSQLLocalDB;Database=kathforddb;Trusted_Connection=true;");
            SqlCommand cmd = new SqlCommand("select * from tblstudent", con);
            DataTable dt = new DataTable();
            SqlDataAdapter da = new SqlDataAdapter(cmd);
            da.Fill(dt);
            return dt;
        }
    }
}