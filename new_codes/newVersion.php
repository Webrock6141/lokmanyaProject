<?php
session_start();

// NOTE: The `mysql_*` functions used in this code are deprecated and have been removed
// in newer versions of PHP. It is highly recommended to migrate to a modern database
// extension like MySQLi or PDO to prevent security vulnerabilities and ensure compatibility.

// --- Database Connection (Simulated for this example) ---
if (!isset($_SESSION['DTCPEJ'])) $_SESSION['DTCPEJ'] = '106';
if (!isset($_SESSION['MISLOG'])) $_SESSION['MISLOG'] = '0';
// if (!isset($_SESSION['SESS_USER_NAME'])) $_SESSION['SESS_USER_NAME'] = 'DEVGAD';
$_SESSION['SESS_USER_NAME'] = 'DEVGAD';
if (!isset($_SESSION['EDP'])) $_SESSION['EDP'] = 1;
if (!isset($_SESSION['mrgid'])) $_SESSION['mrgid'] = 1;

$goldloanEnabledBrs = array("196", "201", "106", "73", "127", "164", "61", "194", "134", "126", "95", "79", "100", "63", "112", "119", "161", "43", "278", "197", "198", "124", "178", "135", "105", "10", "16", "9", "118", "150", "257", "177", "51", "70", "182", "29", "234", "163", "169", "12", "14", "41", "132", "129", "39", "37", "202", "145", "113", "36", "251", "152", "204", "133", "138", "136", "203", "7", "109", "172", "130");
$displayGoldLoan = in_array($_SESSION['DTCPEJ'], $goldloanEnabledBrs) ? "block" : "none";
// --- End of Old Code Simulation ---

// --- Menu Data Structure ---
$menuTabs = array("Menu", "Deposits", "Loan");

