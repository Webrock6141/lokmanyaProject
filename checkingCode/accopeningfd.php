<?php
/*
  Author : Mohammadkaif
  date   : 18-09-2025
  Reason : New UI Design
*/

if (isset($_REQUEST['file_changelogs'])) {
    $file_changelogs = array();
    $file_changelogs[] = array(
        "DATE" => "18-09-2025",
        "IBANK_VERSION" => "2.24.0",
        "AUTHOR_NAME" => "Mohammadkaif",
        "TYPE" => array(
            "TESTED" => array("tested")
        )
    );
    header("Content-Type: Application/json");
    echo json_encode($file_changelogs);
    return;
}

// Start session
session_start();
// To avoid bookmarking
// require_once('auth.php');
// DB connection file
// include('dbConnection.php');
// include('accSampleHeaderkaif.php');


    $db_host = "localhost";
    $db_user = "root";  // Your database username (usually 'root' on XAMPP)
    $db_pass = "";      // Your database password. This is the problem.
    $db_name = "devgad"; // Replace with your actual database name

    // Fix the password here:
    // If you have not set a password, it should be empty.
    // If you have set a password for the 'root' user, enter it here.

    // $conn = mysql_connect($db_host, $db_user, $db_pass) or die("Could not connect to database");

    // mysql_select_db($db_name) or die("Could not select database");

    // Connect to the database
    // $conn = mysql_connect($db_host, $db_user, $db_pass) or die("Could not connect to database");

    // Select the database
    // mysql_select_db($db_name) or die("Could not select database");

$curdate = date('d-M-Y');
$menutype = 'accopn';
$_SESSION['jointholderTableItemCount'] = '';
$sessiondate = $_SESSION['TRANS_SESSION_DATE'];

unset($_SESSION['grntableItem1Count1']);
unset($_SESSION['grntableItem1']);
unset($_SESSION['noofrows']);
unset($_SESSION['grntableItem1Count1op']); // For Operator tab grid
unset($_SESSION['grntableItem1op']); // For Operator tab grid

$regioncode = $_SESSION['REGIONID'];
$brno = $_SESSION['DTCPEJ'];

$sql = "SELECT LENGTH('" . $brno . "') AS len";
$result = mysql_query($sql);
$row = mysql_fetch_array($result);
$brnolen = $row['len'];

