<!-- Implemented by: Dahmane Sidahmed A4 -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Student Management</title>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

<body>

    <h2>Student Management</h2>

    <label>Search for a student:</label>

    <input
        type="text"
        id="search"
        placeholder="Enter username"
    >

    <p id="message"></p>

    <h3>Search Results</h3>

    <table border="1" cellpadding="10">

        <thead>
            <tr>
                <th>Student ID</th>
                <th>Username</th>
                <th>Email</th>
            </tr>
        </thead>

        <tbody id="results">
        </tbody>

    </table>

    <script src="script.js"></script>

</body>

</html>
