<?php
$conn = new mysqli('localhost', 'root', '', 'university_fees');

$programs = $conn->query("SELECT * FROM programs");
$statuses = $conn->query("SELECT * FROM student_status");
$fees = $conn->query("SELECT * FROM fee_structure ORDER BY description ASC");

$students_query = $conn->query("SELECT * FROM students_master_list");
$students_data = [];
if ($students_query) {
    while($row = $students_query->fetch_assoc()) {
        $students_data[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>WMSU - Assessment Generator</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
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
            position: sticky;
            top: 0;
            z-index: 100;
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

        /* Main Container */
        .container { max-width: 900px; margin: 40px auto; background: var(--card-bg); padding: 40px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid var(--border-color); }

        .section-title { color: var(--text-main); font-size: 18px; font-weight: 700; margin-top: 30px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        .section-title::before { content: ""; display: block; width: 4px; height: 18px; background: var(--wmsu-gold); border-radius: 2px; }

        .form-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-bottom: 20px; }
        .form-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        
        .form-group { display: flex; flex-direction: column; }
        label { font-weight: 600; margin-bottom: 6px; color: var(--text-muted); font-size: 13px; text-transform: uppercase; }
        
        input[type="text"], select { 
            width: 100%; padding: 12px 16px; border: 1px solid var(--border-color); border-radius: 8px; box-sizing: border-box; font-size: 14px; background: #f9fafb; transition: 0.3s; font-family: 'Inter', sans-serif;
        }
        input[type="text"]:focus, select:focus { outline: none; border-color: var(--wmsu-crimson); background: white; box-shadow: 0 0 0 3px rgba(178, 34, 34, 0.1); }

        /* Table Styling */
        .table-wrapper { border: 1px solid var(--border-color); border-radius: 8px; overflow: hidden; margin-top: 10px; }
        .fee-table { width: 100%; border-collapse: collapse; }
        .fee-table th { text-align: left; background: #f9fafb; color: var(--text-muted); padding: 16px; font-size: 12px; text-transform: uppercase; font-weight: 600; border-bottom: 1px solid var(--border-color); }
        .fee-table td { padding: 12px 16px; border-bottom: 1px solid var(--border-color); vertical-align: middle; font-size: 14px; }
        .fee-table input[type="number"] { width: 80px; padding: 8px; text-align: center; border: 1px solid var(--border-color); border-radius: 6px; font-family: inherit; }
        
        .fee-row { transition: 0.2s background; }
        .disabled-row { background-color: #fcfcfc; color: var(--text-muted); }
        .disabled-row input[type="number"] { background-color: #f3f4f6; border-color: #e5e7eb; color: #9ca3af; }
        
        /* Checkbox styling */
        input[type="checkbox"] { width: 18px; height: 18px; accent-color: var(--wmsu-crimson); cursor: pointer; }

        .submit-btn { background: var(--wmsu-crimson); color: white; border: none; padding: 16px; border-radius: 8px; cursor: pointer; font-size: 16px; font-weight: 600; width: 100%; margin-top: 30px; font-family: 'Inter', sans-serif; transition: 0.2s; box-shadow: 0 4px 6px rgba(178, 34, 34, 0.2); }
        .submit-btn:hover { background: var(--wmsu-crimson-dark); transform: translateY(-1px); }
        
        .hint { font-size: 12px; color: #10b981; margin-top: 6px; display: none; font-weight: 600; }
    </style>
</head>
<body>

<div class="top-navbar">
    <div class="navbar-brand">
        <img src="WMSU LOGO.png" alt="WMSU Logo" onerror="this.style.display='none'">
        <h1 class="navbar-title">Assessment System</h1>
    </div>
    <div class="nav-links">
        <a href="index.php" class="active">Generator</a>
        <a href="students.php">Student Database</a>
        <a href="settings.php">Settings</a>
    </div>
</div>

<div class="container">
    <form action="generate_aof.php" method="POST" target="_blank">
        
        <h3 class="section-title">Student Profile</h3>
        
        <div class="form-grid">
            <div class="form-group">
                <label>Student Name (Search Master List)</label>
                <input type="text" name="student_name" id="student_name" list="student_list" placeholder="Enter Last Name, First Name..." required oninput="autoFillData()">
                <datalist id="student_list">
                    <?php foreach($students_data as $st): ?>
                        <option value="<?php echo htmlspecialchars($st['student_name']); ?>"></option>
                    <?php endforeach; ?>
                </datalist>
                <div id="autofill-hint" class="hint">✓ Matched and auto-filled from Master List</div>
            </div>
            
            <div class="form-group">
                <label>Student ID</label>
                <input type="text" name="student_id" id="student_id" placeholder="ESU-IPIL-..." required>
            </div>
        </div>
        
        <div class="form-grid">
            <div class="form-group">
                <label>Academic Program</label>
                <select name="program_id" id="program_id" onchange="updateDynamicFees()">
                    <?php while($row = $programs->fetch_assoc()): ?>
                        <option value="<?php echo $row['program_name'] . '|' . $row['major'] . '|' . $row['college']; ?>">
                            <?php echo htmlspecialchars($row['program_name'] . " (" . $row['major'] . ")"); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Semester</label>
                <select name="semester" id="semester_select" onchange="updateDynamicFees()">
                    <option value="1st">1st Semester</option>
                    <option value="2nd" selected>2nd Semester</option>
                    <option value="Summer">Summer</option>
                </select>
            </div>
        </div>

        <div class="form-grid-3">
            <div class="form-group">
                <label>School Year</label>
                <input type="text" name="sy" value="2025-2026">
            </div>
            <div class="form-group">
                <label>Year Level</label>
                <select name="level" id="student_level" onchange="updateDynamicFees()">
                    <option value="1">Level 1</option>
                    <option value="2">Level 2</option>
                    <option value="3">Level 3</option>
                    <option value="4">Level 4</option>
                </select>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <?php while($s = $statuses->fetch_assoc()): ?>
                        <option value="<?php echo htmlspecialchars($s['status_name']); ?>"><?php echo htmlspecialchars($s['status_name']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
        </div>

        <h3 class="section-title">Fee Assessment Matrix</h3>
        
        <div class="table-wrapper">
            <table class="fee-table">
                <thead>
                    <tr>
                        <th width="50" style="text-align: center;"><input type="checkbox" id="master-checkbox" onclick="toggleAll(this)"></th>
                        <th>Charge Description</th>
                        <th width="120" style="text-align: center;">Units</th>
                        <th width="150" style="text-align: right; padding-right: 20px;">Amount (₱)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($f = $fees->fetch_assoc()): ?>
                    <tr class="fee-row disabled-row">
                        <td align="center">
                            <input type="checkbox" class="fee-check" onchange="toggleRow(this)">
                        </td>
                        <td style="font-weight: 500;">
                            <?php echo strtoupper(htmlspecialchars($f['description'])); ?>
                            <input type="hidden" name="fee_desc[]" value="<?php echo htmlspecialchars($f['description']); ?>" disabled>
                        </td>
                        <td align="center"><input type="number" name="fee_units[]" step="1" value="1" disabled></td>
                        <td align="right" style="padding-right: 20px;">
                            <input type="number" name="fee_amount[]" step="0.01" value="<?php echo htmlspecialchars($f['amount_per_unit']); ?>" disabled style="text-align: right;">
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <button type="submit" class="submit-btn">Generate Official Document</button>
    </form>
</div>

<script>
    function toggleRow(checkbox) {
        const row = checkbox.closest('tr');
        const inputs = row.querySelectorAll('input:not([type="checkbox"])');
        if (checkbox.checked) {
            row.classList.remove('disabled-row');
            inputs.forEach(input => input.removeAttribute('disabled'));
        } else {
            row.classList.add('disabled-row');
            inputs.forEach(input => input.setAttribute('disabled', 'disabled'));
        }
    }
    
    function toggleAll(masterCheckbox) {
        document.querySelectorAll('.fee-check').forEach(cb => {
            cb.checked = masterCheckbox.checked;
            toggleRow(cb);
        });
    }

    function setCheckbox(checkbox, checkIt) {
        if (checkIt && !checkbox.checked) {
            checkbox.checked = true;
            toggleRow(checkbox);
        } else if (!checkIt && checkbox.checked) {
            checkbox.checked = false;
            toggleRow(checkbox);
        }
    }

    function updateDynamicFees() {
        const level = parseInt(document.getElementById('student_level').value);
        const semester = document.getElementById('semester_select').value;
        const progSelect = document.getElementById('program_id');
        const programText = progSelect.options[progSelect.selectedIndex]?.text.toUpperCase() || "";
        
        const isEducation = programText.includes('BSED') || programText.includes('BEED') || programText.includes('EDUCATION');
        const isComputer = programText.includes('BSCS') || programText.includes('ACT') || programText.includes('COMPUTER') || programText.includes('APP DEV');

        const feeRows = document.querySelectorAll('.fee-table tbody tr');

        feeRows.forEach(row => {
            const descInput = row.querySelector('input[name="fee_desc[]"]');
            if (!descInput) return;
            
            const descName = descInput.value.toUpperCase();
            const checkbox = row.querySelector('.fee-check');

            let shouldCheck = true; // Default

            if (descName.includes('NSTP') || descName.includes('NATIONAL SERVICE')) {
                if (level !== 1) shouldCheck = false;
            }
            if (descName === 'PE' || descName === 'P.E' || descName === 'P.E.' || descName.includes('PHYSICAL EDUCATION')) {
                if (!(level === 1 || (level === 2 && semester === '1st'))) {
                    shouldCheck = false;
                }
            }
            if (descName.includes('COMLAB') || descName.includes('COMPUTER LAB') || descName.includes('COMPUTER LABORATORY')) {
                if (isEducation) shouldCheck = false;
            }
            if (descName.includes('CULTURAL')) {
                if (isComputer) shouldCheck = false;
            }

            setCheckbox(checkbox, shouldCheck);
        });
    }

    const studentDb = <?php echo json_encode($students_data); ?>;

    function autoFillData() {
        const inputName = document.getElementById('student_name').value.trim();
        const hint = document.getElementById('autofill-hint');
        
        const student = studentDb.find(s => s.student_name.toUpperCase() === inputName.toUpperCase());

        if (student) {
            document.getElementById('student_id').value = student.student_id;
            
            const levelSelect = document.getElementById('student_level');
            for(let opt of levelSelect.options) {
                if(opt.value === student.year_level) {
                    opt.selected = true;
                    break;
                }
            }

            const progSelect = document.getElementById('program_id');
            let rawCourse = student.course.toUpperCase();
            let rawMajor = student.major ? student.major.toUpperCase() : "";

            let courseKeyword = rawCourse;
            if (rawCourse.includes("BSCS")) courseKeyword = "COMPUTER SCIENCE";
            if (rawCourse.includes("ACT"))  courseKeyword = "ASSOCIATE IN COMPUTER";
            if (rawCourse.includes("BSED")) courseKeyword = "SECONDARY EDUCATION";
            if (rawCourse.includes("BEED")) courseKeyword = "ELEMENTARY EDUCATION";

            let majorKeyword = rawMajor.split(' ')[0]; 
            let foundMatch = false;

            for(let opt of progSelect.options) {
                let optText = opt.text.toUpperCase();
                if(optText.includes(courseKeyword) && optText.includes(majorKeyword)) {
                    opt.selected = true;
                    foundMatch = true;
                    break;
                }
            }
            
            if(!foundMatch) {
                for(let opt of progSelect.options) {
                    let optText = opt.text.toUpperCase();
                    if(optText.includes(courseKeyword)) {
                        opt.selected = true;
                        break;
                    }
                }
            }

            updateDynamicFees();

            const feeRows = document.querySelectorAll('.fee-table tbody tr');
            feeRows.forEach(row => {
                const descInput = row.querySelector('input[name="fee_desc[]"]');
                if (descInput && descInput.value.toUpperCase() === 'TUITION FEE') {
                    const unitsInput = row.querySelector('input[name="fee_units[]"]');
                    if (unitsInput && student.total_units > 0) {
                        unitsInput.value = student.total_units;
                        const checkbox = row.querySelector('.fee-check');
                        setCheckbox(checkbox, true);
                    }
                }
            });
            
            hint.style.display = "block";
            
        } else {
            hint.style.display = "none";
        }
    }

    window.onload = function() {
        updateDynamicFees();
    };
</script>
</body>
</html>