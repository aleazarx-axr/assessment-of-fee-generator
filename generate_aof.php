<?php
// 1. DATABASE & SETTINGS
$conn = new mysqli('localhost', 'root', '', 'university_fees');
$settings = $conn->query("SELECT * FROM campus_settings LIMIT 1")->fetch_assoc();

// 2. CAPTURE DATA
$name = strtoupper($_POST['student_name']);
$id_num = strtoupper($_POST['student_id']);
list($prog_name, $major, $college) = explode('|', $_POST['program_id']);
$sem = $_POST['semester'];
$sy = $_POST['sy'];
$level = $_POST['level'];
$status = strtoupper($_POST['status']);

// 3. DATE GENERATION
$day_suffix = date("S");
$day = date("j");
$month = strtoupper(date("F"));
$year = date("Y");
$date_string = "Given this {$day}{$day_suffix} day of {$month} {$year}";

// 4. PROCESS CHARGES
$descriptions = []; $units = []; $amounts = [];
if(isset($_POST['fee_desc'])) {
    foreach($_POST['fee_desc'] as $key => $val) {
        if(!empty($val)) {
            $descriptions[] = $val;
            $units[] = $_POST['fee_units'][$key];
            $amounts[] = $_POST['fee_amount'][$key];
        }
    }
}
$total_charges = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Assessment of Fees - <?php echo $name; ?></title>
    <style>
        /* A. PAGE SETUP & COLORS */
        :root {
            --wmsu-crimson: #B22222;
            --wmsu-gold: #FDB913;
        }
        
        /* Let the printer dictate the size, just provide a safe margin */
        @page { size: auto; margin: 15mm; } 
        
        body {
            margin: 0;
            padding: 0;
            background-color: #eee;
            font-family: "Times New Roman", Times, serif; 
            font-size: 11pt;
            line-height: 1.3;
            color: #000;
        }
        
        /* B. SHEET CONTAINER (Fluid for any paper) */
        .sheet {
            width: 100%;
            max-width: 210mm; /* Keeps it looking like a page on screen */
            padding: 20px 30px;
            margin: 10mm auto;
            background: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
            box-sizing: border-box;
            position: relative;
            z-index: 1;
        }

        /* WATERMARK */
        .sheet::before {
            content: "";
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 60%;
            height: 60%;
            background-image: url('WMSU LOGO.png');
            background-repeat: no-repeat;
            background-position: center;
            background-size: contain;
            opacity: 0.07;
            z-index: -1;
        }

        /* C. OFFICIAL LETTERHEAD */
        .header-table { width: 100%; margin-bottom: 15px; border-bottom: 3px double var(--wmsu-gold); padding-bottom: 10px; }
        .header-table td { vertical-align: middle; }
        .logo-cell { width: 15%; text-align: center; }
        .logo-left { height: 85px; width: auto; }
        .logo-right { height: 85px; width: auto; }

        .text-cell { text-align: center; line-height: 1.15; }
        .rep-phil { font-size: 10pt; font-family: Arial, sans-serif; display: block; margin-bottom: 3px; }
        .univ-name { font-size: 15pt; font-weight: bold; text-transform: uppercase; color: var(--wmsu-crimson); display: block; font-family: Arial, sans-serif; letter-spacing: 1px; }
        .campus-name { font-size: 11pt; font-weight: bold; display: block; margin-top: 2px; }
        .campus-addr { font-size: 10pt; font-style: italic; }

        /* D. DOCUMENT TITLE */
        .doc-title {
            text-align: center;
            font-weight: bold;
            font-size: 14pt;
            margin-top: 15px; 
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--wmsu-crimson);
            text-decoration: none;
            text-underline-offset: 4px;
        }

        /* E. STUDENT INFO SECTION (Formal Box) */
        .info-container {
            width: 100%;
            margin-bottom: 25px;
            border: 1px solid #000;
            padding: 10px 15px;
            box-sizing: border-box;
            background-color: #fafafa;
        }
        .info-row { display: flex; justify-content: space-between; margin-bottom: 5px; }
        .info-item { flex: 1; }
        .info-label { font-weight: bold; font-size: 10pt; color: #333; }
        .info-val { font-weight: bold; font-size: 11pt; border-bottom: 1px solid #999; display: inline-block; padding-bottom: 1px; width: 100%; }

        /* F. CHARGES TABLE */
        .fees-table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 11pt; }
        .fees-table th { 
            text-align: left; 
            padding: 8px 5px;
            font-weight: bold; 
            background-color: var(--wmsu-crimson);
            color: white;
            border: 1px solid var(--wmsu-crimson);
            text-transform: uppercase;
            font-size: 10pt;
        }
        .fees-table td { 
            text-align: left; 
            padding: 6px 5px; 
            vertical-align: top; 
            border-bottom: 1px solid #ccc;
            border-left: 1px solid #ccc;
            border-right: 1px solid #ccc;
        }
        
        .col-desc { width: 55%; font-weight: bold; }
        .col-units { width: 15%; text-align: center !important; }
        .col-amt { width: 15%; text-align: right !important; }
        .col-total { width: 15%; text-align: right !important; font-weight: bold; }

        .total-row td {
            padding-top: 12px;
            padding-bottom: 12px;
            font-weight: bold;
            font-size: 12pt;
            border-top: 2px solid var(--wmsu-crimson);
            background-color: #fdfdfd;
        }

        /* G. FOOTER & SIGNATORY */
        .footer-section { 
            margin-top: 35px; 
            text-align: justify;
        }
        
        .signatory-container {
            margin-top: 60px;
            display: flex;
            justify-content: flex-end;
        }
        .signatory-box {
            text-align: center;
            min-width: 250px;
        }
        .signatory-name { font-weight: bold; font-size: 12pt; text-transform: uppercase; display: block; border-bottom: 1px solid #000; padding-bottom: 2px; }
        .signatory-title { display: block; font-size: 10pt; margin-top: 3px; }

        /* H. PRINT HIDING AND COLOR FORCING */
        @media print {
            body { background: none; }
            .sheet { 
                margin: 0; 
                box-shadow: none; 
                max-width: none; 
                width: 100%; 
                padding: 0; 
            }
            .no-print { display: none; }
            
            /* Forces printers to print the Crimson background and gold borders */
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>
<body>

    <div class="no-print" style="text-align: center; padding: 20px;">
        <button onclick="window.print()" style="padding: 12px 25px; background: #B22222; color: white; border: none; cursor: pointer; font-size: 16px; font-weight: bold; border-radius: 5px;">🖨️ Print Official Assessment</button>
        <button onclick="window.close()" style="padding: 12px 25px; background: #333; color: white; border: none; cursor: pointer; font-size: 16px; font-weight: bold; border-radius: 5px; margin-left: 10px;">Close Window</button>
    </div>

    <div class="sheet">
        <table class="header-table">
            <tr>
                <td class="logo-cell">
                    <img src="WMSU LOGO.png" class="logo-left" alt="" onerror="this.style.visibility='hidden'">
                </td>
                <td class="text-cell">
                    <span class="rep-phil">Republic of the Philippines</span>
                    <span class="univ-name">Western Mindanao State University</span>
                    <span class="campus-name">Ipil External Campus</span>
                    <span class="campus-addr"><?php echo $settings['campus_address']; ?></span>
                </td>
                <td class="logo-cell">
                    <img src="WMSU ESU.png" class="logo-right" alt="" onerror="this.style.visibility='hidden'">
                </td>
            </tr>
        </table>

        <div class="doc-title">Assessment of Fees</div>

        <div class="info-container">
            <div class="info-row" style="margin-bottom: 12px;">
                <div class="info-item" style="flex: 2; padding-right: 15px;">
                    <span class="info-label">STUDENT NAME</span>
                    <span class="info-val"><?php echo $name; ?></span>
                </div>
                <div class="info-item" style="flex: 1;">
                    <span class="info-label">STUDENT ID</span>
                    <span class="info-val"><?php echo $id_num; ?></span>
                </div>
            </div>

            <div class="info-row" style="margin-bottom: 12px;">
                <div class="info-item" style="flex: 2; padding-right: 15px;">
                    <span class="info-label">PROGRAM / COURSE</span>
                    <span class="info-val"><?php echo $prog_name; ?></span>
                </div>
                <div class="info-item" style="flex: 1;">
                    <span class="info-label">MAJOR</span>
                    <span class="info-val"><?php echo strtoupper($major); ?></span>
                </div>
            </div>

            <div class="info-row">
                <div class="info-item" style="padding-right: 15px;">
                    <span class="info-label">SCHOOL YEAR</span>
                    <span class="info-val"><?php echo $sy; ?></span>
                </div>
                <div class="info-item" style="padding-right: 15px;">
                    <span class="info-label">SEMESTER</span>
                    <span class="info-val"><?php echo $sem; ?></span>
                </div>
                <div class="info-item" style="padding-right: 15px;">
                    <span class="info-label">YEAR LEVEL</span>
                    <span class="info-val">Level <?php echo $level; ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">STATUS</span>
                    <span class="info-val"><?php echo $status; ?></span>
                </div>
            </div>
        </div>

        <table class="fees-table">
            <thead>
                <tr>
                    <th class="col-desc">Charge Description</th>
                    <th class="col-units">Units</th>
                    <th class="col-amt">Rate/Amount</th>
                    <th class="col-total">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                for($i = 0; $i < count($descriptions); $i++): 
                    $u = floatval($units[$i]);
                    $a = floatval($amounts[$i]);
                    $line_total = $u * $a;
                    $total_charges += $line_total;
                ?>
                <tr>
                    <td class="col-desc"><?php echo strtoupper($descriptions[$i]); ?></td>
                    <td class="col-units"><?php echo ($u > 1) ? number_format($u, 1) : '-'; ?></td>
                    <td class="col-amt"><?php echo number_format($a, 2); ?></td>
                    <td class="col-total"><?php echo number_format($line_total, 2); ?></td>
                </tr>
                <?php endfor; ?>
                
                <tr class="total-row">
                    <td colspan="3" style="text-align: right; text-transform: uppercase;">Total Assessed Amount:</td>
                    <td class="col-total" style="color: var(--wmsu-crimson);">PHP <?php echo number_format($total_charges, 2); ?></td>
                </tr>
            </tbody>
        </table>

        <div class="footer-section">
            <p style="margin: 0;">
                Given this <strong><?php echo $date_string; ?></strong> at <?php echo $settings['campus_name']; ?>, <?php echo $settings['campus_address']; ?>.
            </p>
            <div class="signatory-container">
                <div class="signatory-box">
                    <span class="signatory-name"><?php echo $settings['coordinator_name']; ?></span>
                    <span class="signatory-title"><?php echo $settings['coordinator_title']; ?></span>
                </div>
            </div>
        </div>
    </div>

</body>
</html>