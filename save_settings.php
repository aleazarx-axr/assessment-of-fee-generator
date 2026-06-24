<?php
$conn = new mysqli('localhost', 'root', '', 'university_fees');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];

    // 1. IMPORT EXCEL DATA (All Sheets Combined)
    if ($action === 'import_excel') {
        $json_data = $_POST['excel_data'] ?? '';
        $rows = json_decode($json_data, true);

        if (is_array($rows)) {
            foreach ($rows as $data) {
                $id = isset($data[1]) ? trim($data[1]) : '';
                
                // Skip empty rows and Header rows
                if ($id !== '' && strtolower($id) !== 'student id') {
                    
                    $id = $conn->real_escape_string($id);
                    
                    // Extract data including Total Units (Index 5)
                    $raw_name = isset($data[2]) ? trim($data[2]) : '';
                    $course   = isset($data[3]) ? $conn->real_escape_string(trim($data[3])) : '';
                    $major    = isset($data[4]) ? $conn->real_escape_string(trim($data[4])) : '';
                    $units    = (isset($data[5]) && trim($data[5]) !== '') ? floatval(trim($data[5])) : 0;
                    $level    = isset($data[6]) ? $conn->real_escape_string(trim($data[6])) : '';
                    
                    // Clean Name: Remove the email address part
                    $name_parts = explode('.', $raw_name);
                    $name = $conn->real_escape_string(trim($name_parts[0]));
                    
                    // Insert into Database
                    $sql = "INSERT INTO students_master_list (student_id, student_name, course, major, total_units, year_level) 
                            VALUES ('$id', '$name', '$course', '$major', '$units', '$level') 
                            ON DUPLICATE KEY UPDATE student_name='$name', course='$course', major='$major', total_units='$units', year_level='$level'";
                    $conn->query($sql);
                }
            }
        }
        header("Location: settings.php");
        exit();
    }

    // 2. CLEAR MASTER LIST
    if ($action === 'clear_students') {
        $conn->query("TRUNCATE TABLE students_master_list");
        header("Location: settings.php");
        exit();
    }

    // 3. CAMPUS INFO
    if ($action === 'update_campus') {
        $name = $conn->real_escape_string($_POST['campus_name']);
        $addr = $conn->real_escape_string($_POST['campus_address']);
        $coord = $conn->real_escape_string($_POST['coordinator_name']);
        $title = $conn->real_escape_string($_POST['coordinator_title']);
        $check = $conn->query("SELECT id FROM campus_settings WHERE id=1");
        if ($check->num_rows == 0) {
            $conn->query("INSERT INTO campus_settings (id, campus_name, campus_address, coordinator_name, coordinator_title) VALUES (1, '$name', '$addr', '$coord', '$title')");
        } else {
            $conn->query("UPDATE campus_settings SET campus_name='$name', campus_address='$addr', coordinator_name='$coord', coordinator_title='$title' WHERE id=1");
        }
    }

    // 4. STATUS ACTIONS
    if ($action === 'add_status') {
        $name = $conn->real_escape_string(strtoupper($_POST['status_name']));
        $conn->query("INSERT INTO student_status (status_name) VALUES ('$name')");
    }
    if ($action === 'delete_status') {
        $conn->query("DELETE FROM student_status WHERE id=".intval($_POST['id']));
    }

    // 5. PROGRAM ACTIONS
    if ($action === 'add_program') {
        $p = $conn->real_escape_string($_POST['program_name']);
        $m = $conn->real_escape_string($_POST['major']);
        $c = $conn->real_escape_string($_POST['college']);
        $conn->query("INSERT INTO programs (program_name, major, college) VALUES ('$p', '$m', '$c')");
    }
    if ($action === 'delete_program') { 
        $conn->query("DELETE FROM programs WHERE id=".intval($_POST['id'])); 
    }

    // 6. FEE ACTIONS
    if ($action === 'add_fee') {
        $d = $conn->real_escape_string($_POST['description']);
        $a = floatval($_POST['amount']);
        $conn->query("INSERT INTO fee_structure (description, amount_per_unit) VALUES ('$d', $a)");
    }
    if ($action === 'delete_fee') { 
        $conn->query("DELETE FROM fee_structure WHERE id=".intval($_POST['id'])); 
    }

    header("Location: settings.php");
    exit();
}
?>