if ($_SESSION['MISLOG'] == '0') {
    $categoryMap = array(
        "Menu" => array("Masters", "Non-Banking", "General Accounting", "Others", "Exceptional Reports", "Settings", "Modify"),
        "Deposits" => array("Savings Bank", "Recurring Deposit", "Fixed Deposit", "Security Deposit", "Pigmy"),
        "Loan" => array("Loan", "Term Loan", "Cash Credit", "Loan on Deposit", "Loan Against Papers", "OD on Deposit"),
    );

    // Submenus for "Menu" tab
    $subMenuMap["Menu"] = array(
        "Masters" => array("A/c Opening", "A/c Form Printing", "Customer Master", "General Master", "Customer KYC Swapping", "Single Customer KYC Update", "Customer Details", "Lockers", "Insurance Master", "User Authority", "Form Upload", "Specimen Upload"),
        "Non-Banking" => array("Non-Banking Transactions", "Non-Banking Reports"),
        "General Accounting" => array("General Accounting", "Master", "General Ledger", "Personal Ledger"),
        "Others" => array("Passbook Printing", "Current Status", "Year Lock"),
        "Exceptional Reports" => array("Exceptional Transactions", "Log Reports", "Back dated Report"),
        "Settings" => array("Security Deposit", "Speedup", "Term Loan", "Loan on FD"),
        "Modify" => array("SB Transaction Modify-Delete", "RD Transaction Modify-Delete"),
    );

    // 3rd level sub-menu items
    $subSubMenuMap = array(
        "General Master" => array("Quote", "Religion Master", "Caste Master", "Purpose Master", "PriorityMaster", "Area Master"),
        "Lockers" => array("Masters", "Cabinet Master", "Locker Master", "Account Opening", "Locker Transaction", "Transactions", "Locker Transactions", "Locker Operation", "Close Locker/Surrender", "Last Rent Date Update", "FD Lein", "Reports", "Personal Ledger", "Cash Book", "Rent Due", "Locker Statement", "Nominee Details", "A/C Opening List"),
        "Insurance Master" => array("Reports", "Insurance Details"),
    );

    // SubMenuMap for Deposits (truncated for brevity)
    $subMenuMap["Deposits"] = array(
        "Savings Bank" => array("SB Transaction", "SB Closing", "SB Interest Posting Method", "Balancing Statement", "Balancing Statement Memberwise", "Cash Book", "Cash Book Summary", "Personal Ledger", "SB Register", "A/C Opening List", "A/C Closing List", "FD Quarterly Post Int List", "SB Interest Paid", "Status Details", "Summarized Status Details", "Interest Certificate", "Checking Balance", "KYC Compliance Report", "Joint Holder Details", "Introducer List", "Nominee Details"),
        "Recurring Deposit" => array("RD Transaction", "RD Interest Posting", "Simple Closing", "Compound Closing", "Compound Closing View", "Closing Position", "SB to RD Provision Master", "SB to RD Posting", "SB to RD Posting Delete", "Balancing Statement", "Balancing Statement Memberwise", "Tour Linked RD Statement", "Cash Book", "Cash Book Summary", "Personal Ledger", "A/C Opening List", "A/C Closing List", "RD Register", "A/C Matured List", "Status Details", "RD Interest Calculation", "Recurring Interest Paid Statement", "Interest Certificate", "Interest Payable Ledger", "RD Installment Due List", "RD Interest Payable Statement", "RD Interest Payabel Pricing", "KYC Compliance Report", "Maturity Letter", "Joint Holdeer Details", "Introducer List", "Nominee Details"),
        "Fixed Deposit" => array("FD Closing", "FD Closing View", "Closing Position", "FD Partial Payable", "Coupon issue for Travel", "TDS view yearly", "TDS Deduction Details", "Form 15(G/H) Printing", "Update 15(G) & 15(H) Form", "FD Interest Posting", "Quarterly TDS Report", "TDS Auto Deduct", "SB ECS LD OD Posting Form", "Payable", "ECS Marking", "FD Int. Tr To LD", "Balancing Statement", "Schemewise Balancing Statement", "Balancing Statement Memberwise", "Personal Ledger", "Interest Payable Ledger", "Customerwise Payable Ledger", "Interest Posting Details", "Interest Paid List", "Interst Certificate", "List of Loan on FD"),
        "Security Deposit" => array("SD Transaction", "SD Closing", "SD Interest Calculation", "Balance Statement", "Cash Book", "Cash Book Summary", "Personal Ledger", "A/C Opened List", "A/C Closed List"),
        "Pigmy" => array("Agent Creation", "Accounnt Opening", "Scheme Master", "Daily Transaction", "Withdrawal/Closing", "Change Date", "Pigmy-Customer Linking", "Pigmy Interest Calculation", "Balance Statement as On", "Balancing Confirmation Letter", "Balancing Statement TDS", "Agentwise as on Bal", "Agentwise Cofirmation", "Agent/Date Wise", "Commission Chart", "Personal Ledger", "Monthly Pigmy", "Agent Register", "Daily Pigmy", "Pigmy Sub Ledger", "15 Days Balance Summary", "15 Days Balance Details", "A/C Opened List", "A/C Clossed List", "Matured A/C List", "Interest Certificate", "KYC Compliance Report", "Nominee Details"),
    );


    // SubMenuMap for Loan (truncated for brevity)
    $subMenuMap["Loan"] = array(
        "Loan" => array("Loan Application"),
        "Term Loan" => array("A/C Opening", "Loan Transaction", "Regular Recovery", "Regular Rec. Future Calculation", "EMI Recovery", "Balance Statement", "Personal Ledger", "Cash Book", "Cash Book Summary", "Loan Chart", "Installment Statement", "Installment Due List", "Installment Due List Datewise", "Insurance Due List", "Overdue List", "Closed List", "Recovery Statement", "Disbursment List", "N.P.A Statement", "Recovery Analysis", "Insurance List", "Loan Security Details", "Guarantor List", "Reminder Notice", "Guarantor Notice", "Recall Notice", "Legal Notice"),
        "Cash Credit" => array("Account Opening", "Transaction", "Cash Credit A/C Closing", "Interest Calculation", "Balance Statement", "Personal Ledger", "Disbursement List", "OverDue List", "Closing List", "Status Report", "Recovery Statement", "Cash Book Report"),
        "Loan on Deposit" => array("Account Opeing", "Recovery", "Loan on FD Release", "Interest Posting Compound FD", "Balance Statement", "Personal Ledger", "Cash Book", "Cash Book Sumamry", "Due List", "Interest Recieved on Loan", "Maturity List", "Disbursement List", "LD Register", "Opening List", "Opening Statement"),
        "Loan Against Papers" => array("Account Opening", "Transaction", "Recovery", "Balance Statement", "Personal Ledger", "Cash Book", "Cash Book Summary", "Due List", "Interest Recieved on Loan", "Maturity List", "Disbursment List", "LD Register", "Opening List", "Opening Statement", "Closure List"),
        "OD on Deposit" => array("Account Opening", "Transaction", "OD Closing", "Intrest Calculation", "Balance Statement", "Personal Ledger", "Disbursment List", "Overdue List", "FD Maturity List"),
    );
}

