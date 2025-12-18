<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Task Manager</title>
    <style>
        body { font-family: sans-serif; margin: 50px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f4f4f4; }
        .status { padding: 5px 10px; border-radius: 4px; font-size: 12px; }
        .pending { background: #ffeaa7; }
        .selesai { background: #55efc4; }
    </style>
</head>
<body>
    <h2>Daftar Tugas Saya</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Judul</th>
                <th>Deskripsi</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody id="task-list">
            </tbody>
    </table>

    <script>
        // Mengambil data dari API yang sudah kamu buat tadi
        fetch('http://localhost:8080/tasks')
            .then(response => response.json())
            .then(data => {
                let html = '';
                data.forEach(task => {
                    html += `<tr>
                        <td>${task.id}</td>
                        <td>${task.judul}</td>
                        <td>${task.deskripsi}</td>
                        <td><span class="status ${task.status}">${task.status}</span></td>
                    </tr>`;
                });
                document.getElementById('task-list').innerHTML = html;
            });
    </script>
</body>
</html>