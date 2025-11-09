using System;
using System.Data.SqlClient;

namespace Lab22_17_KamalBanjade
{
    internal class Program
    {
        static void Main(string[] args)
        {
            string connectionString = "Data Source=(localdb)\\mssqllocaldb;database=kathforddb;Integrated Security=true;";
            using (SqlConnection con = new SqlConnection(connectionString))
            {
                SqlCommand cmd = new SqlCommand("SELECT * FROM tblStudent", con);
                con.Open();
                SqlDataReader reader = cmd.ExecuteReader();
                Console.WriteLine("Student Records (using SqlDataReader):");
                while (reader.Read())
                {
                    Console.WriteLine(
                        $"Id: {reader["Id"]}, Name: {reader["name"]}, Age: {reader["age"]}, Gender: {reader["gender"]}, Country: {reader["country"]}"
                    );
                }
                con.Close();
            }
            Console.ReadLine();
        }
    }
}