// Map menu items to their files (truncated for brevity)
$linkOverrides = array(
    "A/c Opening" => "acc.php",
    "A/c Form Printing" => "accountprint.php",
    "General Master" => "generalmaster.php",
    "Customer Master" => "customermaster.php",
    "Customer KYC Swapping" => "customerswap.php",
    "Single Customer KYC Update" => "customersinglekycupdate.php",
    "Customer Details" => "customerdetails.php",
    "Lockers" => "lockers.php",
    "Insurance Master" => "insurancemaster.php",
    "User Authority" => "userscreenauth.php",
    "Form Upload" => "formupload.php",
    "Specimen Upload" => "specimenupload.php",
    "Savings Bank" => "savings.php",
    "Recurring Deposit" => "recurringdeposit.php",
    "Fixed Deposit" => "fixeddeposit.php",
    "Security Deposit" => "securitydep.php",
    "Pigmy" => "pigmi.php",
    "Premium Saving" => "savingspm.php",
    "Loan Application" => "loanapp.php",
    "Term Loan" => "termloan.php",
    "Cash Credit" => "ccloan.php",
    "Loan On Deposit" => "loanondeposit.php",
    "Loan Against Paper Security" => "loanonpapersecurity.php",
    "Gold Loan" => "goldloan.php",
    "OD on Deposit" => "od.php",
    "General Accounting" => "genaccounting.php",
    "Passbook Printing" => "passbookprint.php",
    "Donation" => "kalpdonation.php",
    "Current Status" => "currentstatusnew.php",
    "Update Balances" => "balanceupdate.php",
    "Year Lock" => "yearlock.php",
    "Transaction Locking" => "transactionlocking.php",
    "Contra Transfer" => "contratransfer.php",
    "Passing Officer" => "passingofficer.php",
    "Lein Deposit" => "leindeposit.php",
    "Porting LMCS" => "rspatch.php",
    "RO/HO Reports" => "roho.php",
    "SpeedUp" => "speedup.php",
    "Space Remove" => "spaceremove.php",
    "Interest Certificate" => "interestcerother.php",
    "Non-Banking Transactions" => "nonbankingtr.php",
    "Exceptional Transaction" => "exceptionaltransaction.php",
    "Log Report" => "exceptionaltransactionlog.php",
    "Back Dated Report" => "exptransbackdate.php",
    "FD Settings" => "fdsettings.php",
    "Rate Master" => "fdratemaster.php",
    "Prematured" => "fdpremat.php",
    "RD Settings" => "rdsettings.php",
    "RD Prematured" => "rdsettingspremat.php",
    "Pigmi Settings" => "pigmisettings.php",
    "Commission Settings" => "commissionsetting.php",
    "Loan on FD" => "ldsettings.php",
    "Security Deposit" => "sdsettings.php",
    "Change FD Rates" => "changefdrates.php",
    "Change LD Sanction Amount" => "changeldsanamt.php",
    "FD Print Lock Settings" => "fdprintset.php",
    "Deposit Int. Calc." => "depintcalc.php",
    "Ledger Locking" => "ledgerlock.php",
    "Deposits" => "misDepConsolidation.php",
    "Loan" => "misLoanConsolidation.php",
    "Investments" => "misInvestConsolidation.php",
    "Cash Balance" => "misCashBalConsolidation.php",
    "Bank Balance" => "misBankBalConsolidation.php",
    "Balance Sheet" => "misBalSheetConsolidation.php",
    "Profit & Loss" => "misProfitLossConsolidation.php",
    "New A/C Opened" => "misNewACOpenedConsolidation.php",
    "Interest Recovered" => "misInterestRecoveredConsolidation.php",
    "Daily Report" => "misDailyReportConsolidation.php"
);

$thirdOverrides = array(
    "Recurring Deposit" => array("RD Settings" => "rdsettings.php", "RD Prematured" => "rdsettingspremat.php"),
    "Fixed Deposit" => array("FD Settings" => "fdsettings.php", "Rate Master" => "fdratemaster.php", "Prematured" => "fdpremat.php"),
    "Pigmy" => array("Pigmi Settings" => "pigmisettings.php", "Commission Settings" => "commissionsetting.php"),
);

// --- Link Helpers ---
function slugify($str)
{
    $s = strtolower(trim($str));
    $s = preg_replace('/[^a-z0-9]+/i', '-', $s);
    return trim($s, '-');
}

