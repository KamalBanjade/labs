using System;
using System.Data.SqlClient;

namespace Lab21_17_KamalBanjade
{
    internal class Program
    {
        static void Main(string[] args)
        {
            string connectionString = "Data Source=(localdb)\\mssqllocaldb;database=kathforddb;Integrated Security=true;";

            using (SqlConnection connection = new SqlConnection(connectionString))
            {
                connection.Open();

                // ----- CREATE -----
                SqlCommand insertCommand = new SqlCommand(
                    "INSERT INTO tblStudent (name, age, gender, country) VALUES (@a, @b, @c, @d)",
                    connection
                );
                insertCommand.Parameters.AddWithValue("@a", "Kamal Banjade");
                insertCommand.Parameters.AddWithValue("@b", 21);
                insertCommand.Parameters.AddWithValue("@c", "Male");
                insertCommand.Parameters.AddWithValue("@d", "Nepal");
                insertCommand.ExecuteNonQuery();
                Console.WriteLine("Record Inserted Successfully.");

                // ----- READ -----
                Console.WriteLine("\nAll Student Records:");
                SqlCommand selectCommand = new SqlCommand("SELECT * FROM tblStudent", connection);
                SqlDataReader reader = selectCommand.ExecuteReader();
                while (reader.Read())
                {
                    Console.WriteLine(
                        $"Id: {reader["Id"]}, Name: {reader["name"]}, Age: {reader["age"]}, Gender: {reader["gender"]}, Country: {reader["country"]}"
                    );
                }
                reader.Close();


                // ----- UPDATE -----
                SqlCommand updateCommand = new SqlCommand(
                    "UPDATE tblStudent SET country = @country WHERE name = @name",
                    connection
                );
                updateCommand.Parameters.AddWithValue("@country", "Australia");
                updateCommand.Parameters.AddWithValue("@name", "Kamal Banjade");
                int rowsUpdated = updateCommand.ExecuteNonQuery();
                Console.WriteLine($"\n{rowsUpdated} Record(s) Updated Successfully.");

                // ----- SHOW AFTER UPDATE -----
                Console.WriteLine("\nRecord After Update:");
                SqlCommand afterUpdate = new SqlCommand("SELECT * FROM tblStudent WHERE name = @name", connection);
                afterUpdate.Parameters.AddWithValue("@name", "Kamal Banjade");
                SqlDataReader afterReader = afterUpdate.ExecuteReader();
                while (afterReader.Read())
                {
                    Console.WriteLine(
                        $"Id: {afterReader["Id"]}, Name: {afterReader["name"]}, Age: {afterReader["age"]}, Gender: {afterReader["gender"]}, Country: {afterReader["country"]}"
                    );
                }
                afterReader.Close();

                // ----- DELETE -----
                SqlCommand deleteCommand = new SqlCommand(
                    "DELETE FROM tblStudent WHERE name = @name",
                    connection
                );
                deleteCommand.Parameters.AddWithValue("@name", "Kamal Banjade");
                int rowsDeleted = deleteCommand.ExecuteNonQuery();
                Console.WriteLine($"\n{rowsDeleted} Record(s) Deleted Successfully.");

                // ----- FINAL READ -----
                Console.WriteLine("\nRemaining Student Records:");
                SqlCommand finalSelect = new SqlCommand("SELECT * FROM tblStudent", connection);
                SqlDataReader finalReader = finalSelect.ExecuteReader();
                while (finalReader.Read())
                {
                    Console.WriteLine(
                        $"Id: {finalReader["Id"]}, Name: {finalReader["name"]}, Age: {finalReader["age"]}, Gender: {finalReader["gender"]}, Country: {finalReader["country"]}"
                    );
                }
                finalReader.Close();

                connection.Close();
            }

            Console.WriteLine("\nAll CRUD Operations Completed Successfully.");
            Console.ReadLine();
        }
    }
}
