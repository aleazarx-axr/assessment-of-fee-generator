<?php
$conn = new mysqli('localhost', 'root', '', 'university_fees');
$campus = $conn->query("SELECT * FROM campus_settings WHERE id=1")->fetch_assoc();
$programs = $conn->query("SELECT * FROM programs");
$fees = $conn->query("SELECT * FROM fee_structure");
$statuses = $conn->query("SELECT * FROM student_status");

$student_count_query = $conn->query("SELECT COUNT(*) as total FROM students_master_list");
$student_count = $student_count_query ? $student_count_query->fetch_assoc()['total'] : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>WMSU - System Settings</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <style>
        :root {
            --wmsu-crimson: #B22222; 
            --wmsu-crimson-dark: #8B0000;
            --wmsu-gold: #FDB913;
            --text-main: #1f2937;
            --text-muted: #6b7280;
            --bg-color: #f3f4f6;
            --card-bg: #ffffff;
            --border-color: #e5e7eb;
        }

        body { font-family: 'Inter', sans-serif; background: var(--bg-color); margin: 0; color: var(--text-main); }

        /* Modern Navbar */
        .top-navbar {
            background-color: var(--card-bg);
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            border-top: 4px solid var(--wmsu-crimson);
        }
        
        .navbar-brand { display: flex; align-items: center; gap: 15px; }
        .navbar-brand img { height: 45px; }
        .navbar-title { margin: 0; font-size: 18px; font-weight: 700; color: var(--wmsu-crimson); text-transform: uppercase; }
        
        .nav-links { display: flex; gap: 20px; }
        .nav-links a { 
            text-decoration: none; color: var(--text-muted); font-weight: 600; font-size: 14px; 
            padding: 8px 12px; border-radius: 6px; transition: 0.2s;
        }
        .nav-links a:hover, .nav-links a.active { background: #fee2e2; color: var(--wmsu-crimson); }

        /* Dashboard Layout */
        .dashboard-container {
            max-width: 1200px; margin: 40px auto; padding: 0 20px;
            display: grid; grid-template-columns: 1fr 1fr; gap: 24px; align-items: start;
        }

        /* Card Styling */
        .card { background: var(--card-bg); border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); padding: 30px; border: 1px solid var(--border-color); }
        .card-full { grid-column: 1 / -1; }
        
        .card-title { color: var(--text-main); margin-top: 0; margin-bottom: 24px; font-size: 18px; font-weight: 700; display: flex; align-items: center; gap: 10px; }
        .card-title::before { content: ""; display: block; width: 4px; height: 18px; background: var(--wmsu-crimson); border-radius: 2px; }

        .form-group { margin-bottom: 16px; }
        label { display: block; font-weight: 600; margin-bottom: 6px; color: var(--text-muted); font-size: 13px; }
        input, textarea { width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 8px; box-sizing: border-box; font-family: inherit; font-size: 14px; background: #f9fafb; transition: 0.3s;}
        input:focus, textarea:focus { outline: none; border-color: var(--wmsu-crimson); background: white; box-shadow: 0 0 0 3px rgba(178, 34, 34, 0.1); }

        /* Buttons */
        .btn { padding: 10px 20px; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer; transition: 0.2s; border: none; font-family: inherit; }
        .btn-primary { background: var(--wmsu-crimson); color: white; }
        .btn-primary:hover { background: var(--wmsu-crimson-dark); }
        .btn-danger { background: #fee2e2; color: #dc2626; padding: 6px 12px; font-size: 12px; }
        .btn-danger:hover { background: #fecaca; }
        .btn-success { background: #10b981; color: white; width: 100%; margin-bottom: 10px; }
        .btn-success:hover { background: #059669; }

        /* Tables */
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th { text-align: left; padding: 12px; color: var(--text-muted); font-size: 12px; text-transform: uppercase; border-bottom: 2px solid var(--border-color); }
        td { padding: 12px; border-bottom: 1px solid var(--border-color); }
        tr:last-child td { border-bottom: none; }

        .import-zone { border: 2px dashed var(--border-color); border-radius: 8px; padding: 20px; text-align: center; margin-bottom: 20px; background: #f9fafb; }
        .import-zone input[type="file"] { margin: 10px 0; background: white; }
        #loading-text { display: none; color: #f59e0b; font-weight: 600; margin-top: 10px; font-size: 14px; }
    </style>
</head>
<body>

<div class="top-navbar">
    <div class="navbar-brand">
        <img src="WMSU LOGO.png" alt="WMSU Logo" onerror="this.style.display='none'">
        <h1 class="navbar-title">Assessment System</h1>
    </div>
    <div class="nav-links">
        <a href="index.php">Generator</a>
        <a href="students.php">Student Database</a>
        <a href="settings.php" class="active">Settings</a>
    </div>
</div>

<div class="dashboard-container">

    <div class="card">
        <h2 class="card-title">Master List Import</h2>
        <div style="font-size: 14px; color: var(--text-muted); margin-bottom: 15px;">
            Currently hosting <b><?php echo number_format($student_count); ?></b> student records.
        </div>
        
        <form id="excelForm" action="save_settings.php" method="POST">
            <input type="hidden" name="action" value="import_excel">
            <input type="hidden" name="excel_data" id="excel_data">
            
            <div class="import-zone">
                <label style="text-transform: none; color: var(--wmsu-crimson);">Upload Official .xlsx File</label>
                <input type="file" id="excel_file" accept=".xlsx, .xls" required>
            </div>

            <button type="button" onclick="processExcel()" class="btn btn-success">Upload & Sync Data</button>
            <div id="loading-text">⏳ Processing all sheets, please wait...</div>
        </form>

        <form action="save_settings.php" method="POST" onsubmit="return confirm('Are you sure you want to delete all students?');" style="margin-top: 15px;">
            <input type="hidden" name="action" value="clear_students">
            <button type="submit" class="btn" style="width: 100%; background: #f3f4f6; color: #dc2626;">Clear Student Database</button>
        </form>
    </div>

    <div class="card">
        <h2 class="card-title">Campus & Signatory</h2>
        <form action="save_settings.php" method="POST">
            <input type="hidden" name="action" value="update_campus">
            <div class="form-group">
                <label>Campus Name</label>
                <input type="text" name="campus_name" value="<?php echo htmlspecialchars($campus['campus_name'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label>Campus Address</label>
                <textarea name="campus_address" rows="2" required><?php echo htmlspecialchars($campus['campus_address'] ?? ''); ?></textarea>
            </div>
            <div style="display: flex; gap: 15px;">
                <div class="form-group" style="flex: 1;">
                    <label>Coordinator Name</label>
                    <input type="text" name="coordinator_name" value="<?php echo htmlspecialchars($campus['coordinator_name'] ?? ''); ?>" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Coordinator Title</label>
                    <input type="text" name="coordinator_title" value="<?php echo htmlspecialchars($campus['coordinator_title'] ?? ''); ?>" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Save Details</button>
        </form>
    </div>

    <div class="card card-full">
        <h2 class="card-title">Academic Programs</h2>
        <table>
            <thead><tr><th>Program Name</th><th>Major</th><th>College</th><th width="80">Action</th></tr></thead>
            <tbody>
                <?php while($p = $programs->fetch_assoc()): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($p['program_name']); ?></strong></td>
                    <td><?php echo htmlspecialchars($p['major']); ?></td>
                    <td><?php echo htmlspecialchars($p['college']); ?></td>
                    <td align="center">
                        <form action="save_settings.php" method="POST">
                            <input type="hidden" name="action" value="delete_program">
                            <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
                <form action="save_settings.php" method="POST">
                    <input type="hidden" name="action" value="add_program">
                    <tr style="background: #f9fafb;">
                        <td><input type="text" name="program_name" placeholder="e.g. BSCS" required style="background: white;"></td>
                        <td><input type="text" name="major" placeholder="e.g. Programming" required style="background: white;"></td>
                        <td><input type="text" name="college" placeholder="College Name" required style="background: white;"></td>
                        <td align="center"><button type="submit" class="btn btn-primary" style="padding: 10px;">Add</button></td>
                    </tr>
                </form>
            </tbody>
        </table>
    </div>

    <div class="card">
        <h2 class="card-title">Financial Charges</h2>
        <table>
            <thead><tr><th>Fee Description</th><th width="100">Amount</th><th width="60">Action</th></tr></thead>
            <tbody>
                <?php while($f = $fees->fetch_assoc()): ?>
                <tr>
                    <td style="font-weight: 500;"><?php echo htmlspecialchars($f['description']); ?></td>
                    <td>₱ <?php echo number_format($f['amount_per_unit'], 2); ?></td>
                    <td align="center">
                        <form action="save_settings.php" method="POST">
                            <input type="hidden" name="action" value="delete_fee">
                            <input type="hidden" name="id" value="<?php echo $f['id']; ?>">
                            <button type="submit" class="btn btn-danger">X</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
                <form action="save_settings.php" method="POST">
                    <input type="hidden" name="action" value="add_fee">
                    <tr>
                        <td><input type="text" name="description" placeholder="New Fee" required></td>
                        <td><input type="number" name="amount" step="0.01" placeholder="0.00" required></td>
                        <td align="center"><button type="submit" class="btn btn-primary">Add</button></td>
                    </tr>
                </form>
            </tbody>
        </table>
    </div>

    <div class="card">
        <h2 class="card-title">Student Status Options</h2>
        <table>
            <thead><tr><th>Status Category</th><th width="60">Action</th></tr></thead>
            <tbody>
                <?php while($s = $statuses->fetch_assoc()): ?>
                <tr>
                    <td style="font-weight: 500;"><?php echo htmlspecialchars($s['status_name']); ?></td>
                    <td align="center">
                        <form action="save_settings.php" method="POST">
                            <input type="hidden" name="action" value="delete_status">
                            <input type="hidden" name="id" value="<?php echo $s['id']; ?>">
                            <button type="submit" class="btn btn-danger">X</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
                <form action="save_settings.php" method="POST">
                    <input type="hidden" name="action" value="add_status">
                    <tr>
                        <td><input type="text" name="status_name" placeholder="e.g. REGULAR" required></td>
                        <td align="center"><button type="submit" class="btn btn-primary">Add</button></td>
                    </tr>
                </form>
            </tbody>
        </table>
    </div>

</div>

<script>
    function processExcel() {
        const fileInput = document.getElementById('excel_file');
        const loadingText = document.getElementById('loading-text');

        if(fileInput.files.length === 0) { alert("Please select an Excel file (.xlsx) first."); return; }

        loadingText.style.display = "block";
        const file = fileInput.files[0];
        const reader = new FileReader();

        reader.onload = function(e) {
            const data = new Uint8Array(e.target.result);
            const workbook = XLSX.read(data, {type: 'array'});
            let allData = [];

            workbook.SheetNames.forEach(function(sheetName) {
                const sheet = workbook.Sheets[sheetName];
                const rows = XLSX.utils.sheet_to_json(sheet, {header: 1}); 
                allData = allData.concat(rows);
            });

            document.getElementById('excel_data').value = JSON.stringify(allData);
            document.getElementById('excelForm').submit();
        };
        reader.readAsArrayBuffer(file);
    }
</script>

</body>
</html>