function baseForTab($tab)
{
    $map = array(
        "Masters" => "/masters/",
        "Transactions" => "/transactions/",
        "Reports" => "/reports/",
        "Letters" => "/letters/",
        "Utilities" => "/utilities/",
        "Deposits" => "/deposits/",
        "Loan" => "/loan/",
        "General Accounting" => "/general-accounting/",
        "Others" => "/others/",
        "Exceptional Report" => "/exceptional-report/",
        "Settings" => "/settings/",
        "Consolidation" => "/consolidation/",
        "Regionwise" => "/regionwise/"
    );
    return isset($map[$tab]) ? $map[$tab] : "/";
}

function linkForItem($tab, $item)
{
    global $linkOverrides;
    if (isset($linkOverrides[$item])) return $linkOverrides[$item];
    return baseForTab($tab) . slugify($item) . ".php";
}

function linkForThird($tab, $parentItem, $subItem)
{
    global $thirdOverrides;
    if (isset($thirdOverrides[$parentItem][$subItem])) return $thirdOverrides[$parentItem][$subItem];
    return baseForTab($tab) . slugify($parentItem) . "/" . slugify($subItem) . ".php";
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lokmanya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        html,
        body {
            font-size: 14px !important;
            /* lock font scaling */
            zoom: 100% !important;
            /* disable browser scaling effect */
            -webkit-text-size-adjust: none;
            /* disable auto font adjust */
            text-size-adjust: none;
        }

      .mega-dropdown {
    position: absolute;
    width: 1000px;          /* default for big desktops */
    max-width: 90vw;        /* ✅ responsive: never exceed screen */
    height: auto;           /* ✅ flexible height */
    max-height: 90vh;       /* ✅ prevent overflow off screen */
    left: 0;
    top: 100%;
    background: #ffffff;
    z-index: 1000;
    display: none;
    flex-direction: row;
    overflow: hidden;       /* no scrollbars unless forced */
}

.mega-dropdown.show {
    display: flex;
}

.mega-left {
    width: 250px;
    background: #ffffff;
    flex-shrink: 0;
    overflow-y: auto;       /* scroll only if left list is too long */
}

.mega-right {
    flex: 1;
    padding: 20px;
    overflow-y: auto;       /* scroll only if content exceeds max-height */
    overflow-x: hidden;
    display: flex;
    font-weight: 300;
    font-family: Arial, sans-serif;
    line-height: 2;         /* text inside mega-right */
    font-size: 13px;
    position: relative;
}

.mega-right .submenu-container {
    flex: 1;
}

/* ✅ Keep category-item spacing consistent across screens */
.category-item {
    line-height: 2px; 
}

/* 📐 Responsive breakpoints */
@media (max-width: 1600px) {
    .mega-dropdown {
        width: 900px;
    }
}

@media (max-width: 1400px) {
    .mega-dropdown {
        width: 800px;
    }
}

@media (max-width: 1200px) {
    .mega-dropdown {
        width: 90vw;          /* fluid width */
        flex-direction: column; /* stack left + right vertically */
        height: auto;
        max-height: 85vh;     /* still bounded to viewport */
    }

    .mega-left {
        width: 100%;          /* full width when stacked */
        border-right: none;
        border-bottom: 1px solid #ddd;
    }

    .mega-right {
        width: 100%;
    }
}


        .mega-third-menu {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            display: none;
            border-left: 1px solid #ddd;
        }

        /* Submenu item styles */
        .submenu-item {
            font-size: 14px;
            list-style: none;
        }

        .submenu-item a {
            color: #777;
            text-decoration: none;
            transition: color 0.2s ease, background-color 0.2s ease;
            display: block;
            padding: 2px 4px;
            position: relative;
            background-color: transparent;
        }

        /* New CSS for hover effect on specific items */
        .submenu-item.has-sub-submenu:hover>a {
            color: #FF2D55 !important;
            /* background-color: #f2f2f2 !important; */
            border-radius: 4px;
        }

        .submenu-item a:hover {
            color: #FF2D55;
            /* background-color: #f2f2f2; */
        }

        .has-sub-submenu {
            position: relative;
            display: block;
        }

        .has-sub-submenu .sub-submenu-arrow {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            opacity: 0;
            transition: opacity 0.3s ease;
            margin-right: 40%;
        }

        .has-sub-submenu:hover .sub-submenu-arrow {
            opacity: 1;
        }

        .sub-submenu-content {
            display: none;
        }

        .sub-submenu-content.active {
            display: block;
        }

        /* .nav-link {
            display: inline-block;
            padding: 6px 12px;
            color: #ffffff !important;
            transition: all 0.2s ease;
        }

        .nav-item:hover .nav-link {
            background-color: #fff !important;
            color: #000 !important;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        } */

        .mega-left .category-item {
            cursor: pointer;
        }

        .mega-left .active {
            background: #fff;
            font-weight: bold;
        }

        .nav-link-custom-li {
            font-size: 14px;
            font-weight: 600;
        }

       .navbar-brand {
    /* Position the logo absolutely within the navbar */
    position: relative;
    /* Move it to the right side of the navbar */
    right: -8%;
    /* Adjust this value to control how far it is from the top */
    top: -25px; 
}

.navbar-brand img {
    height: 55px;
    width: 150px;
    margin: 0;
}

        .nav-item:hover .nav-link i.fa-chevron-down {
            transform: rotate(180deg) !important;
            transition: transform 0.2s ease;
        }

        .nav-link i.fa-chevron-down {
            transition: transform 0.2s ease;
            transform: rotate(0deg);
        }

        

.category-item {
    width: auto;
    height: auto;
    padding-right: 30px;
    line-height: 40px;
    margin-left: 25px;
    margin-right: 25px;
    cursor: pointer;
    font-family: semibold (woff2);
    position: relative;
    padding-left: 15px; 
    font-size: 14px;   
    color: rgba(124, 122, 122, 0.9);  /* gray by default */
    transition: color 0.15s ease-in-out;
}

/* hide arrow by default */
.category-item .fa-solid.fa-chevron-right {
    visibility: hidden;
    transition: color 0.15s ease-in-out;
    line-height: 40px;
}

/* on hover only text turns black */
.category-item:hover {
    color: #000000;
}

/* on hover arrow appears in muted color */
.category-item:hover .fa-solid.fa-chevron-right {
    visibility: visible;
    color: #6c757d;
}

/* 🔥 when active (clicked/hovered in JS), bold black text + arrow visible */
.category-item.active {
    color: #000000;
    font-weight: 600;
}

.category-item.active .fa-solid.fa-chevron-right {
    visibility: visible;
    color: rgba(124, 122, 122, 0.9);  /* gray by default */
}


        .form-control::placeholder {
            color: lightgray;
        }

        .mega-third-menu a {
            color: #555 !important;
            /* Pink */
        }

        .mega-third-menu a:hover {
            color: #e60073 !important;
            /* Darker pink on hover */
        }

        /* Style only "Quote" inside General Master third menu */
        #sub-menu-general-master a:nth-child(2) {
            /* background-color: #313131; */
            /* light blue */
            color: #212529BF !important;
            /* white text */
            /* padding: 6px 10px; */
            /* text-align: center; */
            border-radius: 4px;
            font-weight: 700;
            font-family: Arial, sans-serif;
            line-height: 2;
            pointer-events: none;
            /* make it not hoverable/clickable */
        }

        /* Style only Masters, Transactions, Reports inside Lockers third menu */
        #sub-menu-lockers a {
            color: #555 !important;
            /* normal color for other items */
            background-color: transparent;
            /* padding: 4px 8px; */
            font-family: Arial, sans-serif;
            display: block;
            line-height: 2;
            border-radius: 4px;
            font-weight: 300;
        }

        #sub-menu-lockers a:hover {
            color: #FF2D55 !important;
        }

        #sub-menu-lockers a:nth-child(2),
        #sub-menu-lockers a:nth-child(7),
        #sub-menu-lockers a:nth-child(13) {
            /* background-color: #313131; */
            /* Blue background */
            color: #212529BF !important;
            /* White text */
            font-weight: 700;
            font-family: Arial, sans-serif;
            line-height: 2;
            /* padding: 4px; */
            pointer-events: none;
            /* Optional: make them not hoverable/clickable like Quote */
        }

        /* Style "Reports" in Insurance Master third menu */
        #sub-menu-insurance-master a {
            color: #555 !important;
            /* normal color for other items */
            background-color: transparent;
            display: block;
            /* border-radius: 4px; */
            font-weight: 300;
        }

        #sub-menu-insurance-master a:hover {
            color: #FF2D55 !important;
        }

        #sub-menu-insurance-master a:nth-child(2) {
            /* background-color: #313131; */
            /* Blue background */
            color: #212529BF !important;
            /* White text */
            font-weight: 700;
            font-family: Arial, sans-serif;
            line-height: 2;
            /* text-align: center; */
            /* padding: 4px; */
            pointer-events: none;
            /* Optional: not clickable like Quote */
        }

        /* Update the existing CSS styles to match the Tata CLiQ effect */
        .nav-item {
            position: relative;
            /* Add padding to the list item to create the larger hover area */
            padding: 0 16px;
            height: 56px;
            cursor: pointer;
            display: flex;
            /* Ensures vertical centering of the link */
            align-items: center;
        }

        .nav-link {
            /* Remove padding from the link itself */
            padding: 0 !important;
            color: #fff !important;
            transition: all 0.2s ease;
        }

        /* Change the hover effect to target the nav-item */
        .nav-item:hover {
            background-color: #ffffff !important;
            /* A lighter gray for the background */
            box-shadow: none;
            /* Remove the box shadow */
        }

        .nav-item:hover .nav-link {
            color: #000 !important;
        }

        .nav-item:hover .mega-dropdown {
    display: flex; /* Or display: block; if you are not using flexbox */
}




        /* --- Media Queries for Responsiveness --- */
        @media (max-width: 991px) {

            /* Hide desktop specific elements */
            .mega-dropdown,
            .navbar-collapse .ms-auto,
            .navbar-brand img {
                display: none !important;
            }

            /* Adjust the top bar for mobile */
            .d-flex.justify-content-between.align-items-center.px-4.text-white.fw-bold {
                margin-right: 0 !important;
                justify-content: center !important;
            }

            .d-flex.gap-3.align-items-center {
                flex-direction: column;
                align-items: flex-start !important;
                gap: 0.5rem !important;
            }

            /* Make the navigation bar a standard Bootstrap collapsible menu */
            .navbar-toggler {
                display: block;
            }

            .navbar-collapse {
                display: none;
                position: absolute;
                width: 100%;
                top: 56px;
                /* Below the navbar */
                left: 0;
                background: #212121;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
                z-index: 999;
            }

            .navbar-collapse.show {
                display: block;
            }

            .navbar-nav {
                flex-direction: column !important;
                width: 100%;
            }

            .nav-item {
                width: 100%;
            }

            .nav-link.fw-bold {
                width: 100%;
                text-align: left;
            }

            .nav-link i.fa-chevron-down {
                display: none;
            }

            /* A simple dropdown for mobile */
            .nav-item:hover .mega-dropdown.show {
                display: none;
                /* Hide the desktop mega menu on hover on mobile */
            }
        }

        /* Make sure chevron always aligns */
        .nav-link .arrow-icon {
            margin-left: 6px;
            font-size: 0.75rem;
            /* keep it small */
            transition: transform 0.2s ease;
        }

        /* Rotate only on hover */
        .nav-item:hover .arrow-icon {
            transform: rotate(180deg);
        }

        /* Hide arrows on mobile view */
        @media (max-width: 991px) {
            .nav-link .arrow-icon {
                display: none !important;
            }
        }

     /* Default styles for smaller screens (under 992px) */
