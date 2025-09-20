<?php
session_start();

// NOTE: The `mysql_*` functions used in this code are deprecated and have been removed
// in newer versions of PHP. It is highly recommended to migrate to a modern database
// extension like MySQLi or PDO to prevent security vulnerabilities and ensure compatibility.

// --- Database Connection (Simulated for this example) ---
if (!isset($_SESSION['DTCPEJ'])) $_SESSION['DTCPEJ'] = '106';
if (!isset($_SESSION['MISLOG'])) $_SESSION['MISLOG'] = '0';
if (!isset($_SESSION['SESS_USER_NAME'])) $_SESSION['SESS_USER_NAME'] = 'ADMIN';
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
        "General Master" => array("Religion Master", "Caste Master", "Purpose Master", "PriorityMaster", "Area Master"),
        "Lockers" => array("Masters", "Cabinet Master", "Locker Master", "Account Opening", "Locker Transaction", "Transactions", "Locker Transactions"),
        "Insurance Master" => array("Policy Master", "Policy Issue", "Policy Reports"),
        "Customer Master" => array("New Customer", "Update Customer", "Delete Customer"),
        "User Authority" => array("Role Master", "Assign Roles", "User Audit"),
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
    "A/c Opening" => "accopening.php", "A/c Form Printing" => "accountprint.php", "General Master" => "generalmaster.php", "Customer Master" => "customermaster.php", "Customer KYC Swapping" => "customerswap.php", "Single Customer KYC Update" => "customersinglekycupdate.php", "Customer Details" => "customerdetails.php", "Lockers" => "lockers.php", "Insurance Master" => "insurancemaster.php", "User Authority" => "userscreenauth.php", "Form Upload" => "formupload.php", "Specimen Upload" => "specimenupload.php", "Savings Bank" => "savings.php", "Recurring Deposit" => "recurringdeposit.php", "Fixed Deposit" => "fixeddeposit.php", "Security Deposit" => "securitydep.php", "Pigmy" => "pigmi.php", "Premium Saving" => "savingspm.php", "Loan Application" => "loanapp.php", "Term Loan" => "termloan.php", "Cash Credit" => "ccloan.php", "Loan On Deposit" => "loanondeposit.php", "Loan Against Paper Security" => "loanonpapersecurity.php", "Gold Loan" => "goldloan.php", "OD on Deposit" => "od.php", "General Accounting" => "genaccounting.php", "Passbook Printing" => "passbookprint.php", "Donation" => "kalpdonation.php", "Current Status" => "currentstatusnew.php", "Update Balances" => "balanceupdate.php", "Year Lock" => "yearlock.php", "Transaction Locking" => "transactionlocking.php", "Contra Transfer" => "contratransfer.php", "Passing Officer" => "passingofficer.php", "Lein Deposit" => "leindeposit.php", "Porting LMCS" => "rspatch.php", "RO/HO Reports" => "roho.php", "SpeedUp" => "speedup.php", "Space Remove" => "spaceremove.php", "Interest Certificate" => "interestcerother.php", "Non-Banking Transactions" => "nonbankingtr.php", "Exceptional Transaction" => "exceptionaltransaction.php", "Log Report" => "exceptionaltransactionlog.php", "Back Dated Report" => "exptransbackdate.php", "FD Settings" => "fdsettings.php", "Rate Master" => "fdratemaster.php", "Prematured" => "fdpremat.php", "RD Settings" => "rdsettings.php", "RD Prematured" => "rdsettingspremat.php", "Pigmi Settings" => "pigmisettings.php", "Commission Settings" => "commissionsetting.php", "Loan on FD" => "ldsettings.php", "Security Deposit" => "sdsettings.php", "Change FD Rates" => "changefdrates.php", "Change LD Sanction Amount" => "changeldsanamt.php", "FD Print Lock Settings" => "fdprintset.php", "Deposit Int. Calc." => "depintcalc.php", "Ledger Locking" => "ledgerlock.php", "Deposits" => "misDepConsolidation.php", "Loan" => "misLoanConsolidation.php", "Investments" => "misInvestConsolidation.php", "Cash Balance" => "misCashBalConsolidation.php", "Bank Balance" => "misBankBalConsolidation.php", "Balance Sheet" => "misBalSheetConsolidation.php", "Profit & Loss" => "misProfitLossConsolidation.php", "New A/C Opened" => "misNewACOpenedConsolidation.php", "Interest Recovered" => "misInterestRecoveredConsolidation.php", "Daily Report" => "misDailyReportConsolidation.php"
);

