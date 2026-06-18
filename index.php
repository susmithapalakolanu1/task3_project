<?php
$conn = mysqli_connect("localhost", "root", "", "task3_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$search = isset($_GET['search']) ? $_GET['search'] : '';

$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$sql = "SELECT * FROM posts
        WHERE title LIKE '%$search%'
        OR content LIKE '%$search%'
        LIMIT $limit OFFSET $offset";

$result = mysqli_query($conn, $sql);

$count_sql = "SELECT COUNT(*) AS total FROM posts
              WHERE title LIKE '%$search%'
              OR content LIKE '%$search%'";

$count_result = mysqli_query($conn, $count_sql);
$count_row = mysqli_fetch_assoc($count_result);

$total_posts = $count_row['total'];
$total_pages = ceil($total_posts / $limit);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Task 3 Project</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f4f6f9;
        }

        .container{
            margin-top:40px;
        }

        .card{
            margin-bottom:20px;
        }

        .pagination a{
            text-decoration:none;
            padding:8px 12px;
            margin:5px;
            border:1px solid #ddd;
            border-radius:5px;
        }
    </style>
</head>
<body>

<div class="container">

    <h2 class="text-center mb-4">Search & Pagination Project</h2>

    <form method="GET" class="mb-4">
        <div class="input-group">
            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Search posts..."
                   value="<?php echo $search; ?>">

            <button class="btn btn-primary">
                Search
            </button>
        </div>
    </form>

    <?php
    if(mysqli_num_rows($result) > 0)
    {
        while($row = mysqli_fetch_assoc($result))
        {
    ?>

    <div class="card">
        <div class="card-body">
            <h4><?php echo $row['title']; ?></h4>
            <p><?php echo $row['content']; ?></p>
        </div>
    </div>

    <?php
        }
    }
    else
    {
        echo "<div class='alert alert-danger'>No Records Found</div>";
    }
    ?>

    <div class="pagination">

        <?php
        for($i=1;$i<=$total_pages;$i++)
        {
            echo "<a href='?page=$i&search=$search'>$i</a>";
        }
        ?>

    </div>

</div>

</body>
</html>