/* Default style for large desktops (992px and above) */
/* Large desktops (992px and above) */
/* Default / large desktops */
/* All desktops / PCs */
.menu-aligner {
  width: 17%;              /* keeps it relative for smaller PCs */
  max-width: 250px;        /* prevents it from growing too much on big desktops */
  min-width: 200px;        /* prevents it from shrinking too much */
  margin: 0 auto; 
  display: block;
}
.menu-aligner {
  margin: 0 auto;
  display: block;
}

/* Small desktops / PCs (<= 1366px wide) */
@media (max-width: 1366px) {
  .menu-aligner {
    width: 17%;   /* works best here */
    min-width: 200px;
    max-width: 250px;
  }
}

/* Medium desktops & laptops (1367px - 1600px) */
@media (min-width: 1367px) and (max-width: 1600px) {
  .menu-aligner {
    width: 8%;   /* tighter for laptops */
    min-width: 135px;
    max-width: 170px;
  }
}

/* Large desktops / big monitors (> 1600px) */
@media (min-width: 1601px) {
  .menu-aligner {
    width: 10%;   /* smaller percentage so it doesn’t look too wide */
    min-width: 230px;
    max-width: 270px;
  }
}


.search-bar {
  background: #404040;
  font-size: 12px;
  height: 40px;
  max-width: 550px;
  width: 100%;
  margin: 0 auto;
  display: flex;
  align-items: center;
}

