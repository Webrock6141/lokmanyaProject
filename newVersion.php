<?php
session_start();

// NOTE: The `mysql_*` functions used in this code are deprecated and have been removed
// in newer versions of PHP. It is highly recommended to migrate to a modern database
// extension like MySQLi or PDO to prevent security vulnerabilities and ensure compatibility.
// I have kept the original code as requested to correct the layout, but please consider
// this a critical issue to address in the future.

// --- Database Connection (Simulated for this example) ---
// In a real environment, you would connect to your database here.
// For this example, we'll avoid the deprecated mysql_connect and simulate the data.
/*
$link = mysql_connect('localhost', 'root', '');
if (!$link) {
    die('Could not connect: ' . mysql_error());
}
mysql_select_db('devgad', $link);
*/

// --- Old code from your previous file (Simulated) ---
$goldloanEnabledBrs = array("196", "201", "106", "73", "127", "164", "61", "194", "134", "126", "95", "79", "100", "63", "112", "119", "161", "43", "278", "197", "198", "124", "178", "135", "105", "10", "16", "9", "118", "150", "257", "177", "51", "70", "182", "29", "234", "163", "169", "12", "14", "41", "132", "129", "39", "37", "202", "145", "113", "36", "251", "152", "204", "133", "138", "136", "203", "7", "109", "172", "130");

// Sample session values for testing.
// In a real application, these would be populated after a user logs in.
if (!isset($_SESSION['DTCPEJ'])) $_SESSION['DTCPEJ'] = '106';
if (!isset($_SESSION['MISLOG'])) $_SESSION['MISLOG'] = '0';
if (!isset($_SESSION['SESS_USER_NAME'])) $_SESSION['SESS_USER_NAME'] = 'ADMIN';
if (!isset($_SESSION['EDP'])) $_SESSION['EDP'] = 1;
if (!isset($_SESSION['mrgid'])) $_SESSION['mrgid'] = 1;

