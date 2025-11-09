using System;
using System.Collections.Generic;
using System.Data;
using System.Data.SqlClient;

namespace kamal
{
    internal class Program
    {
        static void Main(string[] args)
        {
            // CRUD demo
            //InsertStudent("sita", 20, "Female", "Nepal");
            //UpdateStudent("Kamal Banjade", 21, "Male", "USA", 1);
            //DeleteStudent(2);
            //GetStudentById(1);
            //GetAllStudents();
            DisplayAllRecordUsingDataReader();


        }

        private static string connectionString = "Data Source=(localdb)\\mssqllocaldb;Integrated Security=true; database=KathfordDb";

        // CREATE
        private static void InsertStudent(string name, int age, string gender, string country)
        {
            using (SqlConnection con = new SqlConnection(connectionString))
            {
                SqlCommand cmd = new SqlCommand("INSERT INTO tblStudent (Name, Age, Gender, Country) VALUES (@a, @b, @c, @d)", con);
                cmd.Parameters.AddWithValue("@a", name);
                cmd.Parameters.AddWithValue("@b", age);
                cmd.Parameters.AddWithValue("@c", gender);
                cmd.Parameters.AddWithValue("@d", country);
                con.Open();
                cmd.ExecuteNonQuery();
                con.Close();
                Console.WriteLine("Student inserted successfully.\n");
            }
        }

        // READ ALL
        private static void GetAllStudents()
        {
            using (SqlConnection con = new SqlConnection(connectionString))
            {
                SqlCommand cmd = new SqlCommand("SELECT * FROM tblStudent", con);
                SqlDataAdapter da = new SqlDataAdapter(cmd);
                DataTable dt = new DataTable();
                da.Fill(dt);

                Console.WriteLine("All Students:\n");
                foreach (DataRow row in dt.Rows)
                {
                    Console.WriteLine($"{row["Id"]}  {row["Name"]}  {row["Age"]}  {row["Gender"]}  {row["Country"]}");
                }
                Console.WriteLine();
            }
        }

        // READ BY ID
        private static void GetStudentById(int id)
        {
            using (SqlConnection con = new SqlConnection(connectionString))
            {
                SqlCommand cmd = new SqlCommand("SELECT * FROM tblStudent WHERE Id = @id", con);
                cmd.Parameters.AddWithValue("@id", id);
                SqlDataAdapter da = new SqlDataAdapter(cmd);
                DataTable dt = new DataTable();
                da.Fill(dt);

                Console.WriteLine($"Student with ID {id}:\n");
                foreach (DataRow row in dt.Rows)
                {
                    Console.WriteLine($"{row["Id"]}  {row["Name"]}  {row["Age"]}  {row["Gender"]}  {row["Country"]}");
                }
                Console.WriteLine();
            }
        }

        // UPDATE
        private static void UpdateStudent(string name, int age, string gender, string country, int id)
        {
            using (SqlConnection con = new SqlConnection(connectionString))
            {
                SqlCommand cmd = new SqlCommand("UPDATE tblStudent SET Name=@a, Age=@b, Gender=@c, Country=@d WHERE Id=@id", con);
                cmd.Parameters.AddWithValue("@a", name);
                cmd.Parameters.AddWithValue("@b", age);
                cmd.Parameters.AddWithValue("@c", gender);
                cmd.Parameters.AddWithValue("@d", country);
                cmd.Parameters.AddWithValue("@id", id);
                con.Open();
                int rows = cmd.ExecuteNonQuery();
                con.Close();

                if (rows > 0)
                    Console.WriteLine("Student updated successfully.\n");
                else
                    Console.WriteLine("Student not found.\n");
            }
        }

        // DELETE
        private static void DeleteStudent(int id)
        {
            using (SqlConnection con = new SqlConnection(connectionString))
            {
                SqlCommand cmd = new SqlCommand("DELETE FROM tblStudent WHERE Id = @id", con);
                cmd.Parameters.AddWithValue("@id", id);
                con.Open();
                int rows = cmd.ExecuteNonQuery();
                con.Close();

                if (rows > 0)
                    Console.WriteLine("Student deleted successfully.\n");
                else
                    Console.WriteLine("Student not found.\n");
            }
        }

        public static void DisplayAllRecordUsingDataReader()
        {
            SqlConnection con = new SqlConnection("Data Source=(localdb)\\mssqllocaldb;Integrated Security=true; database=KathfordDb\"");
            SqlCommand cmd = new SqlCommand("SELECT * FROM tblStudent", con);
            SqlDataReader dr = null;
            con.Open();
            dr = cmd.ExecuteReader();
            while (dr.Read())
            {
                Console.WriteLine("{0}   {1}   {2}   {3}    {4}", (int)dr["Id"], (string)dr["name"], (int)dr["age"], (string)dr["Gender"], (string)dr["country"]);
            }
            dr.Close();
            con.Close();
        }
    }
}