.search-bar input {
  flex: 1;                  /* input takes remaining space */
  min-width: 200px;         /* prevents it from shrinking too much */
  max-width: calc(100% - 80px); /* keeps space for icons */
  padding: 6px 10px;
  color: #fff;
}

.search-bar span {
  display: flex;
  align-items: center;
  justify-content: center;
}

/* Large desktops */
@media (min-width: 1400px) {
  .search-bar {
    max-width: 550px;
  }
}

/* Medium desktops */
@media (max-width: 1399px) and (min-width: 1200px) {
  .search-bar {
    max-width: 450px;
  }
}

/* Small desktops */
@media (max-width: 1199px) {
  .search-bar {
    max-width: 380px;
  }
}

    </style>
</head>

<body>
    <div class="container-fluid p-0">
        <div class="d-flex" style="height:50px; font-size:12px;">
            <div style="background:#212121; width:28.9vw;"></div>
            <div class="d-flex justify-content-between align-items-center px-4 text-white fw-bold" style="background:#000; width:100%;">
                <div>ERP Version 1.25.4</div>
                <div class="d-flex gap-3 align-items-center" style="margin-right: 20%;">
                    <span>
                        <?php echo date('d-M-Y'); ?>
                    </span>
                    <span>
                        <?php echo isset($_SESSION['SESS_USER_NAME']) ? htmlspecialchars($_SESSION['SESS_USER_NAME']) : 'Guest'; ?>
                    </span>
                    <a href="/change-pass.php" class="text-white text-decoration-none">Change Password</a>
                    <a href="/auth-form.php" class="text-white text-decoration-none">Sign in / Sign up</a>
                </div>
            </div>
        </div>
    </div>

   <nav class="navbar navbar-expand-lg navbar-dark" style="background:#212121; height:56px;">
  <div class="container-fluid">
    <a class="navbar-brand me-3" href="#">
      <img src="lok.png" height="55" width="150" alt="Logo" style="margin:0;">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNavbar">
      <ul class="navbar-nav d-flex align-items-center menu-aligner" style="padding-left: 0 !important;">
        <?php foreach ($menuTabs as $tab) : ?>
            <li class="nav-item position-relative nav-link-custom-li d-flex align-items-center" style="height:56px; cursor:pointer;">
                <a class="nav-link fw-bold px-3 cat-item d-flex align-items-center" href="/accopeningfd.php">
                    <?= $tab ?>
                    <?php if (isset($categoryMap[$tab]) || isset($subMenuMap[$tab])): ?>
                        <i class="fa-solid fa-chevron-down ms-2 small arrow-icon"></i>
                </a>
                            <div class="mega-dropdown shadow">
                                <div class="mega-left">
                                    <?php
                                    $categoriesToDisplay = isset($categoryMap[$tab]) ? $categoryMap[$tab] : array_keys($subMenuMap[$tab]);
                                    foreach ($categoriesToDisplay as $index => $cat) :
                                    ?>
                                        <div class="p-2 border-bottom category-item <?= $index === 0 ? 'active' : '' ?>" data-target="cat-<?= slugify($tab) ?>-<?= slugify($cat) ?>">
                                            <?= $cat ?> <i class="fa-solid fa-chevron-right float-end mt-1"></i>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                                <div class="mega-right">
                                    <div class="col-6 submenu-container">
                                        <?php
                                        $categoriesToDisplay = isset($categoryMap[$tab]) ? $categoryMap[$tab] : array_keys($subMenuMap[$tab]);
                                        foreach ($categoriesToDisplay as $index => $cat) :
                                            $colClass = ($cat === 'Masters') ? 'col-12' : 'col-md-4 col-sm-6';
                                        ?>
                                            <div id="cat-<?= slugify($tab) ?>-<?= slugify($cat) ?>" class="submenu row <?= $index === 0 ? '' : 'd-none' ?>">
                                                <h6 class="text-muted fw-bold col-12"><?= $cat ?></h6>

                                                <?php
                                                if (isset($subMenuMap[$tab][$cat]) && is_array($subMenuMap[$tab][$cat])) {
                                                    foreach ($subMenuMap[$tab][$cat] as $item) {
                                                        $hasSubMenuClass = isset($subSubMenuMap[$item]) ? 'has-sub-submenu' : '';
                                                        $itemId = slugify($item);
                                                        echo '<div class="' . $colClass . ' submenu-item ' . $hasSubMenuClass . '" data-sub-menu-id="' . $itemId . '">';
                                                        echo '    <a href="' . htmlspecialchars(linkForItem($tab, $item)) . '">';
                                                        echo '        ' . $item;
                                                        echo '    </a>';
                                                        if (isset($subSubMenuMap[$item])) {
                                                            echo '    <span class="sub-submenu-arrow"><i class="fa-solid fa-chevron-right small text-muted"></i></span>';
                                                        }
                                                        echo '</div>';
                                                    }
                                                } else {
                                                    echo '<span class="text-danger">No submenu available for ' . $cat . '</span>';
                                                }
                                                ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <div class="col-6 mega-third-menu">
                                        <?php foreach ($subSubMenuMap as $parentItem => $subItems) : ?>
                                            <div class="sub-submenu-content" id="sub-menu-<?= slugify($parentItem) ?>">
                                                <h6 class="text-muted fw-bold"><?= $parentItem ?></h6>
                                                <?php foreach ($subItems as $subItem) : ?>
                                                    <a href="#" class="text-decoration-none d-block"><?= $subItem ?></a>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>

               <form class="search-bar rounded overflow-hidden">
  <span class="px-3 text-secondary">
    <i class="fa fa-search"></i>
  </span>
  <input type="text" class="form-control border-0 bg-transparent text-white" placeholder="Search for Products">
  <span class="px-3 text-secondary" style="cursor: pointer;">
    <i class="fa fa-microphone"></i>
  </span>
