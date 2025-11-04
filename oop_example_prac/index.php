<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 20px;
        }

        .dashboard {
            max-width: 1200px;
            margin: 0 auto;
        }

        h1 {
            color: #333;
            margin-bottom: 30px;
        }

        .card-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            text-decoration: none;
            color: #333;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .card h2 {
            font-size: 24px;
            margin-bottom: 10px;
            color: #007bff;
        }
    </style>
</head>

<body>
    <div class="dashboard">
        <h1>Dashboard</h1>
        <div class="card-container">
            <a href="views/customers/list.php" class="card">
                <h2>👥 Customers</h2>
                <p>Manage customer records</p>
            </a>
            <a href="views/items/list.php" class="card">
                <h2>📦 Items</h2>
                <p>Manage inventory items</p>
            </a>
            <a href="views/sales/list.php" class="card">
                <h2>💰 Sales</h2>
                <p>View and manage sales</p>
            </a>
        </div>
    </div>
</body>

</html>