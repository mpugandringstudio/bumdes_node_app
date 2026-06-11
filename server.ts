import express from "express";
import dotenv from "dotenv";

dotenv.config();

async function startServer() {
  const app = express();
  const PORT = 3000;

  app.get("/", (req, res) => {
    res.send(`
      <html>
        <head>
          <title>BUMDes Digital - PHP Version</title>
          <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
          <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
          <style>
            body { font-family: 'Inter', sans-serif; background: #f8fafc; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; padding: 20px; }
            .card { border-radius: 1.5rem; border: none; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); max-width: 600px; padding: 2rem; width: 100%; }
            .badge { font-weight: 900; letter-spacing: 0.1em; }
            .step-list { text-align: left; background: #f1f5f9; padding: 1.5rem; border-radius: 1rem; }
            .btn-indigo { background-color: #4f46e5; color: white; font-weight: 700; padding: 0.75rem 1.5rem; border-radius: 0.75rem; text-decoration: none; display: inline-block; }
            .btn-indigo:hover { background-color: #4338ca; color: white; }
          </style>
        </head>
        <body>
          <div class="card text-center bg-white shadow">
            <div class="mb-4">
              <span class="badge bg-primary px-3 py-2 rounded-pill mb-3">MIGRASI PHP SELESAI</span>
            </div>
            <h1 class="fw-black text-dark mb-3">Project BUMDes Digital Hub</h1>
            <p class="text-secondary lead mb-4">Aplikasi ini telah berhasil dimigrasikan ke <strong>PHP Native 8</strong> dengan UI <strong>Bootstrap 5</strong> untuk kompatibilitas XAMPP.</p>
            
            <div class="step-list mb-4">
              <h6 class="fw-bold mb-3 text-dark">Panduan Instalasi XAMPP:</h6>
              <ol class="small mb-0 text-muted">
                <li class="mb-2">Download ZIP project ini melalui menu Settings.</li>
                <li class="mb-2">Ekstrak folder ke dalam <code>C:\\xampp\\htdocs\\bumdes-digital</code>.</li>
                <li class="mb-2">Buka phpMyAdmin dan buat database <code>bumdes_db</code>.</li>
                <li class="mb-2">Impor file <code>database.sql</code> ke dalam database tersebut.</li>
                <li class="mb-2">Buka <code>config.php</code> untuk cek settingan DB (default: root, no pass).</li>
                <li>Akses di browser: <code>http://localhost/bumdes-digital</code>.</li>
              </ol>
            </div>
            
            <div class="d-grid">
               <div class="alert alert-warning small p-2 mb-0">
                 <strong>Catatan:</strong> Preview ini hanya informasi. Kode sumber PHP sudah siap di file explorer samping.
               </div>
            </div>
          </div>
        </body>
      </html>
    `);
  });

  app.listen(PORT, "0.0.0.0", () => {
    console.log(`Server running on http://localhost:${PORT}`);
  });
}

startServer();
