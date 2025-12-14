<?php
session_start();
if(!(isset($_SESSION['user-email']))){
    header('location: ../../login/pages/login.php');
    exit();
};
include '../../connection/connection.php';
if(isset($_GET['id'])){
  $id = $_GET['id'];
}else{
    header("Location: news.php");
    exit();
}

$query = "SELECT * FROM `medical_news` WHERE `id` = '$id'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
$title = $row['title'] . " | Care";
include 'header.php';
?>

<!-- Page Title -->
<div class="page-title">
    <div class="breadcrumbs">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php"><i class="bi bi-house"></i> Home</a></li>
                <li class="breadcrumb-item"><a href="news.php">Medical News & Inventions</a></li>
                <li class="breadcrumb-item active current">News Detail</li>
            </ol>
        </nav>
    </div>

    <div class="title-wrapper px-2">
        <h1><?php echo $row['title']; ?></h1>
        <p><?php echo $row['sub-title']; ?></p>
    </div>
</div>
<!-- End Page Title -->

<!-- News Detail Section -->
<section id="news-detail" class="section">
    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row">
            <div class="col-lg-12">
                <article class="news-article">
                    <div class="text-center mb-5">
                        <div class="news-img-wrapper mb-4">
                            <img src="../assets/img/news/<?php echo $row['image']; ?>"
                                class="news-img" alt="<?php echo $row['title']; ?>">
                        </div>
                    </div>


                    <h2><?php echo $row['title']; ?></h2>
                    <p class="text-muted"><i class="bi bi-calendar"></i> <?php echo $row['date']; ?> | <i
                            class="bi bi-person"></i>
                        <?php echo $row['source']; ?></p>

                    <?php
                    $paragraphs = explode('|', $row['news']);
                    foreach ($paragraphs as $p) {
                        ?>
                        <p><?php echo $p; ?></p>
                        <?php
                    }
                    ?>

                    <div class="mt-4">
                        <a href="news.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back to News</a>
                    </div>
                </article>
            </div>

        </div>
    </div>
</section>
<!-- End News Detail Section -->

<style>
    .news-img-wrapper {
        width: 100%;
        max-width: 700px;
        height: 400px;
        margin: 0 auto;
        overflow: hidden;
        border-radius: 10px;
    }

    .news-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
</style>

<?php include 'footer.php'; ?>