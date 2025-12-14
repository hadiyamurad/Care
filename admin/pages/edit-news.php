<?php
include 'header.php';
include '../../connection/connection.php';
$id = $_GET['id'];
$query = "SELECT * FROM `medical_news` where `id` = '$id'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
?>

<div class="container-fluid">
<div class="card mb-5">
    <div class="card-header">
        <h2 class="m-0 font-weight-bold text-primary">Edit News</h2>
    </div>
    <div class="card-body">
        <form action="../queries/news-query.php" method="POST" enctype="multipart/form-data" class="mb-4">
            <div class='error-doc text-danger mb-2'>
                <?php
                if (isset($_SESSION['news-edit-error'])) {
                    echo $_SESSION['news-edit-error'];
                    unset($_SESSION['news-edit-error']);
                }
                ?>
            </div>
            <div class="row mb-3">
                <div class="col-md-12 mb-3">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" value="<?php echo $row['title']; ?>" class="form-control" required />
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Sub-title</label>
                    <input type="text" name="s_title" value="<?php echo $row['sub-title']; ?>" class="form-control" required />
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Date</label>
                    <input type="date" name="date" max="<?php echo date('Y-m-d'); ?>" value="<?php echo $row['date']; ?>" class="form-control" required />
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Source</label>
                    <input type="text" name="source" value="<?php echo $row['source']; ?>" class="form-control" required />
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">News</label>
                    <textarea name="news" class="form-control" rows="10" required><?php echo $row['news']; ?></textarea>
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Change Image</label>
                    <input type="file" name="image" class="form-control" />
                </div>
            </div>

            <button type="submit" name="edit-news" class="btn btn-primary doctor-add-btn">Save Changes</button>

            <a href="news.php" class="btn btn-secondary doctor-add-btn" style="margin-left:5px;">Cancel</a>

        </form>
    </div>
</div>
</div>

<?php

include 'footer.php';

?>