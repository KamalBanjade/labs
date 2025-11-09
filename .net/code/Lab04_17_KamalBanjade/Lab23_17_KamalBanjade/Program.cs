using System;
using System.Data;
using System.Data.SqlClient;

namespace DataAdapterExample
{
    internal class Program
    {
        static void Main(string[] args)
        {
            string connectionString = "Data Source=(localdb)\\mssqllocaldb;database=kathforddb;Integrated Security=true;";

            using (SqlConnection connection = new SqlConnection(connectionString))
            {
                string query = "SELECT * FROM tblStudent";

                SqlDataAdapter adapter = new SqlDataAdapter(query, connection);
                DataTable table = new DataTable();

                adapter.Fill(table);

                Console.WriteLine("Student Records (Using SqlDataAdapter):");
                Console.WriteLine("--------------------------------------");

                foreach (DataRow row in table.Rows)
                {
                    Console.WriteLine(
                        $"Id: {row["Id"]}, Name: {row["name"]}, Age: {row["age"]}, Gender: {row["gender"]}, Country: {row["country"]}"
                    );
                }
            }

            Console.ReadLine();
        }
    }
}
