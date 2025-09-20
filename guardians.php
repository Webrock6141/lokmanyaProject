<?php
session_start();

// Initialize form data in session if it doesn't exist
if (!isset($_SESSION['guardianData'])) {
    $_SESSION['guardianData'] = array(
        'customerId' => '',
        'guardianName' => '',
        'guardianAddress' => '',
        'guardianGender' => '',
        'relationship' => '',
    );
}

$message = '';
$errors = array();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if the cancel button was clicked
    if (isset($_POST['action']) && $_POST['action'] === 'cancel') {
        // Reset the form data in the session
        $_SESSION['guardianData'] = array(
            'customerId' => '',
            'guardianName' => '',
            'guardianAddress' => '',
            'guardianGender' => '',
            'relationship' => '',
        );
        $message = 'Form has been reset.';
    } else {
        // Populate form data from POST request
        $_SESSION['guardianData'] = array(
            'customerId' => isset($_POST['customerId']) ? $_POST['customerId'] : '',
            'guardianName' => isset($_POST['guardianName']) ? $_POST['guardianName'] : '',
            'guardianAddress' => isset($_POST['guardianAddress']) ? $_POST['guardianAddress'] : '',
            'guardianGender' => isset($_POST['guardianGender']) ? $_POST['guardianGender'] : '',
            'relationship' => isset($_POST['relationship']) ? $_POST['relationship'] : '',
        );

        // Validate required fields
        $requiredFields = array('customerId', 'guardianName', 'guardianAddress', 'guardianGender', 'relationship');
        foreach ($requiredFields as $field) {
            $trimmedValue = trim($_SESSION['guardianData'][$field]);
            if (empty($trimmedValue)) {
                $formattedField = ucwords(preg_replace('/([A-Z])/', ' $1', $field));
                $errors[] = "$formattedField is required.";
            }
        }

        if (!empty($errors)) {
            $message = 'Please fill in the required fields:<br>' . implode('<br>', $errors);
        } else {
            if (isset($_POST['action']) && $_POST['action'] === 'save') {
                $message = 'Form saved successfully!';
            } elseif (isset($_POST['action']) && $_POST['action'] === 'next') {
                $message = 'Proceeding to the next step...';
            }
        }
    }
}

