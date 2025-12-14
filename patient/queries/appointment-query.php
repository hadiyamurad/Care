<?php
session_start();
include '../../connection/connection.php';
$user_email = $_SESSION['user-email'];
$user_query = "SELECT * FROM `patients_info` WHERE `email` = '$user_email'";
$user_result = mysqli_query($conn, $user_query);
$row = mysqli_fetch_assoc($user_result);
$user_id = $row['id'];

date_default_timezone_set('Asia/Karachi');

if (isset($_POST['FilterCity']) && isset($_POST['FilterDepartment'])) {
    $city = $_POST['FilterCity'] ?? '';
    $department = $_POST['FilterDepartment'] ?? '';

    if ($city !== '' && $department !== '') {
        $query = "SELECT * FROM doctors_info 
              WHERE city = '$city' AND department = '$department'";
        $result = mysqli_query($conn, $query);

        $options = "<option value='' hidden>Select Doctor</option>";

        if (mysqli_num_rows($result) > 0) {
            while ($doctor = mysqli_fetch_assoc($result)) {
                $options .= "<option value='{$doctor['id']}'>
                        Dr. {$doctor['First_name']} {$doctor['last_name']}
                     </option>";
            }
        } else {
            $options .= "<option value='' disabled>No doctor found</option>";
        }

    }
    echo $options;
}
;

if (isset($_POST['DoctorSearch'])) {

    $doctorId = $_POST['DoctorSearch'];

    $query = "SELECT * FROM doctors_info 
              WHERE id = '$doctorId' 
              LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($row = mysqli_fetch_assoc($result)) {
        echo $row['hospital'] . '||' . $row['fees'];
    } else {
        echo "Doctor not found||0";
    }

}
;

if (isset($_POST['getSlots'])) {
    $doctor_id = (int) $_POST['doctor_id'];
    $date = $_POST['date'];
    $dayOfWeek = date('l', strtotime($date));
    $slots = [];
    $options = "<option value='' selected hidden>Select Time Slot</option>";
    $interval = 30 * 60; // 30 minutes in seconds

    $exception_sql = "SELECT * FROM doctor_exceptions WHERE doctor_id='$doctor_id' AND exception_date='$date'";
    $exception_res = mysqli_query($conn, $exception_sql);

    if (mysqli_num_rows($exception_res) > 0) {
        while ($row = mysqli_fetch_assoc($exception_res)) {
            $start = strtotime($row['start_time']);
            $end   = strtotime($row['end_time']);

            for ($time = $start; $time + $interval <= $end; $time += $interval) {
                $slots[] = date('H:i:s', $time);
            }
        }
    } else {
        $avail_sql = "SELECT * FROM doctor_availability WHERE doctor_id='$doctor_id' AND day_of_week='$dayOfWeek'";
        $avail_res = mysqli_query($conn, $avail_sql);
        if (mysqli_num_rows($avail_res) > 0) {
            $row = mysqli_fetch_assoc($avail_res);
            $start = strtotime($row['start_time']);
            $end   = strtotime($row['end_time']);
            for ($time = $start; $time + $interval <= $end; $time += $interval) {
                $slots[] = date('H:i:s', $time);
            }
        } else {
            $options .= '<option value="" disabled>No slots available</option>';
            echo $options;
            exit();
        }
    }

    $booked_sql = "SELECT appointment_time FROM appointments WHERE doctor_id='$doctor_id' AND appointment_date='$date'";
    $booked_res = mysqli_query($conn, $booked_sql);
    $booked = [];
    while ($b = mysqli_fetch_assoc($booked_res)) {
        $booked[] = $b['appointment_time'];
    }

    $available_slots = array_diff($slots, $booked);

    if (empty($available_slots)) {
        $options .= '<option value="" disabled>No slots available</option>';
    } else {
        sort($available_slots);
        foreach ($available_slots as $slot) {
            $options .= "<option value='$slot'>$slot</option>";
        }
    }

    echo $options;
    exit();
}


if (isset($_POST['appointment-btn'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $age = mysqli_real_escape_string($conn, $_POST['age']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $contact = mysqli_real_escape_string($conn, $_POST['phone']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $doctor = mysqli_real_escape_string($conn, $_POST['doctor']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    $slot = mysqli_real_escape_string($conn, $_POST['slot']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $fees = mysqli_real_escape_string($conn, $_POST['fees']);

    if (!empty($_POST['reason'])) {
        $reason = mysqli_real_escape_string($conn, $_POST['reason']);
    } else {
        $reason = null;
    }

    $_SESSION['app-name'] = $name;
    $_SESSION['app-age'] = $age;
    $_SESSION['app-email'] = $email;
    $_SESSION['app-contact'] = $contact;
    $_SESSION['app-city'] = $city;
    $_SESSION['app-department'] = $department;
    $_SESSION['app-doctor'] = $doctor;
    $_SESSION['app-date'] = $date;
    $_SESSION['app-slot'] = $slot;
    $_SESSION['app-address'] = $address;
    $_SESSION['app-fees'] = $fees;
    $_SESSION['app-reason'] = $reason;

    $emailPattern = "/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/i";
    $contactPattern = "/^(?:\+92\s?|0)?3[0-9]{2}[- ]?[0-9]{7}$/";

    if (!preg_match($emailPattern, $email)) {

        $_SESSION['appointment-error'] = 'Invalid email format.';
        header("location: ../pages/appointment.php#appointment-form");
        exit();

    }

    if (!preg_match($contactPattern, $contact)) {

        $_SESSION['appointment-error'] = 'Invalid contact number.';
        header("location: ../pages/appointment.php#appointment-form");
        exit();

    }

    $currentDateTime = date("Y-m-d H:i:s");
    $selectedDateTime = $date . ' ' . $slot;

    if (strtotime($selectedDateTime) <= strtotime($currentDateTime)) {
        $_SESSION['appointment-error'] = 'You cannot book an appointment in the past.';
        header("location: ../pages/appointment.php#appointment-form");
        exit();
    }

    $query = "INSERT INTO `appointments`(`doctor_id`, `user_id`, `patient_name`, `patient_email`, `patient_phone`, `city`, `department`, `appointment_date`, `appointment_time`, `reason`) VALUES ('$doctor','$user_id','$name','$email','$contact','$city','$department','$date','$slot'," . ($reason !== null ? "'$reason'" : "NULL") . ")";
    $result = mysqli_query($conn, $query);

    if ($result) {
        $_SESSION['appointment-success'] = 'Appointment request sent!';
        header("location: ../pages/confirm.php");
        exit();
    }


}
;


?>