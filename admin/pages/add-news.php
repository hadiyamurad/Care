<?php
include 'header.php';
include '../../connection/connection.php';
?>

<div class="container-fluid">
    <div class="card mb-5">
        <div class="card-header">
            <h2 class="m-0 font-weight-bold text-primary">Add News</h2>
        </div>
        <div class="card-body">
            <form action="../queries/news-query.php" method="POST" enctype="multipart/form-data" class="mb-4">
                <div class='error-doc text-danger mb-2'>
                    <?php
                    if (isset($_SESSION['news-error'])) {
                        echo $_SESSION['news-error'];
                        unset($_SESSION['news-error']);
                    }
                    ?>
                </div>
                <div class="row mb-3">
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" required />
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Sub-title</label>
                        <input type="text" name="s_title" class="form-control" required />
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" name="date" max="<?php echo date('Y-m-d'); ?>" class="form-control" required />
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Source</label>
                        <input type="text" name="source" class="form-control" required />
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label">News</label>
                        <textarea name="news" class="form-control" rows="10" required></textarea>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Image</label>
                        <input type="file" name="image" class="form-control" required />
                    </div>
                </div>

                <button type="submit" name="add-news-btn" class="btn btn-primary doctor-add-btn">Add News</button>

            </form>
        </div>
    </div>
</div>

<?php

include 'footer.php';

?>