switch ($brnolen) {
    case 1:
        $sdaccno = '999000' . $brno;
        break;
    case 2:
        $sdaccno = '99900' . $brno;
        break;
    case 3:
        $sdaccno = '9990' . $brno;
        break;
    case 4:
        $sdaccno = '999' . $brno;
        break;
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Lokmanya</title>
    <link href="CSS/tooplate_style.css" rel="stylesheet" type="text/css" />
    <link href="CSS/styles.css" rel="stylesheet" type="text/css" />
    <link href="CSS/stylesheetkaif.css" rel="stylesheet" type="text/css" />
    <link href="CSS/Sidemenu_styles.css" rel="stylesheet" type="text/css" />
    <script language="javascript" type="text/javascript" src="js/datetimepicker.js"></script>
    <script language="javascript" type="text/javascript" src="js/accountopening1.js"></script>
    <style>
        body,
        html {
            margin: 0;
            padding: 0;
            width: 100%;
            font-family: Arial, sans-serif;
            font-size: 14px;
            background-color: #e6ecf0;
        }

        .form-container {
            width: 98%;
            max-width: 1800px;
            margin: 30px auto;
            background-color: white;
            /* border-radius: 10px; */
            padding: 36px;
            border: 1px solid #000000;
            box-sizing: border-box;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .form-container label {
            font-weight: bold;
            margin-bottom: 6px;
            display: block;
            color: #444;
            text-align: left;
            /* Aligns the labels to the left */
        }

        .form-container input[type=text],
        .form-container input[type=number],
        .form-container select,
        .form-container textarea {
            width: 280px;
            padding: 8px 12px;
            font-size: 14px;
            border: 1px solid #ffffff;
            /* border-radius: 6px; */
            box-sizing: border-box;
            resize: vertical;
            transition: all 0.2s ease-in-out;
            display: block;
            /* Makes the input a block-level element */
            margin: 0 auto;
            /* This centers the input horizontally */
        }

        .form-container input[type=text]:focus,
        .form-container input[type=number]:focus,
        .form-container select:focus,
        .form-container textarea:focus {
            border-color: #5a9cf8;
            box-shadow: 0 0 5px rgba(90, 156, 248, 0.5);
            outline: none;
        }

        .form-container textarea {
            height: 60px;
        }

        .form-container input[disabled],
        .form-container select[disabled],
        .form-container textarea[disabled] {
            background-color: #ffffff;
            color: #ffffff;
            cursor: not-allowed;
            border-color: #e0e0e0;
        }

        .checkbox-group {
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 6px;
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 6px;
            justify-content: flex-start;
            /* Aligns the checkboxes to the left */
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 28px 24px;
            justify-items: center;
            /* Centers the input boxes horizontally within the grid */
        }

        .transfer-mode-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 32px 24px;
            margin-bottom: 20px;
            justify-items: center;
            /* Centers the input boxes in the grid */
        }

        .transaction-particular-grid {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 32px 24px;
        }

        .form-footer {
            display: flex;
            justify-content: center;
            gap: 22px;
            margin-top: 34px;
        }

        .form-footer button {
            padding: 10px 40px;
            font-weight: bold;
            border: 1px solid #1a3a57;
            background-color: #1f4e79;
            color: #fff;
            cursor: pointer;
            border-radius: 6px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            transition: background-color 0.3s ease;
        }

        .form-footer button:hover {
            background-color: #1a3a57;
        }

        .asterisk {
            color: red;
        }

        .form-section-header {
            display: flex;
            gap: 40px;
            flex-wrap: wrap;
            align-items: center;
        }

        .centered-radios {
            text-align: left;
            /* Aligns the radios to the left */
        }

        .centered-radios label {
            display: inline-block;
            margin-right: 20px;
        }

        .info-section {
            display: none;
            width: 100%;
            margin-left: 0px;
            border: 0px solid;
        }

        .info-table {
            width: 100%;
            border: 0px solid;
            border-top: none;
            margin-top: 0px;
        }

        .info-table td.label {
            width: 40%;
            text-align: left;
            /* Aligns label text in table cells to the left */
        }

        .info-table input[type="text"],
        .info-table textarea,
        .info-table select {
            width: 300px;
            display: block;
            margin: 0 auto;
        }

        .full-width-input {
            width: 400px !important;
        }

        .styled-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .styled-table th,
        .styled-table td {
            padding: 12px 15px;
            border: 1px solid #e0e0e0;
            text-align: left;
        }

        .styled-table thead tr {
            background-color: #f2f2f2;
            color: #333;
            text-align: left;
            font-weight: bold;
        }

        .styled-table tbody tr:nth-of-type(even) {
            background-color: #f9f9f9;
        }

        .styled-table tbody tr:hover {
            background-color: #f0f0f0;
        }

        #actab {
            border-collapse: collapse;
            width: 100%;
        }

        /* Styles for a selected tab */
        .tabborsel {
            background-color: #313131;
            /* A blue background for the active tab */
            color: #fff;
            /* White text for contrast */
            font-weight: bold;
            /* Bolds the text */
        }

        /* General tab styles */
        .tabbor,
        .tabbordisable,
        .tabborsel {
            border: 1px solid #ddd;
            /* A light grey border on all sides */
            padding: 10px;
            /* Adds space around the text inside the cell */
            text-align: center;
            /* Horizontally centers the text */
            border-radius: 5px 5px 0 0;
            /* Rounds the top corners of the tabs */
            cursor: pointer;
            /* Changes the mouse cursor to a pointer */
        }

        /* Styles for disabled tabs */
        .tabbordisable {
            background-color: #f1f1f1;
            /* A light grey background for disabled tabs */
            color: #777;
            /* Darker grey text */
            cursor: not-allowed;
            /* Changes the mouse cursor to 'not allowed' */
        }

        /* Styles for links inside the tabs */
        .tabbor a,
        .tabbordisable a,
        .tabborsel a {
            text-decoration: none;
            /* Removes the underline from links */
            color: inherit;
            /* Inherits the color from the parent cell */
            display: block;
            /* Makes the link fill the entire cell */
        }

        /* Hover effect for tabs */
        .tabbor:hover,
        .tabbordisable:hover {
            background-color: #e2e2e2;
            /* A slightly darker grey background on hover */
        }

        /* Fixed Deposit */
        .form-section-header {
            display: flex;
            align-items: center;
            width: 100%;
        }

        .ac-opening-container {
            /* Styles for the left-aligned content */
            display: flex;
            align-items: center;
            margin-right: auto;
        }

        .centered-radios {
            /* Styles for the center-aligned content */
            display: flex;
            justify-content: center;
            width: 100%;
            gap: 20px;
            margin-bottom: -10rem;
        }

        .transfer-mode-grid {
            margin-left: 50px;
            margin-top: 20px;
        }

        .transaction-particular-grid {
            margin-left: 100px;
        }

        .atm-container {
            display: flex;
            justify-content: flex-end;
            width: 100%;
        }

        .atm-label-container {
            display: flex;
            justify-content: space-between;
            /* Pushes the label and checkbox to opposite ends */
            align-items: center;
            width: 80px;
            /* Adjust the width as needed to fit your layout */
        }

        #atm {
            margin-bottom: 10px;
        }


        /* Buttoms code */

        .button-container {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 5px;
            background-color: #ffffff;
            border: 1px solid #000;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            gap: 2px;
            width: 98%;
            margin-left: auto;
            margin-right: auto;
            margin-top: 50px;
        }

