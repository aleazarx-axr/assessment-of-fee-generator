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
        /* A. PAGE SETUP */
        @page { size: A4; margin: 0; }
        body {
            margin: 0;
            padding: 0;
            background-color: #eee;
            font-family: "Times New Roman", Times, serif;
            font-size: 11pt;
            line-height: 1.15;
            color: #000;
            text-align: justify;
        }
        .sheet {
            width: 210mm;
            min-height: 297mm;
            padding-top: 12.7mm; 
            padding-left: 25.4mm; 
            padding-right: 25.4mm; 
            padding-bottom: 25.4mm; 
            margin: 10mm auto;
            background: white;
            box-shadow: 0 0 5px rgba(0,0,0,0.3);
            box-sizing: border-box;
            position: relative;
        }

        /* B. HEADER SECTION */
        .header-table { width: 100%; margin-bottom: 0; }
        .header-table td { vertical-align: middle; }
        .logo-cell { width: 15%; text-align: center; }
        .logo-left { height: 75px; width: auto; }
        .logo-right { height: 75px; width: auto; }

        .text-cell { 
            text-align: center; 
            line-height: 1.1;
        }
        .univ-name { font-size: 14pt; font-weight: bold; text-transform: uppercase; display: block; }
        .campus-name { font-size: 12pt; font-weight: bold; display: block; }
        .campus-addr { font-size: 11pt; }

        /* C. TITLE */
        .doc-title {
            text-align: center;
            font-weight: bold;
            font-size: 12pt;
            margin-top: 30px; 
            margin-bottom: 20px;
        }

        /* D. STUDENT INFO */
        .info-container {
            width: 100%;
            margin-bottom: 20px;
            text-align: justify;
            text-justify: inter-word;
        }
        .info-row { display: block; margin-bottom: 2px; }
        .info-label { font-weight: bold; }
        .info-val { font-weight: normal; margin-left: 5px; }

        .meta-table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 5px; 
            font-size: 11pt;
        }
        .meta-table td { 
            padding: 0; 
            text-align: left;
            font-weight: normal; 
        }

        /* E. FEES TABLE */
        .fees-table { width: 100%; border-collapse: collapse; margin-top: 15px; font-size: 11pt; }
        .fees-table th { 
            text-align: left; 
            padding: 5px 2px;
            font-weight: bold; 
            border-bottom: 1px dashed #000;
        }
        .fees-table td { 
            text-align: left; 
            padding: 3px 2px; 
            vertical-align: top; 
        }
        
        .col-desc { width: 50%; }
        .col-units { width: 10%; text-align: center !important; }
        .col-amt { width: 15%; text-align: right !important; }
        .col-pct { width: 5%; text-align: center !important; }
        .col-total { width: 20%; text-align: right !important; }

        /* F. TOTALS */
        .total-row td {
            padding-top: 15px;
            font-weight: bold;
        }

        /* G. FOOTER */
        .footer-section { 
            margin-top: 40px; 
            text-align: justify;
            text-justify: inter-word;
        }
        
        .signatory-container {
            margin-top: 50px;
            display: flex;
            justify-content: flex-end;
        }
        .signatory-box {
            text-align: center;
            min-width: 250px;
        }
        .signatory-name { font-weight: bold; text-transform: uppercase; display: block; }
        .signatory-title { display: block; }

        @media print {
            body { background: none; }
            .sheet { margin: 0; box-shadow: none; width: 100%; height: 100%; 
                     padding-top: 12.7mm; padding-left: 25.4mm; padding-right: 25.4mm; padding-bottom: 25.4mm; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>

    <div class="no-print" style="text-align: center; padding: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #333; color: white; border: none; cursor: pointer;">🖨️ Print Document</button>
    </div>

    <div class="sheet">
        <table class="header-table">
            <tr>
                <td class="logo-cell">
                    <img src="WMSU LOGO.png" class="logo-left" alt="" onerror="this.style.visibility='hidden'">
                </td>
                <td class="text-cell">
                    <span class="univ-name">Western Mindanao State University</span>
                    <span class="campus-name">Ipil External Campus</span>
                    <span class="campus-addr"><?php echo $settings['campus_address']; ?></span>
                </td>
                <td class="logo-cell">
                    <img src="WMSU ESU.png" class="logo-right" alt="" onerror="this.style.visibility='hidden'">
                </td>
            </tr>
        </table>

        <div class="doc-title">ASSESSMENT OF FEES</div>

        <div class="info-container">
            <div class="info-row">
                <span class="info-label">STUDENT NAME:</span>
                <span class="info-val"><?php echo $name; ?></span>
            </div>

            <div class="info-row">
                <span class="info-label">STUDENT ID:</span>
                <span class="info-val"><?php echo $id_num; ?></span>
            </div>

            <div class="info-row" style="margin-top: 5px;">
                <span class="info-label">COURSE:</span>
                <span class="info-val"><?php echo $prog_name; ?></span>
            </div>

            <div class="info-row">
                <span class="info-label">MAJOR:</span>
                <span class="info-val"><?php echo strtoupper($major); ?></span>
            </div>

            <table class="meta-table">
                <tr>
                    <td style="width: 20%; font-weight:bold;">COLLEGE: <span style="font-weight:normal;"><?php echo $college; ?></span></td>
                    <td style="width: 20%; font-weight:bold;">SY: <span style="font-weight:normal;"><?php echo $sy; ?></span></td>
                    <td style="width: 15%; font-weight:bold;">SEM: <span style="font-weight:normal;"><?php echo $sem; ?></span></td>
                    <td style="width: 15%; font-weight:bold;">LEVEL: <span style="font-weight:normal;"><?php echo $level; ?></span></td>
                    <td style="width: 30%; font-weight:bold;">STATUS: <span style="font-weight:normal;"><?php echo $status; ?></span></td>
                </tr>
            </table>
        </div>

        <table class="fees-table">
            <thead>
                <tr>
                    <th class="col-desc">CHARGE DESCRIPTION</th>
                    <th class="col-units">UNITS</th>
                    <th class="col-amt">AMOUNT</th>
                    <th class="col-pct">%</th>
                    <th class="col-total">TOTAL</th>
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
                    <td class="col-units"><?php echo number_format($u, 1); ?></td>
                    <td class="col-amt"><?php echo number_format($a, 2); ?></td>
                    <td class="col-pct">0</td>
                    <td class="col-total"><?php echo number_format($line_total, 2); ?></td>
                </tr>
                <?php endfor; ?>
                
                <tr><td colspan="5" style="padding-top: 10px;"></td></tr>

                <tr class="total-row">
                    <td colspan="4" style="text-align: left;">TOTAL CHARGES:</td>
                    <td class="col-total" style="text-align: right !important;"><?php echo number_format($total_charges, 2); ?></td>
                </tr>
            </tbody>
        </table>

        <div class="footer-section">
            <p style="margin: 0;">
                Given this <?php echo $date_string; ?> at <?php echo $settings['campus_name']; ?>, <?php echo $settings['campus_address']; ?>.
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