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
    <!-- Bootstrap CSS for styling and responsiveness -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f3f4f6;
            font-family: sans-serif;
        }
        .form-container {
            width: 100%;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            background-color: white;
            margin-top: 2rem;
            margin-bottom: 2rem;
        }
        .form-header {
            font-size: 1rem;
            font-weight: 600;
            color: #1e3a8a;
            border-bottom: 1px solid black;
            /* padding-bottom: 8px; */
            margin-bottom: 1.5rem;
        }
        .btn-save {
            background-color: #1e3a8a;
            color: white;
        }
        .btn-next {
            background-color: #16a34a;
            color: white;
        }
        .btn-cancel {
            background-color: #6c757d;
            color: white;
        }

        /* Styles for a selected tab */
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

/* ... other CSS rules ... */

.form-control,
.form-select {
    border-color: #000000 !important;
}

/* Optional: Add a subtle focus effect */
.form-control:focus,
.form-select:focus {
    box-shadow: 0 0 0 0.25rem rgba(0, 0, 0, 0.25) !important;
}

    </style>
</head>
<body>
    <?php
    include('header.php');
    // $sdaccno = formatAccountNo($brno,$_SESSION['PRODUCT_CODES']['FD']);
    ?>

 <!-- Tab navigation -->
                    <table id="actab" width="98%" border="0" class="mb-0" style="margin-top: 50px; margin-left: auto; margin-right: auto;">
                        <tr>
                            <td class="tabbor" id="tab1" style="width: 16%;">
                                <a href="accopeningfd.php" style="text-decoration: none;">A/c Holder's Information</a>
                            </td>
                            <td class="tabbor" id="tab2" style="width: 16%;">
                                <a href="nominee.php" style="text-decoration: none;">Nominee Details</a>
                            </td>
                            <td class="tabbordisable" id="tab3" style="width: 16%;">
                                <a href="jointholder.php" style="text-decoration: none;">Joint Holder's Details</a>
                            </td>
                            <td class="tabbordisable" id="tab4" style="width: 16%;">
                                <a href="introduceby.php" style="text-decoration: none;">Introduced By</a>
                            </td>
                            <td class="tabborsel" id="tab5" style="width: 16%;">
                                <a href="guardians.php" style="text-decoration: none;">Guardian's Details</a>
                            </td>
                            <td class="tabbordisable" id="tab6" style="width: 16%; display: none;">
                                <a href="#" style="text-decoration: none;">ATM Card Details</a>
                            </td>
                            <td class="tabbordisable" id="tab7" style="width: 16%;">
                                <a href="#" style="text-decoration: none;">Operator Details</a>
                            </td>
                        </tr>
                    </table>

<div class="container-fluid pt-4">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="row align-items-center mb-0">
                
            </div>
        </div>
    </div>
    
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="form-container border border-black rounded-3">
                <h2 class="form-header">Guardian Details</h2>

                <?php if ($message) : ?>
                    <div class="alert <?php echo empty($errors) ? 'alert-success' : 'alert-danger'; ?> alert-dismissible fade show" role="alert">
                        <?php echo $message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form method="POST" action="guardian_details.php" class="g-3">
                    <div class="row mb-3 align-items-center">
                        <!-- Customer ID -->
                        <div class="col-12 col-md-4">
                            <label for="customerId" class="col-form-label-sm fw-bold">Customer ID</label>
                        </div>
                        <div class="col-12 col-md-5">
                            <input type="text" id="customerId" name="customerId" class="form-control form-control-sm" value="<?php echo htmlspecialchars($formData['customerId']); ?>">
                        </div>
                        <div class="col-12 col-md-3">
                            <button type="button" class="btn btn-sm btn-primary w-100 fw-bold" style="background-color: #313131; border: none;">
                                Photo / Signature
                            </button>
                        </div>
                    </div>

                    <div class="row mb-3 align-items-center">
                        <!-- Guardian Name -->
                        <div class="col-12 col-md-4">
                            <label for="guardianName" class="col-form-label-sm fw-bold">Guardian Name</label>
                        </div>
                        <div class="col-12 col-md-8">
                            <input type="text" id="guardianName" name="guardianName" class="form-control form-control-sm" value="<?php echo htmlspecialchars($formData['guardianName']); ?>">
                        </div>
                    </div>

                    <div class="row mb-3 align-items-center">
                        <!-- Guardian Address -->
                        <div class="col-12 col-md-4">
                            <label for="guardianAddress" class="col-form-label-sm fw-bold">Guardian Address</label>
                        </div>
                        <div class="col-12 col-md-8">
                            <textarea id="guardianAddress" name="guardianAddress" class="form-control form-control-sm" rows="2"><?php echo htmlspecialchars($formData['guardianAddress']); ?></textarea>
                        </div>
                    </div>

                    <div class="row mb-3 align-items-center">
                        <!-- Guardian Gender -->
                        <div class="col-12 col-md-4">
                            <label for="guardianGender" class="col-form-label-sm fw-bold">Guardian Gender</label>
                        </div>
                        <div class="col-12 col-md-8">
                            <select id="guardianGender" name="guardianGender" class="form-select form-select-sm">
                                <option value="">Select</option>
                                <option value="Male" <?php echo ($formData['guardianGender'] === 'Male') ? 'selected' : ''; ?>>Male</option>
                                <option value="Female" <?php echo ($formData['guardianGender'] === 'Female') ? 'selected' : ''; ?>>Female</option>
                                <option value="Other" <?php echo ($formData['guardianGender'] === 'Other') ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3 align-items-center">
                        <!-- Relationship -->
                        <div class="col-12 col-md-4">
                            <label for="relationship" class="col-form-label-sm fw-bold">Relationship with A/C Holder</label>
                        </div>
                        <div class="col-12 col-md-8">
                            <input type="text" id="relationship" name="relationship" class="form-control form-control-sm" value="<?php echo htmlspecialchars($formData['relationship']); ?>">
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
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