$thirdOverrides = array(
    "Recurring Deposit" => array("RD Settings" => "rdsettings.php", "RD Prematured" => "rdsettingspremat.php"),
    "Fixed Deposit" => array("FD Settings" => "fdsettings.php", "Rate Master" => "fdratemaster.php", "Prematured" => "fdpremat.php"),
    "Pigmy" => array("Pigmi Settings" => "pigmisettings.php", "Commission Settings" => "commissionsetting.php"),
);

// --- Link Helpers ---
function slugify($str) {
    $s = strtolower(trim($str));
    $s = preg_replace('/[^a-z0-9]+/i', '-', $s);
    return trim($s, '-');
}

function baseForTab($tab) {
    $map = array(
        "Masters" => "/masters/", "Transactions" => "/transactions/", "Reports" => "/reports/",
        "Letters" => "/letters/", "Utilities" => "/utilities/", "Deposits" => "/deposits/",
        "Loan" => "/loan/", "General Accounting" => "/general-accounting/", "Others" => "/others/",
        "Exceptional Report" => "/exceptional-report/", "Settings" => "/settings/",
        "Consolidation" => "/consolidation/", "Regionwise" => "/regionwise/"
    );
    return isset($map[$tab]) ? $map[$tab] : "/";
}

function linkForItem($tab, $item) {
    global $linkOverrides;
    if (isset($linkOverrides[$item])) return $linkOverrides[$item];
    return baseForTab($tab) . slugify($item) . ".php";
}

