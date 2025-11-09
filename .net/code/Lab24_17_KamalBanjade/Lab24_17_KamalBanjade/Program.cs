using System;
using System.Data;
using System.Data.SqlClient;
using System.Security.Cryptography.X509Certificates;

namespace ADO
{
    internal class Program
    {
        static string ConnectionString = "Data Source=(localdb)\\mssqllocaldb;database=kathforddb;Integrated Security = true;";
        static string Q1 = "Insert into tblStudent(name, age, gender, country) Values(@a,@b,@c,@d)";
        static string Q2 = "Select Top 3* from tblStudent";
        static string Q3 = "Update tblStudent set name=@a, age=@b where id=@id";
        static string Q4 = " Delete from tblStudent where id=@id";
        static void Main(string[] args)
        {
            CreateStudent("Ram Thapa", 21, "Male", "Nepal");
            GetAllStudent();
            UpdateStudent(1004,"Ram Only", 56);
            DeleteStudent(1004);
        }
        public static void CreateStudent(string name, int age, string gender, string country)
        {
            using(SqlConnection con = new SqlConnection(ConnectionString))
            {
                SqlCommand cmd = new SqlCommand(Q1, con);
                cmd.Parameters.AddWithValue("@a", name);
                cmd.Parameters.AddWithValue("@b", age);
                cmd.Parameters.AddWithValue("@c",gender);
                cmd.Parameters.AddWithValue("@d", country);

                con.Open();
                cmd.ExecuteNonQuery();
                con.Close();
            }
        }

        public static void GetAllStudent()
        {
            using( SqlConnection con = new SqlConnection(ConnectionString))
            {
                SqlCommand cmd = new SqlCommand(Q2, con);
                SqlDataAdapter da = new SqlDataAdapter(cmd);
                DataTable dt = new DataTable();

                da.Fill(dt);
                foreach(DataRow row in dt.Rows)
                {
                    Console.WriteLine($"Id: {row["id"]}, name : {row["name"]}, gender:{row["gender"]}, country: {row["country"]}");
                }
            }
        }

        public static void UpdateStudent(int id,string name, int age)
        {
            using(SqlConnection con = new SqlConnection(ConnectionString))
            {
                SqlCommand cmd = new SqlCommand(Q3, con);
                cmd.Parameters.AddWithValue("@id", id);
                cmd.Parameters.AddWithValue("@a", name);
                cmd.Parameters.AddWithValue("@b", age);

                con.Open();
                cmd.ExecuteNonQuery();
                con.Close();
            }
        }

        public static void DeleteStudent(int id)
        {
            using (SqlConnection con = new SqlConnection(ConnectionString))
            {
                SqlCommand cmd = new SqlCommand(Q4, con);
                cmd.Parameters.AddWithValue("@id", id);
                con.Open();
                cmd.ExecuteNonQuery();
                con.Close();
            }
        }
    }

}