.button-container input[type="button"] {
    display: inline-block;
    padding: 8px 15px;
    font-weight: bold;
    color: #fff;
    background-color: #4b6a8b; /* Primary button color */
    border: 1px solid #2e4d6b;
    cursor: pointer;
    text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.4);
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.2), 0 1px 2px rgba(0, 0, 0, 0.2);
    transition: background-color 0.2s ease;
}

.button-container input[type="button"]:hover:not() {
    background-color: #3f5873;
}

.button-container .disabled {
    background-color: #929292; 
    border-color: #7a7a7a;
    color: #c0c0c0;
    cursor: not-allowed;
    text-shadow: none;
    box-shadow: none;
}

.dom-label-container {
  display: flex;
  align-items: center;  /* vertically center label and checkbox */
  gap: 12px;             /* space between text and checkbox */
}

.dom-label-container label {
  font-weight: bold;
}
 #dom {
    margin-bottom: 10px;
}

.interest-container {
  display: flex;
  align-items: center;   /* vertically center label & select */
  gap: 10px;             /* spacing between label and select */
  margin-top: 14px;
}

.interest-container label {
  font-weight: bold;
  white-space: nowrap;   /* prevent label text from breaking */
}

.interest-container select {
  width: 150px;
  height: 32px;
  border: 1px solid black;
}

.donate-box {
  display: flex;
  align-items: center;  /* aligns label and select in one row */
  gap: 10px;            /* space between label and dropdown */
  margin-top: 14px;
}



.transaction-box select {
  width: 260px;
  height: 30px;
  border: 1px solid black;
  margin-left: 1.2%;
}

    </style>
</head>

<body>
    <?php
    include('header.php');
    // $sdaccno = formatAccountNo($brno,$_SESSION['PRODUCT_CODES']['FD']);
    ?>
<div align="center" style="border:0px solid;border-bottom:none; width:98%; margin-top:40px; margin-left: auto; margin-right: auto;">
    <table id="actab" border="0">
        <tr>
            <td class="tabborsel" width="16%" id="tab1">
                <a href="/ac-holder-info">A/c Holder's Information</a>
            </td>
            <td class="tabbor" width="16%" id="tab2">
                <a href="nominee.php">Nominee Details</a>
            </td>
            <td class="tabbordisable" width="16%" id="tab3">
                <a href="jointholder.php">Joint Holder's Details</a>
            </td>
            <td class="tabbordisable" width="16%" id="tab4">
                <a href="introduceby.php">Introduced By</a>
            </td>
            <td class="tabbordisable" width="16%" id="tab5">
                <a href="guardians.php">Guardian's Details</a>
            </td>
            <td class="tabbordisable" width="16%" id="tab6" style="display: none;">
                <a href="/atm-card-details">ATM Card Details</a>
            </td>
            <td class="tabbordisable" width="16%" id="tab7">
                <a href="/operator-details" style="text-decoration: none;">Operator Details</a>
            </td>
        </tr>
    </table>