function linkForThird($tab, $parentItem, $subItem) {
    global $thirdOverrides;
    if (isset($thirdOverrides[$parentItem][$subItem])) return $thirdOverrides[$parentItem][$subItem];
    return baseForTab($tab) . slugify($parentItem) . "/" . slugify($subItem) . ".php";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mega Menu - Flyout Over Box</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        /* ================================================================= */
        /* === YOUR REQUESTED CSS STYLES FOR HIGHLIGHTING === */
        /* ================================================================= */
        
        /* Highlight items in the THIRD-LEVEL flyout menu */
        /* This targets the <a> tags inside the .sub-submenu box that have the class 'highlight-3rd-item' */
        .highlight-3rd-item {
            /* Set the background to light blue */
            background-color: #add8e6 !important; 
            /* Set the text color to white */
            color: #ffffff !important; 
            
            /* Ensure the highlight link looks contained */
            padding: 4px 6px !important; 
            border-radius: 4px; 
        }

        /* Override the hover state for highlighted items to maintain the look */
        .highlight-3rd-item:hover {
            /* Slightly darker blue on hover for feedback, keeping the text white */
            background-color: #87ceeb !important; /* Sky Blue */
            color: #ffffff !important; 
        }
        
        /* Ensure the default styles for other third-level links are maintained */
        .sub-submenu a {
             /* Existing styles for 3rd level links */
            position: static; 
            display: block;
            padding: 4px 6px;
            color: #666;
            text-decoration: none;
            border-radius: 4px;
            /* Reset inline styles to allow CSS to take over for non-highlighted items */
            background: transparent !important; 
        }
        
        /* ================================================================= */
        /* === EXISTING CSS (Unmodified, but context is important) === */
        /* ================================================================= */
        
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f2f5;
            /* CRUCIAL FIX: Ensure there is no scrolling caused by the absolute menu */
            overflow-x: hidden; 
        }

        /* Main dropdown container */
        .mega-dropdown {
            position: absolute;
            width: 1000px;
            height: 500px; 
            left: 0;
            top: 100%;
            background: #ffffff;
            border: 1px solid #ddd;
            /* FIX: Reset overflow to default hidden/auto to prevent scrollbar */
            overflow: hidden; 
            z-index: 1000;
            display: none; 
            flex-direction: row; 
        }

        .mega-dropdown.show {
            display: flex;
        }

        /* Left panel with categories */
        .mega-left {
            width: 250px;
            background: #f8f9fc;
            border-right: 1px solid #ddd;
            flex-shrink: 0;
            overflow-y: auto;
        }
        
        /* Right panel for submenu items */
        .mega-right {
            flex: 1; 
            padding: 20px;
            overflow-y: auto;
            /* FIX: Hide inner horizontal overflow that might happen on small screens */
            overflow-x: hidden; 
        }

        /* Styles for the individual menu item container (2nd level) */
        .submenu-item {
            padding: 4px 0;
            font-size: 14px;
            list-style: none; 
        }
        
        /* Styles for the 2nd level links */
        .submenu-item a {
            color: #555;
            text-decoration: none;
            transition: color 0.2s ease, background-color 0.2s ease;
            display: block; 
            padding: 2px 0;
            position: relative;
            background-color: transparent; 
        }
        
        .submenu-item a:hover {
            color: #FF2D55;
            background-color: transparent;
        }
        
        /* Third-level menu flyout container (Crucial for positioning) */
        .has-sub-submenu {
            position: relative;
            display: block;
        }

        .sub-submenu {
            position: fixed; 
            top: 0;
            left: 0;
            
            background: #fff;
            border: 1px solid #ddd;
            width: 220px;
            padding: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            display: none;
            z-index: 9999; 
        }

        .sub-submenu-active {
            display: block;
        }
        
        /* Styles for the arrow on the link */
        .has-sub-submenu .sub-submenu-arrow {
            position: absolute;
            right: 10px; 
            top: 50%;
            transform: translateY(-50%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .has-sub-submenu:hover .sub-submenu-arrow {
            opacity: 1;
        }
        
        /* Styles for links inside the flyout */
        .sub-submenu a:hover {
            color: #000;
            background: #f2f2f2;
        }

        /* ... general styling ... */
        .nav-link {
            display: inline-block;
            padding: 6px 12px;
            color: #ffffff !important;
            transition: all 0.2s ease;
        }

        .nav-item:hover .nav-link {
            background-color: #fff !important;
            color: #000 !important;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        }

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

        .navbar-brand img{
            margin-bottom: 50px;
            margin-left: 150px;
        }
        /* CSS for the Hover Arrow Rotation */
        .nav-item:hover .nav-link i.fa-chevron-down {
            transform: rotate(180deg) !important; 
            transition: transform 0.2s ease;
        }

        /* Ensure the initial state is a downward arrow */
        .nav-link i.fa-chevron-down {
            transition: transform 0.2s ease;
            transform: rotate(0deg); 
        }

        /* Category Item Styles */
        .category-item {
            color: #495057; 
            transition: color 0.15s ease-in-out; 
            cursor: pointer; 
        }

        /* Hide the Right Arrow by default */
        .category-item .fa-solid.fa-chevron-right {
            visibility: hidden; 
            transition: color 0.15s ease-in-out; 
        }

        /* Hover Styles: Text Color and Arrow Visibility/Color */
        .category-item:hover {
            color: #000000; 
        }

        /* Hover Styles: Show the Arrow and make it Gray */
        .category-item:hover .fa-solid.fa-chevron-right {
            visibility: visible; 
            color: #6c757d; 
        }


        /* Sets the static background and text color */
.highlight-3rd-item {
    background-color: #add8e6 !important; /* Light Blue */
    color: #ffffff !important; 
    padding: 4px 6px !important; 
    border-radius: 4px; 
}

/* Overrides the default hover state to keep it static (non-hoverable) */
.highlight-3rd-item:hover {
    background-color: #add8e6 !important; /* Keep the same light blue */
    color: #ffffff !important; 
    cursor: default !important; /* Removes the clickable pointer on hover */
}

/* Centers the text for the highlighted items */
.sub-submenu-center {
    text-align: center !important;
}


    </style>
    </head>

<body>
    <div class="container-fluid p-0">
        <div class="d-flex" style="height:50px; font-size:12px;">
            <div style="background:#212121; width:29%;"></div>
            <div class="d-flex justify-content-between align-items-center px-4 text-white fw-bold" style="background:#000; width:100%;">
                <div>ERP Version 1.25.4</div>
                <div class="d-flex gap-3 align-items-center" style="margin-right: 20%;">
                    <span>ACCOUNTS</span>
                    <span>19-AUG-2025</span>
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
            <a class="navbar-brand me-4" href="#">
                <img src="lok.png" height="50px" width="120px"  alt="Logo">
            </a>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0" style="position:relative; z-index:1050; margin-left:6.5%;">
                    <?php foreach ($menuTabs as $tab) : ?>
                        <li class="nav-item position-relative nav-link-custom-li d-flex align-items-center" style="height: 56px; cursor: pointer;">
                            <a class="nav-link fw-bold px-3 cat-item" href="#"><?= $tab ?> <i class="fa-solid fa-chevron-down small"></i></a>
                            <?php if (isset($categoryMap[$tab]) || isset($subMenuMap[$tab])) :  ?>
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
                                        <?php
                                        $categoriesToDisplay = isset($categoryMap[$tab]) ? $categoryMap[$tab] : array_keys($subMenuMap[$tab]);
                                        foreach ($categoriesToDisplay as $index => $cat) :
                                        ?>
                                            <div id="cat-<?= slugify($tab) ?>-<?= slugify($cat) ?>" class="submenu row <?= $index === 0 ? '' : 'd-none' ?>">
                                                <h6 class="text-muted fw-bold col-12"><?= $cat ?></h6>
                                                
                                                <?php 
                                                if (isset($subMenuMap[$tab][$cat]) && is_array($subMenuMap[$tab][$cat])) {
                                                    $itemCount = count($subMenuMap[$tab][$cat]);
                                                    $itemsPerCol = ceil($itemCount / 3); 
                                                    $itemCounter = 0; 
                                                    
                                                    foreach ($subMenuMap[$tab][$cat] as $item) {
                                                        // This item is a 2nd level link (e.g., 'Lockers')
                                                        $hasSubMenuClass = isset($subSubMenuMap[$item]) ? 'has-sub-submenu' : '';
                                                        
                                                        // NOTE: We do NOT apply the highlight class here for the Locker's Masters/Transactions.
                                                        // Those are 3rd level items. We only apply if we wanted to highlight 'Locker'.
                                                        $subHighlightClass = ''; 

                                                        echo '<div class="col-md-4 col-sm-6 submenu-item ' . $hasSubMenuClass . '">';
                                                        echo '      <a href="' . htmlspecialchars(linkForItem($tab, $item)) . '" class="' . $subHighlightClass . '">';
                                                        echo '          ' . $item;
                                                        echo '      </a>';
                                                        
                                                        if (isset($subSubMenuMap[$item])) {
                                                            echo '      <span class="sub-submenu-arrow"><i class="fa-solid fa-chevron-right small text-muted"></i></span>';
                                                            echo '      <div class="sub-submenu">';
                                                            // *** START OF CRITICAL CORRECTION ***
                                                            foreach ($subSubMenuMap[$item] as $subItem) {
                                                                // Check if this 3rd level item should be highlighted
                                                                $thirdHighlightClass = '';
                                                                if ($item === 'Lockers' && ($subItem === 'Masters' || $subItem === 'Transactions')) {
                                                                    $thirdHighlightClass = 'highlight-3rd-item';
                                                                }
                                                                
                                                                echo '          <a href="' . htmlspecialchars(linkForThird($tab, $item, $subItem)) . '" class="text-decoration-none ' . $thirdHighlightClass . '" style="color:#888888; background: transparent;" onmouseover="this.style.color=\'#FF2D55\';" onmouseout="this.style.color=\'#888888\';">';
                                                                echo '              ' . $subItem;
                                                                echo '          </a>';
                                                            }
                                                            // *** END OF CRITICAL CORRECTION ***
                                                            echo '      </div>';
                                                        }
                                                        echo '</div>';
                                                        
                                                        $itemCounter++;
                                                    }
                                                } else {
                                                    echo '<span class="text-danger">No submenu available for ' . $cat . '</span>';
                                                }
                                                ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <form class="d-flex align-items-center rounded overflow-hidden ms-auto" style="background:#404040; height:40px; max-width:550px; width:100%; margin-right:20%;">
                    <span class="px-3 text-secondary d-flex align-items-center"><i class="fa fa-search"></i></span>
                    <input type="text" class="form-control border-0 bg-transparent text-white" placeholder="Search for Products">
                    <span class="px-3 text-secondary d-flex align-items-center" style="cursor: pointer;"><i class="fa fa-microphone"></i></span>
                </form>
            </div>
        </div>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Variable to hold the currently active flyout box
            let activeSubSubMenu = null;
            const subMenuWidth = 220; // Must match CSS width

            // 1. Function to position the flyout menu based on the hovered link
            function positionSubSubMenu(parentLink, subMenu) {
                const rect = parentLink.getBoundingClientRect();
                const viewportWidth = window.innerWidth;
                
                // Determine flyout direction (Flip to left if too close to right edge)
                // We use 50px buffer from the viewport edge
                let opensRight = (rect.right + subMenuWidth + 50) < viewportWidth;
                
                if (opensRight) {
                    // Position right
                    subMenu.style.left = (rect.right + 2) + 'px';
                    subMenu.style.right = 'auto';
                } else {
                    // Position left (Flip)
                    subMenu.style.right = (viewportWidth - rect.left + 2) + 'px';
                    subMenu.style.left = 'auto';
                }
                
                // Position vertically (align top edge of flyout with link)
                subMenu.style.top = (rect.top - 5) + 'px'; 
                
                // Show the menu
                subMenu.classList.add('sub-submenu-active');
                activeSubSubMenu = subMenu;
            }

            // 3. Attach event listeners for the third-level flyouts
            document.querySelectorAll('.has-sub-submenu').forEach(parentItem => {
                const link = parentItem.querySelector('a');
                const subMenu = parentItem.querySelector('.sub-submenu');

                if (link && subMenu) {
                    // Show flyout on hover
                    link.addEventListener('mouseenter', function() {
                        // Hide any currently active flyout
                        if (activeSubSubMenu && activeSubSubMenu !== subMenu) {
                            activeSubSubMenu.classList.remove('sub-submenu-active');
                        }
                        positionSubSubMenu(link, subMenu);
                    });

                    // Handle mouse leaving the whole container (link + flyout)
                    parentItem.addEventListener('mouseleave', function() {
                        setTimeout(() => {
                            if (!parentItem.matches(':hover') && !subMenu.matches(':hover')) {
                                subMenu.classList.remove('sub-submenu-active');
                                if (activeSubSubMenu === subMenu) {
                                    activeSubSubMenu = null;
                                }
                            }
                        }, 50); // Small delay to allow transition between elements
                    });
                    
                    // Keep menu open if mouse moves into the flyout box itself
                    subMenu.addEventListener('mouseenter', function() {
                        subMenu.classList.add('sub-submenu-active');
                        activeSubSubMenu = subMenu;
                    });
                    subMenu.addEventListener('mouseleave', function() {
                        subMenu.classList.remove('sub-submenu-active');
                        if (activeSubSubMenu === subMenu) {
                            activeSubSubMenu = null;
                        }
                    });
                }
            });

            // 4. Script to handle switching content inside the mega menu (no change)
            document.querySelectorAll('.category-item').forEach(cat => {
                cat.addEventListener('mouseenter', function() {
                    // Also hide any floating sub-submenu when switching categories
                    if (activeSubSubMenu) {
                        activeSubSubMenu.classList.remove('sub-submenu-active');
                        activeSubSubMenu = null;
                    }
                    
                    const megaRight = this.closest('.mega-dropdown').querySelector('.mega-right');
                    
                    // Logic to switch content... (Assuming this part works)
                    megaRight.querySelectorAll('.submenu').forEach(sub => sub.classList.add('d-none'));
                    const targetId = this.getAttribute('data-target');
                    const targetSubmenu = document.getElementById(targetId);
                    if (targetSubmenu) {
                        targetSubmenu.classList.remove('d-none');
                    }
                    
                    // Update active category
                    this.parentElement.querySelectorAll('.category-item').forEach(c => c.classList.remove('active'));
                    this.classList.add('active');
                });
            });

            // 5. Script to handle showing/hiding the main mega dropdown
            document.querySelectorAll('.nav-item').forEach(navItem => {
                const navLink = navItem.querySelector('.nav-link');
                const megaDropdown = navItem.querySelector('.mega-dropdown');

                if (navLink && megaDropdown) {
                    navLink.addEventListener('mouseenter', function() {
                        // Hide all other mega dropdowns
                        document.querySelectorAll('.mega-dropdown.show').forEach(dropdown => {
                            if (dropdown !== megaDropdown) {
                                dropdown.classList.remove('show');
                            }
                        });
                        // Show current one
                        megaDropdown.classList.add('show');
                    });

                    navItem.addEventListener('mouseleave', function() {
                        setTimeout(() => {
                            if (!navItem.matches(':hover')) {
                                megaDropdown.classList.remove('show');
                                // Also hide any active third-level flyout when the main menu closes
                                if (activeSubSubMenu) {
                                    activeSubSubMenu.classList.remove('sub-submenu-active');
                                    activeSubSubMenu = null;
                                }
                            }
                        }, 100); 
                    });
                }
            });

        });
    </script>
</body>
</html>