</form>


            </div>
        </div>
    </nav>
    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Script to handle switching content inside the mega menu
            document.querySelectorAll('.category-item').forEach(cat => {
                cat.addEventListener('mouseenter', function() {
                    const megaRight = this.closest('.mega-dropdown').querySelector('.mega-right');
                    megaRight.querySelector('.submenu-container').querySelectorAll('.submenu').forEach(sub => sub.classList.add('d-none'));
                    const targetId = this.getAttribute('data-target');
                    const targetSubmenu = document.getElementById(targetId);
                    if (targetSubmenu) {
                        targetSubmenu.classList.remove('d-none');
                    }
                    this.parentElement.querySelectorAll('.category-item').forEach(c => c.classList.remove('active'));
                    this.classList.add('active');

                    // Hide the third-level menu when a new category is hovered
                    megaRight.querySelector('.mega-third-menu').style.display = 'none';
                });
            });

            // Script to handle showing the third-level sub-menu
            document.querySelectorAll('.has-sub-submenu').forEach(parentItem => {
                const subMenuId = parentItem.getAttribute('data-sub-menu-id');
                const targetSubMenu = document.getElementById(`sub-menu-${subMenuId}`);
                const megaRight = parentItem.closest('.mega-right');
                const thirdMenuPanel = megaRight.querySelector('.mega-third-menu');

                parentItem.addEventListener('mouseenter', function() {
                    // Hide all other third-level sub-menus
                    megaRight.querySelectorAll('.sub-submenu-content').forEach(sub => sub.classList.remove('active'));
                    // Show the correct third-level sub-menu and the panel
                    if (targetSubMenu) {
                        targetSubMenu.classList.add('active');
                        thirdMenuPanel.style.display = 'block';
                    }
                });

                parentItem.addEventListener('mouseleave', function() {
                    setTimeout(() => {
                        if (!parentItem.matches(':hover') && !thirdMenuPanel.matches(':hover')) {
                            thirdMenuPanel.style.display = 'none';
                            targetSubMenu.classList.remove('active');
                        }
                    }, 50);
                });

                thirdMenuPanel.addEventListener('mouseleave', function() {
                    setTimeout(() => {
                        if (!parentItem.matches(':hover') && !thirdMenuPanel.matches(':hover')) {
                            thirdMenuPanel.style.display = 'none';
                            targetSubMenu.classList.remove('active');
                        }
                    }, 50);
                });
            });

            // Script to handle showing/hiding the main mega dropdown
            document.querySelectorAll('.nav-item').forEach(navItem => {
                const navLink = navItem.querySelector('.nav-link');
                const megaDropdown = navItem.querySelector('.mega-dropdown');

                if (navLink && megaDropdown) {
                    navLink.addEventListener('mouseenter', function() {
                        megaDropdown.classList.add('show');
                    });

                    navItem.addEventListener('mouseleave', function() {
                        setTimeout(() => {
                            if (!navItem.matches(':hover') && !megaDropdown.matches(':hover')) {
                                megaDropdown.classList.remove('show');
                            }
                        }, 50);
                    });

                    megaDropdown.addEventListener('mouseleave', function() {
                        setTimeout(() => {
                            if (!navItem.matches(':hover') && !megaDropdown.matches(':hover')) {
                                megaDropdown.classList.remove('show');
                            }
                        }, 50);
                    });
                }
            });
        });
    
    </script>
</body>

</html>