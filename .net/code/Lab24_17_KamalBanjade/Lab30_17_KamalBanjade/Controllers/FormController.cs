using Lab30_17_KamalBanjade.Models;
using Microsoft.AspNetCore.Mvc;
using System.Data;
using Microsoft.Data.SqlClient;

namespace Lab30_17_KamalBanjade.Controllers
{
    public class FormController : Controller
    {
        private readonly string connectionString = "Server=(localdb)\\MSSQLLocalDB;Database=kathforddb;Trusted_Connection=true;";

        public IActionResult Create()
        {
            ViewBag.Students = GetAllStudent();
            return View(new Form());
        }

        [HttpPost]
        public IActionResult Create(Form model)
        {
            if (ModelState.IsValid)
            {
                using (SqlConnection con = new SqlConnection(connectionString))
                {
                    using (SqlCommand cmd = new SqlCommand("INSERT INTO tblStudent (Name, Age, Gender, Country) VALUES (@a, @b, @c, @d)", con))
                    {
                        cmd.Parameters.AddWithValue("@a", model.Name);
                        cmd.Parameters.AddWithValue("@b", model.Age);
                        cmd.Parameters.AddWithValue("@c", model.Gender);
                        cmd.Parameters.AddWithValue("@d", model.Country);
                        con.Open();
                        cmd.ExecuteNonQuery();
                    }
                }
                TempData["Message"] = "Record Inserted Successfully";
                return RedirectToAction("Create");
            }
            ViewBag.Students = GetAllStudent();
            return View(model);
        }

        public DataTable GetAllStudent()
        {
            using (SqlConnection con = new SqlConnection(connectionString))
            {
                SqlCommand cmd = new SqlCommand("SELECT * FROM tblStudent", con);
                DataTable dt = new DataTable();
                SqlDataAdapter da = new SqlDataAdapter(cmd);
                da.Fill(dt);
                return dt;
            }
        }
    }
}