// Get the current data from session to pre-populate the form
$formData = $_SESSION['guardianData'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guardian Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f3f4f6;
            font-family: 'Inter', sans-serif;
            padding: 0;
            margin: 0;
        }
        .form-container {
            width: 100%;
            padding: 24px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            background-color: white;
            margin-top: 2rem;
            margin-bottom: 2rem;
            border: 1px solid black;
        }
        .form-header {
            font-size: 1rem;
            font-weight: 600;
            color: #1e3a8a;
            border-bottom: 2px solid black;
            padding-bottom: 8px;
            margin-bottom: 1.5rem;
        }
        .form-group label {
            text-align: right;
            padding-top: 8px;
            font-size: 0.875rem;
            font-weight: 600;
        }
        
        /* Tab styles */
        .tabborsel {
            background-color: #313131;
            color: #fff;
            font-weight: bold;
        }

        /* General tab styles */
        .tabbor,
        .tabbordisable,
        .tabborsel {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
            border-radius: 0;
            cursor: pointer;
        }

        /* Styles for disabled tabs */
        .tabbordisable {
            background-color: #f1f1f1;
            color: #777;
            cursor: not-allowed;
        }

        /* Styles for links inside the tabs */
        .tabbor a,
        .tabbordisable a,
        .tabborsel a {
            text-decoration: none;
            color: inherit;
            display: block;
        }

        /* Hover effect for tabs */
        .tabbor:hover,
        .tabbordisable:hover {
            background-color: #e2e2e2;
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
            border-radius: 0;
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

        .form-control,
        .form-select {
            border-color: #000000 !important;
            border-radius: 0 !important;
        }

        /* Optional: Add a subtle focus effect */
        .form-control:focus,
        .form-select:focus {
            box-shadow: 0 0 0 0.25rem rgba(0, 0, 0, 0.25) !important;
        }
    </style>
</head>
<body>
    <?php include('header.php'); ?>

    <div align="center" style="border:0px solid;border-bottom:none;width:98%; margin-top:40px; margin-left: auto; margin-right: auto;">
        <table id="actab" width="100%" border="0">
            <tr>
                <td class="tabbor" id="tab1" onclick="selectTab(this)">
                    <a href="accopeningfd.php">A/c Holder's Information</a>
                </td>
                <td class="tabbor" id="tab2" onclick="selectTab(this)">
                    <a href="nominee.php">Nominee Details</a>
                </td>
                <td class="tabbor" id="tab3" onclick="selectTab(this)">
                    <a href="jointholder.php">Joint Holder's Details</a>
                </td>
                <td class="tabbor" id="tab4" onclick="selectTab(this)">
                    <a href="introduceby.php">Introduced By</a>
                </td>
                <td class="tabbor" id="tab5" onclick="selectTab(this)">
                    <a href="guardians.php">Guardian's Details</a>
                </td>
                <td class="tabbor" id="tab7" onclick="selectTab(this)">
                    <a href="#" style="text-decoration: none;">Operator Details</a>
                </td>
            </tr>
        </table>
    </div>

    <script>
        function selectTab(clickedTab) {
            var tabs = document.getElementById("actab").getElementsByTagName("td");
            for (var i = 0; i < tabs.length; i++) {
                tabs[i].className = "tabbor";
            }
            clickedTab.className = "tabborsel";
        }

        document.addEventListener('DOMContentLoaded', function() {
            var initialTab = document.getElementById("tab5");
            if (initialTab) {
                selectTab(initialTab);
            }
        });
    </script>
    
    <div class="container-fluid pt-4">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="form-container">
                    <h2 class="form-header">Guardian Details</h2>
                    
                    <?php if ($message) : ?>
                        <div class="alert <?php echo empty($errors) ? 'alert-success' : 'alert-danger'; ?> alert-dismissible fade show" role="alert">
                            <?php echo $message; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="guardian_details.php" class="g-3">
                        <div class="row mb-3 align-items-center">
                            <div class="col-md-2 text-md-end">
                                <label for="customerId" class="col-form-label-sm fw-bold">Customer ID</label>
                            </div>
                            <div class="col-md-5" style="width: 300px;">
                                <input type="text" id="customerId" name="customerId" class="form-control form-control-sm" value="<?php echo htmlspecialchars($formData['customerId']); ?>">
                            </div>
                            <div class="col-md-5">
                                <button type="button" class="btn btn-sm btn-primary w-70 fw-bold" style="background-color: #313131; border: none; border-radius: 0; margin-left: 20rem;">
                                    Photo / Signature
                                </button>
                            </div>
                        </div>

                        <div class="row mb-3 align-items-center">
                            <div class="col-md-2 text-md-end">
                                <label for="guardianName" class="col-form-label-sm fw-bold">Guardian Name</label>
                            </div>
                            <div class="col-md-4" >
                                <input type="text" id="guardianName" name="guardianName" class="form-control form-control-sm" value="<?php echo htmlspecialchars($formData['guardianName']); ?>">
                            </div>
                            <div class="col-md-2 text-md-end">
                                <label for="guardianAddress" class="col-form-label-sm fw-bold">Guardian Address</label>
                            </div>
                            <div class="col-md-4">
                                <textarea id="guardianAddress" name="guardianAddress" class="form-control form-control-sm" rows="2"><?php echo htmlspecialchars($formData['guardianAddress']); ?></textarea>
                            </div>
                        </div>

                        <div class="row mb-3 align-items-center">
                            <div class="col-md-2 text-md-end">
                                <label for="guardianGender" class="col-form-label-sm fw-bold">Guardian Gender</label>
                            </div>
                            <div class="col-md-4">
                                <select id="guardianGender" name="guardianGender" class="form-select form-select-sm" style="width: 200px;">
                                    <option value="">Select</option>
                                    <option value="Male" <?php echo ($formData['guardianGender'] === 'Male') ? 'selected' : ''; ?>>Male</option>
                                    <option value="Female" <?php echo ($formData['guardianGender'] === 'Female') ? 'selected' : ''; ?>>Female</option>
                                    <option value="Other" <?php echo ($formData['guardianGender'] === 'Other') ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>
                            <div class="col-md-2 text-md-end">
                                <label for="relationship" class="col-form-label-sm fw-bold">Relationship with A/C Holder</label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" id="relationship" name="relationship" class="form-control form-control-sm" value="<?php echo htmlspecialchars($formData['relationship']); ?>">
                            </div>
                        </div>

                        <div class="transfer-mode-grid">
                            <div class="button-container">
                                <p style="padding: 0; margin: 2px;">
                                    <?php
                                    $check = isset($_REQUEST['contra']) ? $_REQUEST['contra'] : 0;
                                    if ($check != 1) {
                                        $check = 0;
                                    }
                                    $audit = isset($_SESSION['AUDITID']) ? $_SESSION['AUDITID'] : null;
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
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>