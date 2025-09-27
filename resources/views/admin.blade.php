<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin CV Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #f7f9fc;
        }
        .container {
            max-width: 600px;
            margin: auto;
            padding: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h2 {
            color: #333;
        }
        label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
        }
        select {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .btn {
            display: inline-block;
            margin: 5px;
            padding: 12px 24px;
            background-color: #007BFF;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
        }
        .btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Admin CV Dashboard</h2>
        <p>Welcome, {{ auth()->user()->email }}.</p>

        <!-- Dropdown to select user -->
        <label for="user-select">Select a Person:</label>
        <select id="user-select" name="user_id">
            <option value="">-- Select Person --</option>
            @foreach($users as $user)
                <option value="{{ $user->id }}">{{ $user->name }}</option>
            @endforeach
        </select>

        <!-- Buttons -->
        <a href="#" onclick="viewJson()" class="btn">View CV in JSON</a>
        <a href="#" onclick="viewXml()" class="btn">View CV in XML</a>
    </div>

    <script>
        function viewJson() {
            const userId = document.getElementById('user-select').value;
            if (!userId) {
                alert("Please select a person.");
                return;
            }

            window.open(`/admin/cv/json/${userId}`, '_blank');
        }

        function viewXml() {
            const userId = document.getElementById('user-select').value;
            if (!userId) {
                alert("Please select a person.");
                return;
            }

            window.open(`/admin/cv/xml/${userId}`, '_blank');
        }
    </script>
</body>
</html>