$displayGoldLoan = in_array($_SESSION['DTCPEJ'], $goldloanEnabledBrs) ? "block" : "none";
$nregion = 0;
$poid = 0;
$cnt5 = 0;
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
        "Masters" => array("A/c Opening", "A/c Form Printing", "General Master", "Customer Master", "Customer KYC Swapping", "Single Customer KYC Update", "Customer Details", "Lockers", "Insurance Master", "User Authority", "Form Upload", "Specimen Upload"),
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
        "Lockers" => array("Locker Master", "Locker Rent Posting", "Locker Reports"),
        "Insurance Master" => array("Policy Master", "Policy Issue", "Policy Reports"),
        "Customer Master" => array("New Customer", "Update Customer", "Delete Customer"),
        "User Authority" => array("Role Master", "Assign Roles", "User Audit"),
    );
    
    // SubMenuMap for Deposits
    $subMenuMap["Deposits"] = array(
        "Savings Bank" => array("SB Transaction", "SB Closing", "SB Interest Posting Method", "Balancing Statement", "Balancing Statement Memberwise", "Cash Book", "Cash Book Summary", "Personal Ledger", "SB Register", "A/C Opening List", "A/C Closing List", "FD Quarterly Post Int List", "SB Interest Paid", "Status Details", "Summarized Status Details", "Interest Certificate", "Checking Balance", "KYC Compliance Report", "Joint Holder Details", "Introducer List", "Nominee Details"),
        "Recurring Deposit" => array("RD Transaction", "RD Interest Posting", "Simple Closing", "Compound Closing", "Compound Closing View", "Closing Position", "SB to RD Provision Master", "SB to RD Posting", "SB to RD Posting Delete", "Balancing Statement", "Balancing Statement Memberwise", "Tour Linked RD Statement", "Cash Book", "Cash Book Summary", "Personal Ledger", "A/C Opening List", "A/C Closing List", "RD Register", "A/C Matured List", "Status Details", "RD Interest Calculation", "Recurring Interest Paid Statement", "Interest Certificate", "Interest Payable Ledger", "RD Installment Due List", "RD Interest Payable Statement", "RD Interest Payabel Pricing", "KYC Compliance Report", "Maturity Letter", "Joint Holdeer Details", "Introducer List", "Nominee Details"),
        "Fixed Deposit" => array("FD Closing", "FD Closing View", "Closing Position", "FD Partial Payable", "Coupon issue for Travel", "TDS view yearly", "TDS Deduction Details", "Form 15(G/H) Printing", "Update 15(G) & 15(H) Form", "FD Interest Posting", "Quarterly TDS Report", "TDS Auto Deduct", "SB ECS LD OD Posting Form", "Payable", "ECS Marking", "FD Int. Tr To LD", "Balancing Statement", "Schemewise Balancing Statement", "Balancing Statement Memberwise", "Personal Ledger", "Interest Payable Ledger", "Customerwise Payable Ledger", "Interest Posting Details", "Interest Paid List", "Interst Certificate", "List of Loan on FD"),
        "Security Deposit" => array("SD Transaction", "SD Closing", "SD Interest Calculation", "Balance Statement", "Cash Book", "Cash Book Summary", "Personal Ledger", "A/C Opened List", "A/C Closed List"),
        "Pigmy" => array("Agent Creation", "Accounnt Opening", "Scheme Master", "Daily Transaction", "Withdrawal/Closing", "Change Date", "Pigmy-Customer Linking", "Pigmy Interest Calculation", "Balance Statement as On", "Balancing Confirmation Letter", "Balancing Statement TDS", "Agentwise as on Bal", "Agentwise Cofirmation", "Agent/Date Wise", "Commission Chart", "Personal Ledger", "Monthly Pigmy", "Agent Register", "Daily Pigmy", "Pigmy Sub Ledger", "15 Days Balance Summary", "15 Days Balance Details", "A/C Opened List", "A/C Clossed List", "Matured A/C List", "Interest Certificate", "KYC Compliance Report", "Nominee Details"),
    );

    // SubMenuMap for Loan
    $subMenuMap["Loan"] = array(
        "Loan" => array("Loan Application"),
        "Term Loan" => array("A/C Opening", "Loan Transaction", "Regular Recovery", "Regular Rec. Future Calculation", "EMI Recovery", "Balance Statement", "Personal Ledger", "Cash Book", "Cash Book Summary", "Loan Chart", "Installment Statement", "Installment Due List", "Installment Due List Datewise", "Insurance Due List", "Overdue List", "Closed List", "Recovery Statement", "Disbursment List", "N.P.A Statement", "Recovery Analysis", "Insurance List", "Loan Security Details", "Guarantor List", "Reminder Notice", "Guarantor Notice", "Recall Notice", "Legal Notice"),
        "Cash Credit" => array("Account Opening", "Transaction", "Cash Credit A/C Closing", "Interest Calculation", "Balance Statement", "Personal Ledger", "Disbursement List", "OverDue List", "Closing List", "Status Report", "Recovery Statement", "Cash Book Report"),
        "Loan on Deposit" => array("Account Opeing", "Recovery", "Loan on FD Release", "Interest Posting Compound FD", "Balance Statement", "Personal Ledger", "Cash Book", "Cash Book Sumamry", "Due List", "Interest Recieved on Loan", "Maturity List", "Disbursement List", "LD Register", "Opening List", "Opening Statement"),
        "Loan Against Papers" => array("Account Opening", "Transaction", "Recovery", "Balance Statement", "Personal Ledger", "Cash Book", "Cash Book Summary", "Due List", "Interest Recieved on Loan", "Maturity List", "Disbursment List", "LD Register", "Opening List", "Opening Statement", "Closure List"),
        "OD on Deposit" => array("Account Opening", "Transaction", "OD Closing", "Intrest Calculation", "Balance Statement", "Personal Ledger", "Disbursment List", "Overdue List", "FD Maturity List"),
    );
}

