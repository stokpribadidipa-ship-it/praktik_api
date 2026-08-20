<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Belajar API</title>
    <style>
        table {
            border-collapse: collapse;
            font-family: 'Poppins', sans-serif;
            margin-top: 16px;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #dddddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #0f98e7;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>
    <h2>Belajar API</h2>
    <button onclick="loadData()">Tampilkan Data</button>
    <div id="hasil"></div>

    <script>
        function loadData() {
            fetch("https://jsonplaceholder.typicode.com/users")
                .then((response) => response.json())
                .then((data) => {
                    let html = `
							<table>
								<thead>
									<tr>
										<th>No.</th>
										<th>Nama</th>
										<th>Email</th>
										<th>Alamat</th>
									</tr>
								</thead>
								<tbody>`;

                    data.forEach(function (item, index) {
                        html += `
								<tr>
									<td>${index + 1}</td>
									<td>${item.name}</td>
									<td>${item.email}</td>
									<td>${item.address.street}, ${item.address.suite}, ${item.address.city}, ${item.address.zipcode}</td>
								</tr>`;
                    });
                    html += `
								</tbody>
							</table>`;

                    document.getElementById("hasil").innerHTML = html;
                });
        }
    </script>
</body>
</html>