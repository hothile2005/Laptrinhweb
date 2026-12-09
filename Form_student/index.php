<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
</head>
<body class="bg-light">
    <div class="container mt-5 content-center radius-3 p-5 bg-white shadow-md">
        <h4 class="text-success mb-4">FORM NHAP THONG TIN SINH VIEN</h4>
        <form action="result.php" method="POST">
            <div class="mb-3">
                <input type ="text" name="name" id="" placeholder="Nhap ten" required>
            </div>
            <div class="mb-3">
                <input type ="text" name="age" id="" placeholder="Nhap tuoi" required>
            </div>
            <div class="mb-3">
                <button type="submit" value="submit" name="submit">Submit</button>
            </div>

        </form>
    </div>
</body>
</html>