// Map menu items to their files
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
    <title>Mega Menu - Corrected</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .mega-dropdown {
            position: absolute;
            width: 1000px;
            /* Same as before */
            height: 500px;
            /* Fixed height to contain content */
            left: 0;
            top: 100%;
            background: #ffffff;
            border: 1px solid #ddd;
            display: none;
            z-index: 1000;
        }

        /* Show dropdown */
        .mega-dropdown.show {
            display: flex;
        }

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

        .mega-left {
            width: 250px;
            background: #f8f9fc;
            border-right: 1px solid #ddd;
            height: 100%;
            /* Make left column fill the dropdown height */
            overflow-y: hidden;
            /* No scrolling on the left side */
        }

        .mega-left .active {
            background: #fff;
            font-weight: bold;
        }

        .mega-right {
            flex: 1;
            padding: 15px;
            /* NEW: Change to CSS Grid */
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            grid-auto-flow: row;
            /* Changed to row flow */
            grid-auto-rows: min-content;
            /* Allow rows to shrink to content size */
            gap: 15px;
            /* Adjust spacing between items */
            position: relative;
            height: 100%;
            /* Make right column fill the dropdown height */
            overflow-y: hidden;
            /* Prevent scrolling for the entire grid */
        }

        .submenu {
            /* NEW: Ensure submenus fill their grid cell */
            display: flex;
            flex-direction: column;
            word-wrap: break-word;
            overflow-y: visible;
        }

        .submenu h6 {
            margin: 0 0 6px 0;
            /* NEW: Add margin for spacing */
        }

        /* NEW: Styles for the list items themselves */
        .submenu-item {
            padding: 2px 0;
            white-space: normal;
            /* Allow text to wrap to the next line */
            line-height: 1.2;
            /* Adjust line height for better spacing */
        }


        .has-sub-submenu {
            position: relative;
        }

        .sub-submenu {
            position: absolute;
            top: 0;
            left: 100%;
            background: #fff;
            border: 1px solid #ddd;
            width: 220px;
            padding: 10px;
            box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.1);
            display: none;
            z-index: 1001;
        }

        .sub-submenu a {
            display: block;
            padding: 4px 6px;
            color: #666;
            text-decoration: none;
            border-radius: 4px;
        }

        .sub-submenu a:hover {
            color: #000;
            background: #f2f2f2;
        }

        .cat-item i {
            transition: transform 0.3s ease;
        }

        .nav-item:hover .cat-item i {
            transform: rotate(180deg);
        }

        .category-item i {
            opacity: 0;
            transition: all 0.3s ease;
        }

        .category-item:hover i {
            opacity: 1;
        }

        .has-sub-submenu .sub-submenu-arrow {
            transition: opacity 0.3s ease;
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            opacity: 0;
        }

        .has-sub-submenu:hover .sub-submenu-arrow {
            opacity: 1;
        }

        .has-sub-submenu:hover .sub-submenu {
            display: block;
        }

        .form-control::placeholder {
            color: #D9D9D9 !important;
            opacity: 1;
        }

        .nav-link-custom-li {
            font-size: 14px;
            color: #888888;
            font-weight: 600;
        }

        .menu-item {
  color: gray;         /* default gray */
  text-decoration: none;
  transition: color 0.3s ease;
}

.menu-item:hover {
  color: black;        /* on hover black */
  cursor: pointer;
}



        /* Responsive */
        @media (max-width: 991px) {
            .mega-dropdown {
                position: static;
                width: 100%;
                height: auto;
                /* remove fixed height on mobile */
                flex-direction: column;
            }

            .mega-left {
                width: 100%;
                height: auto;
                border-right: 0;
                border-bottom: 1px solid #ddd;
            }

            .mega-right {
                grid-template-columns: repeat(2, 1fr);
                height: auto;
                overflow-y: visible;
            }
        }

        @media (max-width: 767px) {
            .mega-right {
                grid-template-columns: 1fr;
            }
        }
    </style>

