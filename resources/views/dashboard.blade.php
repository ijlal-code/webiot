<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ESP32 Command Center</title>
    <style>
        body {
            background-color: #0d1117;
            color: #00ff00;
            font-family: 'Courier New', Courier, monospace;
            padding: 40px;
        }
        h1 {
            text-align: center;
            border-bottom: 2px solid #00ff00;
            padding-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: #161b22;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 255, 0, 0.2);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #30363d;
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #21262d;
            color: #58a6ff;
        }
        .status-badge {
            background-color: #238636;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: bold;
        }
        .live-indicator {
            color: #ff4444;
            animation: blink 1s infinite;
        }
        @keyframes blink {
            50% { opacity: 0; }
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Server Monitor <span class="live-indicator">● REC</span></h1>
        <p>Menerima transmisi data dari perangkat ESP32 secara real-time.</p>
        
        <table>
            <thead>
                <tr>
                    <th>Waktu (Timestamp)</th>
                    <th>ID Perangkat</th>
                    <th>Status Kejadian</th>
                </tr>
            </thead>
            <tbody id="log-table-body">
                <tr><td colspan="3" style="text-align: center;">Menunggu sinyal...</td></tr>
            </tbody>
        </table>
    </div>

    <script>
        // Fungsi untuk mengambil data dari API Laravel
        function fetchLogs() {
            fetch('/api/get-logs')
                .then(response => response.json())
                .then(data => {
                    const tableBody = document.getElementById('log-table-body');
                    tableBody.innerHTML = ''; // Bersihkan tabel lama

                    if(data.length === 0) {
                        tableBody.innerHTML = '<tr><td colspan="3" style="text-align: center;">Belum ada data dari ESP32</td></tr>';
                        return;
                    }

                    // Masukkan baris data baru ke dalam tabel
                    data.forEach(log => {
                        // Ubah format tanggal bawaan Laravel agar lebih rapi
                        const dateObj = new Date(log.created_at);
                        const timeString = dateObj.toLocaleTimeString('id-ID') + ' | ' + dateObj.toLocaleDateString('id-ID');

                        const row = `<tr>
                            <td>${timeString}</td>
                            <td><strong>${log.device_id}</strong></td>
                            <td><span class="status-badge">${log.status}</span></td>
                        </tr>`;
                        tableBody.innerHTML += row;
                    });
                })
                .catch(error => console.error('Gagal mengambil data:', error));
        }

        // Panggil fetchLogs setiap 2 detik (Auto-Refresh tanpa reload halaman)
        setInterval(fetchLogs, 2000);
        
        // Panggil sekali saat halaman pertama kali dibuka
        fetchLogs();
    </script>
</body>
</html>