</div>
    <div class="form-container">
        <div>
            <h2 class="form-header" style="font-size: 1.5rem;  color: #1e3a8a;">Account Creation</h2>
            <hr/>
        </div>

    <div class="form-section-header">
            <div class="centered-radios">
                <label><input type="radio" name="btype" value="1"  <?php echo $checkbit1; ?> /> Fresh</label>
                <label><input type="radio" name="btype" value="2"  <?php echo $checkbit2; ?> /> Renew</label>
                <label><input type="radio" name="btype" value="3"  <?php echo $checkbit3; ?> /> Others</label>
            </div>


        
            <div style="margin-left: 4%; text-align: right;">
    <label for="actype" style="margin-right: 20%;">*A/c Opening:</label>
    <select id="actype" name="actype" style="width:180px; height:35px; border:1px solid black;">
        <option value="fd">Fixed Deposit</option>
    </select>
    
</div>


        </div>
         <!-- Upload buttons -->
  <button type="button" style="margin-left:75%; background-color: #313131; color:#ffffff;  height:35px; padding: 0 12px; border:1px solid black; cursor:pointer;">Upload Photo</button>
  <button type="button" style="height:35px; background-color: #313131; color:#ffffff; padding: 0 12px; border:1px solid black; cursor:pointer;">Upload Signature</button>
  <button type="button" style="height:35px; background-color: #313131; color:#ffffff; padding: 0 12px; border:1px solid black; cursor:pointer;">Upload KYC</button>

  
        

        <div class="form-grid">
            <div>
                <label for="sharetype">Share Type</label>
                <select name="sharetype" id="sharetype"  style="width:260px; height:30px; border:1px solid black;">
                     <option value="">-- Select Share Type --</option>
                    <option value="regular">1-- MEMBERSHIP SHARE</option>
                    <option value="tax_saving">2-- GOVERNMENT SHARE </option>
                    <option value="senior_citizen">3-- NON-MEMBERSHIP SHARE</option>
                    <option value="senior_citizen">4-- NOMINAL MEMBER</option>
                </select>
                <label for="ncustid" style="margin-top:14px;">Form Id<span class="asterisk">*</span></label>
                <input name="ncustid" id="ncustid" value="<?php echo $ncustid; ?>"  style="width:260px; height:24px; border:1px solid black;">
                <label for="opening_date" style="margin-top:14px;">Opening Date<span class="asterisk">*</span></label>
                <input type="date" name="opening_date" id="opening_date" value="<?php echo isset($opening_date) ? $opening_date : ''; ?>" style="width:260px; height:24px; border:1px solid black;">
                
                <label for="ncustid" style="margin-top:14px;">Customer Id <span class="asterisk">*</span></label>
                <input name="ncustid" id="ncustid" value="<?php echo $ncustid; ?>"  style="width:260px; height:24px; border:1px solid black;">
                <div class="dom-label-container">
                     <label for="dom" style="margin-top: 10px;">Domestic Deposite to Staff</label>
                     <input style="margin-top: 10px;;" type="checkbox" name="dom" id="dom" <?php if ($batm1 == 1) echo "checked"; ?> />
                </div>
                
                <label for="cstatus" style="margin-top:14px;">Customer Status <span class="asterisk">*</span></label>
                <select name="cstatus" id="cstatus"  style="width:260px; height:30px; border:1px solid black; margin-bottom:10px; margin-left:-1%;">
                    <option value="<?php echo $stid . "--" . $cstatus; ?>"><?php echo $cstatus; ?></option>
                </select>
                <label for="naccno">Account No</label>
                <input name="naccno" id="naccno" value="<?php echo $naccno; ?>"  style="width:260px; height:24px; border:1px solid black;">
                <label for="nfdtype" style="margin-top:14px;">FD Type <span class="asterisk">*</span></label>
                <select name="nfdtype" id="nfdtype" style="width:260px; height:30px; border:1px solid black;">
                    <option value="">-- Select FD Type --</option>
                    <option value="regular">1-- 46 DAYS TO 180 DAYS</option>
                    <option value="tax_saving">2-- 1 YEAR TO 2 YEARS </option>
                    <option value="senior_citizen">3-- 2 YEARS TO 3 YARS</option>
                    <option value="flexi">4-- 3 YEARS ABOVE</option>
                    <option value="cumulative">6-- KALPVRUKSHA SCHEME </option>
                    <option value="non_cumulative">12-- REINVESTMENT LOKMANYA</option>>
                    <option value="non_cumulative">13-- LOCKER DEPOSIT</option>>
                    <option value="non_cumulative">14-- 30 DAYS TO 45 DAYS</option>>
                    <option value="non_cumulative">15-- 181 DAYS TO 364 DAYS</option>>
                    <option value="non_cumulative">21-- LOKMANYA DOUBLE DEPOSIT</option>>
                    <option value="non_cumulative">57-- LOKMANAYA CHILD INVESTMENT SCHEME</option>>
                    <option value="non_cumulative">70-- LOK-MONSOON YOJANA 2025</option>>
                    <option value="non_cumulative">71-- SIDDHI VINAYAK NIVESH</option>>
                    <option value="non_cumulative">72-- LOKMANAYA ANANDOTSAV NIVESH YOJNA</option>>
                </select>
                <label for="day" style="margin-top:14px; font-weight:bold;">Deposit Period<span class="asterisk">*</span></label>
                <div style="display:flex; gap:6px; margin-top:6px;">
                <input type="text" name="day" id="day" maxlength="2" placeholder="DD" style="width:80px; height:24px; border:1px solid black; text-align:center;">
                <input type="text" name="month" id="month" maxlength="2" placeholder="MM" style="width:80px; height:24px; border:1px solid black; text-align:center;">
                <input type="text" name="year" id="year" maxlength="4" placeholder="YYYY" style="width:100px; height:24px; border:1px solid black; text-align:center;">
              </div>
               <!-- Rate of Interest -->
                <label for="rate" style="margin-top:14px;">Rate of Interest</label>
                <input type="text" name="rate" id="rate" style="width:260px; height:24px; border:1px solid black;" readonly>
                <!-- Deposit Amount -->
                 <label for="deposit" style="margin-top:14px;">Deposit Amount<span class="asterisk">*</span></label>
                 <input type="number" name="deposit" id="deposit" value="<?php echo $agentname; ?>"  style="width:260px; height:26px; border:1px solid black;" min="0" step="1" oninput="this.value = this.value.replace(/[^0-9]/g, ''); calculateInterest();">
                 <!-- Interest Amount -->
                  <label for="interest" style="margin-top:14px;">Interest Amount</label>
                  <input type="text" name="interest" id="interest" style="width:260px; height:24px; border:1px solid black;" readonly>
                  
                    <script>
                        function calculateInterest() {
                            let deposit = parseFloat(document.getElementById("deposit").value) || 0;
                            let rate = 0;

                            // Example: Auto-calculate interest rate based on deposit ranges
                            if (deposit >= 100000) {
                                rate = 8.5;   // 8.5% for deposits >= 1 lakh
                            } else if (deposit >= 50000) {
                                rate = 7.5;   // 7.5% for deposits >= 50k
                            } else if (deposit > 0) {
                                rate = 6.0;   // 6% for deposits below 50k
                            }

                            // Set rate field
                            document.getElementById("rate").value = rate ? rate + "%" : "";

                            // Calculate interest
                            let interest = (deposit * rate) / 100;
                            document.getElementById("interest").value = interest ? interest.toFixed(2) : "";

                            // Calculate maturity amount
                            let maturity = deposit + interest;
                            document.getElementById("maturity").value = maturity ? maturity.toFixed(2) : "";
                            }
                            </script>
                            <!-- Maturity Amount -->
                        <label for="maturity" style="margin-top:14px;">Maturity Amount</label>
                        <input type="text" name="maturity" id="maturity" style="width:260px; height:24px; border:1px solid black;" readonly>
                       
                      

            </div>
            <div>
                <label for="shareacno" style="margin-top:14px;">Share A/c No</label>
                <input name="shareacno" id="shareacno" value="<?php echo $nshareaccno; ?>"  style="width:260px; height:24px; border:1px solid black;" />
                <label for="nfdtype" style="margin-top:14px;">DMA</label>
                <select name="nfdtype" id="nfdtype" style="width:260px; height:30px; border:1px solid black; margin-left:-0.8%;">
                    <option value="">-- Select --</option>
                </select>
                <label for="cname" style="margin-top:14px;">Name</label>
                <input name="cname" id="cname" value="<?php echo $cname; ?>"  style="width:260px; height:24px; border:1px solid black;">
                <div class="dom-label-container">
                     <label for="dom" style="margin-top: 10px;"> Emp.Security FD</label>
                     <input style="margin-top: 10px;" type="checkbox" name="dom" id="dom" <?php if ($batm1 == 1) echo "checked"; ?> />
                </div>
                <label for="ncustid" style="margin-top:14px;">Phone number <span class="asterisk">*</span></label> 
                <input name="ncustid" id="ncustid" value="<?php echo $ncustid; ?>"  style="width:260px; height:24px; border:1px solid black;">
                <label style="margin-top:14px; font-weight:bold;">Date of Birth <span class="asterisk">*</span></label>
                <div style="display:flex; gap:6px; margin-top:6px; ">
                  <input type="text" name="dob_day" id="dob_day" maxlength="2" placeholder="DD" style="width:70px; height:24px; border:1px solid black; text-align:center; margin-left:1%;">
                  <input type="text" name="dob_month" id="dob_month" maxlength="2" placeholder="MM" style="width:70px; height:24px; border:1px solid black; text-align:center; margin-left:-30%;">
                  <input type="text" name="dob_year" id="dob_year" maxlength="4" placeholder="YYYY" style="width:100px; height:24px; border:1px solid black; text-align:center; margin-left:-30%;">
                </div>
                <label style="margin-top:14px; font-weight:bold;">Age <span class="asterisk">*</span></label>
                <div style="display:flex; gap:6px; margin-top:6px;">
                    <input type="text" name="dob_year" id="dob_year" maxlength="4" placeholder="YYYY" style="width:100px; height:24px; border:1px solid black; text-align:center; margin-left:1%;">
                    <input type="text" name="dob_month" id="dob_month" maxlength="2" placeholder="MM" style="width:70px; height:24px; border:1px solid black; text-align:center; margin-left:-30%;" >
                   <input type="text" name="dob_day" id="dob_day" maxlength="2" placeholder="DD" style="width:70px; height:24px; border:1px solid black; text-align:center; margin-left:-30%;">       
                </div>
                <label for="majorminor" style="margin-top:14px;">Major / Minor</label>
                <input name="majorminor" id="majorminor" value="<?php echo $nmajorminor; ?>"  style="width:260px; height:24px; border:1px solid black;">
               
               
                <div class="transaction-box">
  <label for="nfdtype22" style="font-weight:bold; margin-right:10px;   margin-top: 10px;">
    Mode of Transaction <span class="asterisk">*</span>
  </label>
  <select name="nfdtype22" id="nfdtype22">
    <option value="">-- Select Mode --</option>
    <option value="cash">By Cash</option>
    <option value="online">Online</option>
    <option value="transfer">By Transfer</option>
  </select>
