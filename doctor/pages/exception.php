<?php
include 'header.php';
include '../../connection/connection.php';
?>

<div class="page-title">
    <h2>Add Exceptions</h2>
    <a href="availability.php" class="btn btn-primary" style="text-decoration:none;font-size:14px;">Back to
        Availability</a>
</div>

<div class="card">
    <div class="card-header" style="color:black;">
        <h4 class="m-0">Exception Dates</h4>
    </div>
    <div class="card-body">

        <!-- Add Exception Form -->
        <form action="../queries/availability-query.php" method="post" class="mb-4">
            <div class='error-doc text-danger' style="margin-bottom:10px;">
                <?php
                if (isset($_SESSION['exc-doc-error'])) {
                    echo $_SESSION['exc-doc-error'];
                    unset($_SESSION['exc-doc-error']);
                }
                ?>
            </div>
            <div class="form-row">
                <div class="col-md-3">
                    <label><strong>Date</strong></label>
                    <input type="date" name="exception_date" class="form-control"
                        style="margin-top: 10px;margin-bottom:10px;" min="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="col-md-3">
                    <label><strong>Type</strong></label>
                    <select name="exception_type" id="exceptionType" class="form-control"
                        style="margin-top: 10px;margin-bottom:10px;" required>
                        <option value="not_available">Not Available</option>
                        <option value="custom_hours">Custom Hours</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label><strong>Start Time</strong></label>
                    <input type="time" id="start-time" name="start_time" class="form-control" min='08:00' max='20:00'
                        style="margin-top: 10px;margin-bottom:10px;" disabled>
                </div>
                <div class="col-md-2">
                    <label><strong>End Time</strong></label>
                    <input type="time" id="end-time" name="end_time" class="form-control" min='08:00' max='20:00'
                        style="margin-top: 10px;margin-bottom:10px;" disabled>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary btn-block" name="exception-btn"
                        style="margin-bottom:10px;">Add</button>
                </div>
            </div>
        </form>


    </div>
</div>

<!-- Existing Exception List -->
<div class="card mb-4" id="exception">
    <div class="card-header">
        <h3>Current Exceptions</h3>
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" placeholder="Search dates..." id="exception-search">
        </div>
    </div>
    <div class="card-body">
        <div class='error-doc text-success' style="margin-bottom:10px;">
            <?php
            if (isset($_SESSION['exc-doc-success'])) {
                echo $_SESSION['exc-doc-success'];
                unset($_SESSION['exc-doc-success']);
            }
            ?>
        </div>
        <table class="table table-striped table-bordered">
            <thead class="thead-light">
                <tr>
                    <th>Date</th>
                    <th>Availability</th>
                    <th>Start Time</th>
                    <th>End Time</th>
                    <th>Notes</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="exception-body">
                <?php

                $query = "SELECT * FROM `doctor_exceptions`";
                $result = mysqli_query($conn, $query);
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {

                        ?>
                        <tr class="exc-row">
                            <td><?php echo $row['exception_date']; ?></td>
                            <td>
                                <?php if ($row['is_available'] == 0) { ?>
                                    <span class="badge badge-danger">Not Available</span>
                                <?php } else { ?>
                                    <span class="badge badge-success">Available</span>
                                <?php } ?>
                            </td>
                            <td><?php echo $row['start_time']; ?></td>
                            <td><?php echo $row['end_time']; ?></td>
                            <td><?php echo $row['note']; ?></td>
<td>
    <a href="../queries/availability-query.php?exc_id=<?php echo $row['id']; ?>"
        class="btn btn-sm btn-danger" style="text-decoration:none;"
        onclick="return confirm('Are you sure you want to delete this exception?');">
        Delete
    </a>
</td>

                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr style=\"text-align:center;\">
            <td colspan='3' class='text-center'>No exceptions yet!</td>
          </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    const exceptionType = document.getElementById('exceptionType');
    const startTime = document.getElementById('start-time');
    const endTime = document.getElementById('end-time');

    function toggleTimeInputs() {
        if (exceptionType.value === 'custom_hours') {
            startTime.disabled = false;
            endTime.disabled = false;
        } else {
            startTime.disabled = true;
            endTime.disabled = true;
            startTime.value = '';
            endTime.value = '';
        }
    }

    toggleTimeInputs();

    exceptionType.addEventListener('change', toggleTimeInputs);

    document.getElementById("exception-search").addEventListener("keyup", function () {
        let query = this.value.trim().toLowerCase();
        let rows = document.querySelectorAll(".exc-row"); //table row
        let found = false;

        rows.forEach(row => {
            let dateCell = row.querySelector("td:first-child"); // date column
            if (!dateCell) return; // skip header row

            let dateText = dateCell.textContent.toLowerCase();

            if (dateText.includes(query) || query === "") {
                row.style.display = "";
                found = true
            } else {
                row.style.display = "none";
            }
        });

        let tbody = document.querySelector("#exception-body"); 
        let noDataRow = document.querySelector("#no-exception-row");

        if (!found) {
            if (!noDataRow) {
                let tr = document.createElement("tr");
                tr.id = "no-exception-row";
                tr.innerHTML = "<td colspan='6' class='text-center text-danger'>Exception not found!</td>";
                tbody.appendChild(tr);
            }
        } else {
            if (noDataRow) noDataRow.remove();
        }
    });
</script>

<?php
include 'footer.php';
?>