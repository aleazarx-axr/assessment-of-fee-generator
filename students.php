<?php
$conn = new mysqli('localhost', 'root', '', 'university_fees');

// Get total student count
$student_count_query = $conn->query("SELECT COUNT(*) as total FROM students_master_list");
$student_count = $student_count_query ? $student_count_query->fetch_assoc()['total'] : 0;

// Fetch unique Courses and Levels for the filter dropdowns
$courses_query = $conn->query("SELECT DISTINCT course FROM students_master_list WHERE course != '' ORDER BY course ASC");
$levels_query = $conn->query("SELECT DISTINCT year_level FROM students_master_list WHERE year_level != '' ORDER BY year_level ASC");

// Fetch the full student list
$students_list = $conn->query("SELECT * FROM students_master_list ORDER BY student_name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>WMSU - Student Database</title>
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

        /* Container */
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }

        /* Header Area */
        .page-header { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 25px; gap: 20px; flex-wrap: wrap;}
        .page-title { margin: 0; font-size: 24px; font-weight: 700; }
        .page-subtitle { color: var(--text-muted); font-size: 14px; margin-top: 5px; }

        /* Filters */
        .controls-wrapper {
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
        }

        .filter-select, .search-bar {
            padding: 10px 14px; 
            border: 1px solid var(--border-color); 
            border-radius: 8px; 
            font-size: 14px;
            background: #f9fafb; 
            transition: 0.3s; 
            font-family: 'Inter', sans-serif;
            color: var(--text-main);
        }

        .search-bar { width: 300px; }
        .filter-select { min-width: 150px; font-weight: 500; cursor: pointer; }

        .filter-select:focus, .search-bar:focus { 
            outline: none; 
            border-color: var(--wmsu-crimson); 
            background: white; 
            box-shadow: 0 0 0 3px rgba(178, 34, 34, 0.1); 
        }

        /* Table Card */
        .table-card { background: var(--card-bg); border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); overflow: hidden; border: 1px solid var(--border-color); }
        .table-scroll { max-height: 600px; overflow-y: auto; }
        
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { background: #f9fafb; padding: 16px; font-size: 12px; text-transform: uppercase; color: var(--text-muted); font-weight: 600; position: sticky; top: 0; z-index: 10; border-bottom: 1px solid var(--border-color); }
        td { padding: 16px; border-bottom: 1px solid var(--border-color); font-size: 14px; color: var(--text-main); }
        tr:hover td { background: #f9fafb; }
        
        .student-name { font-weight: 600; color: var(--wmsu-crimson); }
        .badge { background: #e5e7eb; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 600; }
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
        <a href="students.php" class="active">Student Database</a>
        <a href="settings.php">Settings</a>
    </div>
</div>

<div class="container">
    <div class="page-header">
        <div>
            <h2 class="page-title">Enrolled Students Database</h2>
            <p class="page-subtitle">Total Records: <b id="visible-count"><?php echo number_format($student_count); ?></b> students</p>
        </div>
        
        <div class="controls-wrapper">
            <select id="courseFilter" class="filter-select" onchange="filterStudents()">
                <option value="">All Courses</option>
                <?php if($courses_query) while($c = $courses_query->fetch_assoc()): ?>
                    <option value="<?php echo htmlspecialchars($c['course']); ?>"><?php echo htmlspecialchars($c['course']); ?></option>
                <?php endwhile; ?>
            </select>

            <select id="levelFilter" class="filter-select" onchange="filterStudents()">
                <option value="">All Levels</option>
                <?php if($levels_query) while($l = $levels_query->fetch_assoc()): ?>
                    <option value="<?php echo htmlspecialchars($l['year_level']); ?>">Level <?php echo htmlspecialchars($l['year_level']); ?></option>
                <?php endwhile; ?>
            </select>

            <input type="text" id="studentSearch" class="search-bar" onkeyup="filterStudents()" placeholder="🔍 Search by Name or ID...">
        </div>
    </div>

    <div class="table-card">
        <div class="table-scroll">
            <table id="studentTable">
                <thead>
                    <tr>
                        <th width="150">Student ID</th>
                        <th>Student Name</th>
                        <th>Course & Major</th>
                        <th width="100" style="text-align: center;">Year Level</th>
                        <th width="100" style="text-align: center;">Total Units</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($students_list && $students_list->num_rows > 0): ?>
                        <?php while($student = $students_list->fetch_assoc()): ?>
                        <tr class="student-row" 
                            data-course="<?php echo htmlspecialchars($student['course']); ?>" 
                            data-level="<?php echo htmlspecialchars($student['year_level']); ?>">
                            
                            <td style="color: var(--text-muted); font-family: monospace;"><?php echo htmlspecialchars($student['student_id']); ?></td>
                            <td class="student-name"><?php echo htmlspecialchars($student['student_name']); ?></td>
                            <td>
                                <div><strong><?php echo htmlspecialchars($student['course']); ?></strong></div>
                                <div style="font-size: 12px; color: var(--text-muted);"><?php echo htmlspecialchars($student['major']); ?></div>
                            </td>
                            <td align="center"><span class="badge">Level <?php echo htmlspecialchars($student['year_level']); ?></span></td>
                            <td align="center"><strong><?php echo htmlspecialchars($student['total_units']); ?></strong></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" align="center" style="padding: 40px; color: var(--text-muted);">No student records found. Go to Settings to upload a Master List.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function filterStudents() {
        // Get the values from all 3 inputs
        let searchInput = document.getElementById("studentSearch").value.toUpperCase();
        let courseFilter = document.getElementById("courseFilter").value.toUpperCase();
        let levelFilter = document.getElementById("levelFilter").value.toUpperCase();
        
        let table = document.getElementById("studentTable");
        let tr = table.getElementsByClassName("student-row");
        
        let visibleCount = 0;

        for (let i = 0; i < tr.length; i++) {
            // Get data attributes attached to the <tr> for exact matching
            let rowCourse = tr[i].getAttribute("data-course").toUpperCase();
            let rowLevel = tr[i].getAttribute("data-level").toUpperCase();
            
            // Get the text inside the ID and Name columns
            let tdId = tr[i].getElementsByTagName("td")[0];
            let tdName = tr[i].getElementsByTagName("td")[1];
            
            let idValue = tdId.textContent || tdId.innerText;
            let nameValue = tdName.textContent || tdName.innerText;
            
            // 1. Check Search Match
            let matchesSearch = (idValue.toUpperCase().indexOf(searchInput) > -1 || nameValue.toUpperCase().indexOf(searchInput) > -1);
            
            // 2. Check Dropdown Matches
            let matchesCourse = (courseFilter === "" || rowCourse === courseFilter);
            let matchesLevel = (levelFilter === "" || rowLevel === levelFilter);
            
            // If it passes all 3 rules, display it. Otherwise, hide it.
            if (matchesSearch && matchesCourse && matchesLevel) {
                tr[i].style.display = "";
                visibleCount++;
            } else {
                tr[i].style.display = "none";
            }
        }
        
        // Update the counter at the top
        document.getElementById("visible-count").innerText = visibleCount.toLocaleString();
    }
</script>
</body>
</html>