</div>
                        <label for="ncustid" style="margin-top:14px;">Transaction No.</label>
                        <input name="ncustid" id="ncustid" value="<?php echo $ncustid; ?>"  style="width:260px; height:24px; border:1px solid black;">
                       <div class="donate-box">
  <label for="nfdtype1" style="font-weight:bold; margin-right:10px;">
    Are you willing to donate to our NGO <span class="asterisk">*</span>
  </label>
  <select name="nfdtype1" id="nfdtype1" 
          style="width:120px; height:28px; border:1px solid black;">
    <option value="">-- Select --</option>
    <option value="yes">Yes</option>
    <option value="no">No</option>
  </select>
</div>

                     <label for="ncustid" style="margin-top:14px;">LMCS Bank A/C No.<span class="asterisk">*</span></label>
                    <input name="ncustid" id="ncustid" value="<?php echo $ncustid; ?>"  style="width:260px; height:24px; border:1px solid black;">

               
            </div>

            <div>
                 <label for="cname" style="margin-top:14px;">A/C Status</label>
                <select name="nfdtype" id="nfdtype" style="width:260px; height:30px; border:1px solid black; margin-left:-0.8%;">
                            <option value="">-- Select --</option>
                            <option value="regular">INDIVIDUAL</option>
                            <option value="tax_saving">STAFF</option>
                            <option value="tax_saving">JOINT ACCOUNT</option>
                </select>
                <div class="dom-label-container">
                     <label for="dom" style="margin-top: 10px;"> Interest on maturity</label>
                     <input style="margin-top: 10px;" type="checkbox" name="dom" id="dom" <?php if ($batm1 == 1) echo "checked"; ?> />
                </div>
                <div class="interest-container">
                    <label for="fdintcaltype1">Interest Transfered A/C type To</label>
                    <select name="fdintcaltype1" id="fdintcaltype1">
                      <option value="">-- Select --</option>
                      <option value="1">SB</option>
                      <option value="2">ECS</option>
                    </select>
                </div>
                <label for="splinst">Special Inst</label>
                <input name="splinst" id="splinst" value="<?php echo $splinst; ?>" maxlength="250"  style="width:260px; height:24px; border:1px solid black;" />
                <div>
                <label for="fdparticulars">Particular</label>
                <input name="fdparticulars" id="fdparticulars" value="<?php echo $cparticulars; ?>" maxlength="250"  style="width:260px; height:24px; border:1px solid black;" />
                </div>
                 <label for="splinst">Recipt No<span class="asterisk">*</span></label>
                <input name="splinst" id="splinst" value="<?php echo $splinst; ?>" maxlength="250"  style="width:260px; height:24px; border:1px solid black;" />
                 <label for="splinst">Donation Amount</label>
                <input type="number" name="splinst" id="splinst" value="<?php echo $splinst; ?>" min="0" step="1"style="width:260px; height:24px; border:1px solid black; margin-left:-0.6%;">
                <label for="splinst">IFSC Code</label>
                <input name="splinst" id="splinst" value="<?php echo $splinst; ?>" maxlength="250"  style="width:260px; height:24px; border:1px solid black;" />
                <label for="executive" style="margin-top:14px;">Executive</label>
                <input name="splinst" id="splinst" value="<?php echo $splinst; ?>" maxlength="250"  style="width:260px; height:24px; border:1px solid black;" />
                <label for="lwa" style="margin-top:14px;">LWA</label>
                <input name="lwa" id="lwa" value="<?php echo $splinst; ?>" maxlength="250" d style="width:260px; height:24px; border:1px solid black;" />
                 <label style="margin-top:14px;">Options</label>
                <div class="checkbox-group">
                    <label><input type="checkbox" name="senior" id="senior"  <?php if ($bseniorc == 1) echo "checked"; ?> /> Senior Citizen</label>
                    <label><input type="checkbox" name="bulkdep" id="bulkdep"  <?php if ($nbulk == 1) echo "checked"; ?> /> Bulk Deposit</label>
                    <label><input type="checkbox" name="scheme" id="scheme"  <?php if ($nscheme == 1) echo "checked"; ?> /> Scheme</label>
                    <?php if ($empsecurbit == 1) { ?>
                        <label><input type="checkbox" name="empsecurebit" id="empsecurebit" checked  style="border:1px solid black;" /> Emp.Security</label>
                    <?php } ?>
                </div>
                
            </div>

            <div>
                <label for="address" style="margin-top:14px;">Address</label>
                <textarea name="address" id="address"  style="width:260px; height:24px; border:1px solid black;"><?php echo $caddress; ?></textarea>
                <label style="margin-top:14px; font-weight:bold;">Maturity Date <span class="asterisk">*</span></label>
                <div style="display:flex; gap:6px; margin-top:6px; ">
                  <input type="text" name="dob_day" id="dob_day" maxlength="2" placeholder="DD" style="width:70px; height:24px; border:1px solid black; text-align:center; margin-left:1%;">
                  <input type="text" name="dob_month" id="dob_month" maxlength="2" placeholder="MM" style="width:70px; height:24px; border:1px solid black; text-align:center; margin-left:-2%;">
                  <input type="text" name="dob_year" id="dob_year" maxlength="4" placeholder="YYYY" style="width:100px; height:24px; border:1px solid black; text-align:center; margin-left:-2%;">
                </div>
                 <label for="lwa" style="margin-top:14px;">PAN No</label>
                <input name="lwa" id="lwa" value="<?php echo $splinst; ?>" maxlength="250" d style="width:260px; height:24px; border:1px solid black;" />
                 <label for="lwa" style="margin-top:14px;">Aadhaar No</label>
                 <input type="text" name="lwa" id="lwa" value="<?php echo $splinst; ?>" maxlength="12" pattern="\d{12}" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,12);" style="width:260px; height:24px; border:1px solid black;" placeholder="Enter 12-digit Aadhaar" />
                 <label for="fdintcaltype" style="margin-top:14px;">Int. Calc. Type</label>
                <select name="fdintcaltype" id="fdintcaltype" style="width:260px; height:32px; border:1px solid black; margin-left:-0.8%;">
                    <optionvalye="">-- Select --</option>
                    <option value="1">Simple</option>
                    <option value="2">Compound</option>
                </select>
                <label for="fdintcaltype" style="margin-top:14px;">Operations<span class="asterisk">*</span></label>
                <select name="fdintcaltype" id="fdintcaltype" style="width:260px; height:32px; border:1px solid black; margin-left:-0.8%;">
                    <optionvalye="">-- Select --</option>
                    <option value="1">Either or Surviour</option>
                </select>
               <label for="lwa" style="margin-top:14px;">Account No</label>
                <input type="text" name="lwa" id="lwa" value="<?php echo $splinst; ?>" maxlength="15" pattern="\d{15}" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,15);" style="width:260px; height:24px; border:1px solid black;" placeholder="Enter 15-digit Account No" />
                <label for="cname" style="margin-top:14px;">A/C Holder Name</label>
                <input name="cname" id="cname" value="<?php echo $cname; ?>"  style="width:260px; height:24px; border:1px solid black;">
                <label for="cname" style="margin-top:14px;">Scroll Date</label>
                <input type="text" name="cname" id="cname" value="<?php echo date('d-m-Y'); ?>"  style="width:260px; height:24px; border:1px solid black;" readonly>

                <label for="istatus" style="margin-top:14px;">Maturity Alert <span class="asterisk">*</span></label>
                <select name="istatus" id="istatus"  style="width:250px; height:30px; border:1px solid black;">
                    <optionvalye="">-- Select --</option>
                </select>
                <label for="ioperation" style="margin-top:14px;">Auto Renewal <span class="asterisk">*</span></label>
                <select name="ioperation" id="ioperation"  style="width:260px; height:30px; border:1px solid black;">
                    <optionvalye="">-- Select --</option>
                    <option value="1">Yes</option>
                    <option value="1">No</option>
                </select>
                <label for="lwa" style="margin-top:14px;">Customer Bank A/C No</label>
                <input type="text" name="lwa" id="lwa" value="<?php echo $splinst; ?>" maxlength="15" pattern="\d{15}" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,15);" style="width:260px; height:24px; border:1px solid black;" placeholder="Enter 15-digit Account No" />
            </div>
        </div>

        <div class="transfer-mode-grid">
            <div class="button-container">
    <p style="padding: 0; margin: 2px;">
        <?php
        $check = $_REQUEST['contra'];
        if ($check != 1) {
            $check = 0;
        }
        $audit = $_SESSION['AUDITID'];
        if ($audit == 1) {
        ?>
            <input class="disabled" type="button" name="new1" id="new1" disabled="disabled" value="New" onclick="accopenNew('<?php echo $check; ?>');"/>
        <?php
        } else {
        ?>
            <input class="submit" type="button" name="new1" id="new1" value="New" onclick="accopenNew('<?php echo $check; ?>');"/>
        <?php
        }
        if ($check == 1) {
        ?>
            <input type="button" name="ok" id="ok" value="OK" class="disabled" disabled="disabled" onClick="savedata();"/>
        <?php
        } else {
        ?>
            <input class="disabled" type="button" name="save" id="save" value="Save" disabled onClick="savemaster();"/>
        <?php
        }
        ?>
        <input type="hidden" class="form-control" placeholder="Enter ..." autocomplete='off' id="file2" name="file2" disabled>

        <input class="disabled" type="button" name="modify" id="modify" value="Modify" disabled onClick="modifycheck();"/>
        <input class="disabled" type="button" name="delete" id="delete" value="Delete" disabled onClick="delcheck();"/>
        <input class="submit" type="button" name="search" id="search" value="Search" onClick="searchmaster();"/>
        <input class="submit" type="button" name="cancel" id="cancel" value="Cancel" onClick="redirectBack('<?php echo $check; ?>');"/>
        <input class="submit" type="button" name="close" id="close" value="Close" onClick="CloseRDMaster();"/>
        <input class="disabled" type="button" name="print" id="print" value="Print" disabled onClick="checkprint(1);"/>
        <input hidden class="disabled" type="button" name="print1" id="print1" value="Print(old)" disabled onClick="checkprint(2);"/>
        <input class="disabled" type="button" name="accprint" id="accprint" value="Print Form" disabled onClick="printAccount();"/>
        <input class="disabled" type="button" name="formview" id="formview" value="View Form" disabled onClick="viewform();"/>
    </p>
</div>
        </div>


       
      
</body>

</html>