<?php
session_start();
if(!(isset($_SESSION['user-email']))){
    header('location: ../../login/pages/login.php');
    exit();
};
$title = "Edit Profile | Care";
include 'header.php';
include '../../connection/connection.php';
$email = $_SESSION['user-email'];
$query = "SELECT * FROM `patients_info` WHERE `email` = '$email'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

?>

<!-- Page Title -->
<div class="page-title">
    <div class="breadcrumbs">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php"><i class="bi bi-house"></i> Home</a></li>
                <li class="breadcrumb-item"><a href="profile.php">My Profile</a></li>
                <li class="breadcrumb-item active current">Edit Profile</li>
            </ol>
        </nav>
    </div>

    <div class="title-wrapper px-2">
        <h1>Edit Profile</h1>
        <p>Update your account details below.</p>
    </div>
</div><!-- End Page Title -->

<!-- Edit Profile Section -->
<section id="edit-profile" class="profile section" style="padding-top:10px;">
    <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="card shadow border-0">
            <div class="card-header" style="background-color: var(--accent-color);">
                <h4 class="m-0" style="color: var(--contrast-color);">Edit Your Details</h4>
            </div>
            <div class="card-body">
                <form action="../queries/profile-query.php" method="post" class="row g-3">

                    <div class='error-doc text-danger'>
                        <?php
                        if (isset($_SESSION['edit-pat-error'])) {
                            echo $_SESSION['edit-pat-error'];
                            unset($_SESSION['edit-pat-error']);
                        }
                        ?>
                    </div>

                    <div class="col-md-6">
                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                        <label class="form-label">First Name</label>
                        <input type="text" name="first" class="form-control" value="<?php echo $row['first_name']; ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Last Name</label>
                        <input type="text" name="last" class="form-control" value="<?php echo $row['last_name']; ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Age</label>
                        <input type="number" name="age" class="form-control" value="<?php echo $row['age']; ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?php echo $row['email']; ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Contact</label>
                        <input type="text" name="contact" class="form-control" value="<?php echo $row['contact']; ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">City</label>
                        <select name="city" class="form-select" required>
                            <?php
                            $city_query = "SELECT * FROM `cities`";
                            $city_result = mysqli_query($conn, $city_query);
                            while ($city = mysqli_fetch_assoc($city_result)) {
                                $selected = ($city['city_name'] == $row['city']) ? "selected" : "";
                                ?>
                                <option value="<?php echo $city['city_name']; ?>" <?php echo $selected; ?>>
                                    <?php echo $city['city_name']; ?>
                                </option>
                                <?php
                            }
                            ?>
                        </select>
                    </div>

                    <div class="col-12 d-flex gap-2 mt-4">
                        <button type="submit" name="save-patient" class="btn btn-accent px-3">Save Changes</button>
                        <a href="profile.php" class="btn btn-outline-accent px-3">Cancel</a>
                    </div>
                </form>
            </div>
        </div>

    </div>
</section><!-- /Edit Profile Section -->

<!-- Custom CSS -->
<style>
    .card-body input:focus,
    .card-body select:focus {
        box-shadow: none;
        border: 1px solid #037a90;
    }

    .form-label {
        font-weight: 500;
        color: var(--heading-color);
    }

    .btn-accent {
        background-color: var(--accent-color);
        color: var(--contrast-color);
        border: none;
        transition: 0.2s;
    }

    .btn-accent:hover {
        background-color: #037a90;
        color: var(--contrast-color);
        transform: translateY(-2px);
    }

    .btn-outline-accent {
        border: 1px solid var(--accent-color);
        color: var(--accent-color);
        transition: 0.2s;
    }

    .btn-outline-accent:hover {
        background-color: var(--accent-color);
        color: var(--contrast-color);
        transform: translateY(-2px);
    }
</style>

<?php include 'footer.php'; ?>