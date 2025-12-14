<?php
include 'header.php';
include '../../connection/connection.php';
$doctor_email = $_SESSION['doctor-login-email'];
$query = "SELECT * FROM `doctors_info` WHERE `email` = '$doctor_email'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
$doctor_id = $row['id'];
?>

<div class="page-title">
    <h2>Update Availability</h2>
    <a href="exception.php" class="btn btn-primary" style="text-decoration:none;font-size:14px;">Add Exceptions</a>
</div>


<div class="card mb-4">
    <div class="card-header">
        <h3>Set week Availability</h3>
    </div>
    <div class="card-body">
        <div class='error-doc text-danger' style="margin-bottom:10px;">
            <?php
            if (isset($_SESSION['avail-error'])) {
                echo $_SESSION['avail-error'];
                unset($_SESSION['avail-error']);
            }
            ?>
        </div>
        <form action="../queries/availability-query.php" method="post">
            <table class="table table-bordered">
                <thead class="thead-light">
                    <tr>
                        <th>Day</th>
                        <th>Time Slots</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                    foreach ($days as $day) {
                        echo "
                        <tr>
                            <td><strong>$day</strong></td>
                            <td>
                                <div class='slot-container' data-day='$day'>
                                    <div class='slot-group mb-2'>
                                        <input type='time' name='start[$day][]' class='form-control d-inline w-auto' value='08:00' min='08:00' max='20:00' style='margin-top:10px;'>
                                        <input type='time' name='end[$day][]' class='form-control d-inline w-auto' value='20:00' min='08:00' max='20:00' style='margin-top:10px;'>
                                        <button type='button' class='btn btn-sm btn-danger remove-slot' style='margin-top:10px;'>×</button>
                                    </div>
                                </div>
                                <button type='button' class='btn btn-sm btn-secondary add-slot' data-day='$day' style='margin-top:10px;'>+ Add Slot</button>
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
            <button type="submit" class="btn btn-primary" name="available-btn" style="margin-top:10px;">Save
                Availability</button>
        </form>
    </div>
</div>

<!-- Availability table -->
<div class="card mb-4" id="availability">
    <div class="card-header">
        <h3>Current Availability</h3>
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" placeholder="Search days..." id="availability-search">
        </div>
    </div>
    <div class="card-body">
        <div class='error-doc text-success' style="margin-bottom:10px;">
            <?php
            if (isset($_SESSION['avail-success'])) {
                echo $_SESSION['avail-success'];
                unset($_SESSION['avail-success']);
            }
            ?>
        </div>
        <table class="table table-bordered text-center">
            <thead class="thead-light">
                <tr>
                    <th>Day</th>
                    <th>Start Time</th>
                    <th>End Time</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="availability-body">
                <?php
                $query = "SELECT * FROM doctor_availability WHERE doctor_id='$doctor_id' ORDER BY FIELD(day_of_week, 'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'), start_time";
                $result = mysqli_query($conn, $query);

                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr class='avail-row'>
                        <td>{$row['day_of_week']}</td>
                        <td>{$row['start_time']}</td>
                        <td>{$row['end_time']}</td>
                        <td>
                            <a href='../queries/availability-query.php?avai_id={$row['id']}' class='btn btn-sm btn-danger' style='text-decoration:none;'onclick=\"return confirm('Are you sure you want to delete this availability?');\">Delete</a>
                        </td>
                    </tr>";
                    }
                } else {
                    echo "<tr><td colspan='4' class='text-center'>No availability set yet!</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script>

    document.querySelectorAll('.add-slot').forEach(button => {
        button.addEventListener('click', function () {
            let day = this.getAttribute('data-day');
            let container = document.querySelector(`.slot-container[data-day="${day}"]`);

            let div = document.createElement('div');
            div.classList.add('slot-group', 'mb-2');
            div.innerHTML = `
                <input type="time" name="start[${day}][]" value='08:00' min='08:00' max='20:00' class="form-control d-inline w-auto"style='margin-top:10px;'>
                <input type="time" name="end[${day}][]" value='20:00' min='08:00' max='20:00' class="form-control d-inline w-auto" style='margin-top:10px;'>
                <button type="button" class="btn btn-sm btn-danger remove-slot" style='margin-top:10px;margin-bottom:10px;'>×</button>
            `;

            container.appendChild(div);
        });
    });

    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-slot')) {
            e.target.parentElement.remove();
        }
    });

    document.getElementById("availability-search").addEventListener("keyup", function () {
        let query = this.value.trim().toLowerCase();
        let rows = document.querySelectorAll(".avail-row"); //table row
        let found = false;

        rows.forEach(row => {
            let dayCell = row.querySelector("td:first-child"); // day column
            if (!dayCell) return; // skip header row

            let dayText = dayCell.textContent.toLowerCase();

            if (dayText.includes(query) || query === "") {
                row.style.display = "";
                found = true;
            } else {
                row.style.display = "none";
            }
        });
 
        let tbody = document.querySelector("#availability-body");
        let noDataRow = document.querySelector("#no-availability-row");

        if (!found) {
            if (!noDataRow) {
                let tr = document.createElement("tr");
                tr.id = "no-availability-row";
                tr.innerHTML = "<td colspan='6' class='text-center text-danger'>Availability not found!</td>";
                tbody.appendChild(tr);
            }
        } else {
            if (noDataRow) noDataRow.remove();
        }
    });


</script>

<?php include 'footer.php'; ?>