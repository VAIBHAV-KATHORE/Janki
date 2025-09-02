using Microsoft.AspNetCore.Mvc;
using Microsoft.AspNetCore.Mvc.RazorPages;
using MySql.Data.MySqlClient;
using PatientFormApp.Models;
using Microsoft.Extensions.Configuration;

namespace PatientFormApp.Pages
{
    public class PatientFormModel : PageModel
    {
        private readonly IConfiguration _config;
        public string Message { get; set; }

        public PatientFormModel(IConfiguration config)
        {
            _config = config;
        }

        public void OnGet() {}

        public void OnPost()
        {
            var patient = new Patient
            {
                FName = Request.Form["FName"],
                Phone = long.Parse(Request.Form["Phone"]),
                Email = Request.Form["Email"],
                Msg = Request.Form["Msg"]
            };

            string connStr = _config.GetConnectionString("DefaultConnection");

            using var conn = new MySqlConnection(connStr);
            conn.Open();

            string query = "INSERT INTO patients (fname, phone, email, msg) VALUES (@fname, @phone, @email, @msg)";
            using var cmd = new MySqlCommand(query, conn);

            cmd.Parameters.AddWithValue("@fname", patient.FName);
            cmd.Parameters.AddWithValue("@phone", patient.Phone);
            cmd.Parameters.AddWithValue("@email", patient.Email);
            cmd.Parameters.AddWithValue("@msg", patient.Msg);

            cmd.ExecuteNonQuery();

            Message = "Patient data submitted successfully!";
        }
    }
}