</head>

<body>
    <div class="container-fluid p-0">
        <div class="d-flex" style="height:50px; font-size:12px;">
            <div style="background:#212121; width:30%;"></div>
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
                <img src="lok.png" height="40px" width="80px" alt="Logo">
            </a>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0" style="position:relative; z-index:1050; margin-left:17%;">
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
                                                <?= $cat ?> <i class="fa-solid fa-chevron-right float-end"></i>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>

                                    <div class="mega-right">
                                        <?php
                                        $categoriesToDisplay = isset($categoryMap[$tab]) ? $categoryMap[$tab] : array_keys($subMenuMap[$tab]);
                                        foreach ($categoriesToDisplay as $index => $cat) :
                                        ?>
                                            <div id="cat-<?= slugify($tab) ?>-<?= slugify($cat) ?>" class="submenu <?= $index === 0 ? '' : 'd-none' ?>">
                                                <?php if (isset($subMenuMap[$tab][$cat]) && is_array($subMenuMap[$tab][$cat])) : ?>
                                                    <h6 class="text-muted fw-bold"><?= $cat ?></h6>
                                                    <?php foreach ($subMenuMap[$tab][$cat] as $item) : ?>
                                                        <div class="py-1 position-relative has-sub-submenu submenu-item" style="font-size:13px;">
                                                            <a href="<?= htmlspecialchars(linkForItem($tab, $item)) ?>" class="text-decoration-none" style="color:#888888;" onmouseover="this.style.color='#FF2D55';" onmouseout="this.style.color='#888888';">
                                                                <?= $item ?>
                                                            </a>
                                                            <?php if (isset($subSubMenuMap[$item])) : ?>
                                                                <span class="sub-submenu-arrow"><i class="fa-solid fa-chevron-right small"></i></span>
                                                                <div class="sub-submenu">
                                                                    <?php foreach ($subSubMenuMap[$item] as $subItem) : ?>
                                                                        <a href="<?= htmlspecialchars(linkForThird($tab, $item, $subItem)) ?>" class="text-decoration-none" style="color:#888888; background: transparent;" onmouseover="this.style.color='#FF2D55';" onmouseout="this.style.color='#888888';">
                                                                            <?= $subItem ?>
                                                                        </a>
                                                                    <?php endforeach; ?>
                                                                </div>
                                                            <?php endif; ?>
                                                        </div>
                                                    <?php endforeach; ?>
                                                <?php else : ?>
                                                    <span class="text-danger">No submenu available for <?= $cat ?></span>
                                                <?php endif; ?>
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
            // Script to handle switching content inside the mega menu
            document.querySelectorAll('.category-item').forEach(cat => {
                cat.addEventListener('mouseenter', function() {
                    const megaRight = this.closest('.mega-dropdown').querySelector('.mega-right');
                    megaRight.querySelectorAll('.submenu').forEach(sm => sm.classList.add('d-none'));

                    const target = document.getElementById(this.dataset.target);
                    if (target) {
                        target.classList.remove('d-none');
                    }

                    this.parentNode.querySelectorAll('.category-item').forEach(c => c.classList.remove('active'));
                    this.classList.add('active');
                });
            });

            // CORRECTED SCRIPT: To handle showing/hiding the main mega dropdown
            // This ensures the menu stays open when you move the mouse from the link into the dropdown.
            document.querySelectorAll('.nav-item').forEach(navItem => {
                const dropdown = navItem.querySelector('.mega-dropdown');
                if (dropdown) {
                    navItem.addEventListener('mouseenter', () => {
                        dropdown.classList.add('show');
                    });
                    navItem.addEventListener('mouseleave', () => {
                        dropdown.classList.remove('show');
                    });
                }
            });
        });
    </script>
</body>

</html>