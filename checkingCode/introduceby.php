<?php
// PHP backend for handling form submission and validation
session_start();
include('header.php');
$errors = array();
$formData = array(
    'customerType' => '',
    'customerId' => '',
    'name' => '',
    'address' => '',
    'phone' => '',
    'occupation' => '',
    'gender' => '',
    'mobilizedBy' => '',
    'empName' => ''
);

// Check if the form has been submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Populate formData array with submitted values
    $formData = array(
        'customerType' => isset($_POST['customerType']) ? $_POST['customerType'] : '',
        'customerId' => isset($_POST['customerId']) ? $_POST['customerId'] : '',
        'name' => isset($_POST['name']) ? $_POST['name'] : '',
        'address' => isset($_POST['address']) ? $_POST['address'] : '',
        'phone' => isset($_POST['phone']) ? $_POST['phone'] : '',
        'occupation' => isset($_POST['occupation']) ? $_POST['occupation'] : '',
        'gender' => isset($_POST['gender']) ? $_POST['gender'] : '',
        'mobilizedBy' => isset($_POST['mobilizedBy']) ? $_POST['mobilizedBy'] : '',
        'empName' => isset($_POST['empName']) ? $_POST['empName'] : ''
    );

    // Perform validation for required fields
    if (strlen(trim($formData['name'])) === 0) {
        $errors[] = "Name is required.";
    }
    if (strlen(trim($formData['address'])) === 0) {
        $errors[] = "Address is required.";
    }
    if (strlen(trim($formData['phone'])) === 0) {
        $errors[] = "Phone Number is required.";
    }
    if (strlen(trim($formData['occupation'])) === 0) {
        $errors[] = "Occupation is required.";
    }
    if (empty($formData['gender'])) {
        $errors[] = "Gender is required.";
    }
    
    // Check if Customer ID is required based on the selected customer type
    if ($formData['customerType'] === 'withCustomerId' && strlen(trim($formData['customerId'])) === 0) {
        $errors[] = "Customer ID is required.";
    }

    // Set a success message if there are no errors
    if (empty($errors)) {
        $message = "Form saved successfully!";
    } else {
        // Concatenate error messages for display
        $message = "Please fill in all required fields:\n" . implode("\n", $errors);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Introduced By</title>
    <!-- Bootstrap CSS for styling -->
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
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 20px;
        }
        .form-card {
            width: 100%;
            max-width: none;
            padding: 24px;
            /* border-radius: 8px; */
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            background-color: white;
            border: 1px solid black;
        }
        .form-header {
            font-size: 1rem;
            font-weight: bold;
            margin-bottom: 1.5rem;
            color: #1e3a8a;
            border-bottom: 2px solid black;
            padding-bottom: 8px;
        }
        .form-group label {
            text-align: right;
            padding-top: 8px;
            font-size: 0.875rem;
            font-weight: 600;
        }
        .btn-primary {
            background-color: #313131;
            color: white;
            border: none;
            transition: background-color 0.3s;
        }

        .btn-secondary {
            background-color: #6c757d;
            color: white;
            /* border-radius: 0.5rem; */
            border: none;
            transition: background-color 0.3s;
        }
        .btn-secondary:hover {
            background-color: #5a6268;
        }
        
        /* Tab styles */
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
        // Get all the tabs in the table
        var tabs = document.getElementById("actab").getElementsByTagName("td");
        
        // Loop through all tabs to remove the active class
        for (var i = 0; i < tabs.length; i++) {
            tabs[i].className = "tabbor";
        }

        // Add the active class to the clicked tab
        clickedTab.className = "tabborsel";
    }

    // Optional: Add an event listener to set the initial active tab on page load
    document.addEventListener('DOMContentLoaded', function() {
        // You can set the initial active tab here, e.g., 'tab4' for "Introduced By"
        var initialTab = document.getElementById("tab4");
        if (initialTab) {
            selectTab(initialTab);
        }
    });
</script>

<div class="form-container">
    <div class="form-card">
        <h2 class="form-header">Introduced By</h2>

        <!-- Display messages based on validation result -->
        <?php if (!empty($message)) : ?>
            <div class="alert <?php echo empty($errors) ? 'alert-success' : 'alert-danger'; ?> alert-dismissible fade show" role="alert">
                <?php echo nl2br(htmlspecialchars($message)); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <form method="POST" action="introduced_by.php">
            <!-- Customer Type Radio Buttons -->
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="border border-gray-400 p-4 rounded-md shadow-sm">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="customerType" id="introducedBy" value="introducedBy" <?php echo ($formData['customerType'] === 'introducedBy') ? 'checked' : ''; ?>>
                            <label class="form-check-label text-sm text-gray-700" for="introducedBy">
                                Introduced By
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="customerType" id="withCustomerId" value="withCustomerId" <?php echo ($formData['customerType'] === 'withCustomerId') ? 'checked' : ''; ?>>
                            <label class="form-check-label text-sm text-gray-700" for="withCustomerId">
                                With Customer ID
                            </label>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="border border-gray-400 p-4 rounded-md shadow-sm">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="customerType" id="walkIn" value="walkIn" <?php echo ($formData['customerType'] === 'walkIn') ? 'checked' : ''; ?>>
                            <label class="form-check-label text-sm text-gray-700" for="walkIn">
                                Walk In
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="customerType" id="withoutCustomerId" value="withoutCustomerId" <?php echo ($formData['customerType'] === 'withoutCustomerId') ? 'checked' : ''; ?>>
                            <label class="form-check-label text-sm text-gray-700" for="withoutCustomerId">
                                Without Customer ID
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3">
                <!-- Customer ID -->
                <div class="col-12 form-group">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-md-end">
                            <label for="customerId" class="col-form-label-sm">Customer ID</label>
                        </div>
                        <div class="col-md-10">
                            <div class="d-flex align-items-center gap-3">
                                <input type="text" id="customerId" name="customerId" class="form-control form-control-sm rounded-md" value="<?php echo htmlspecialchars($formData['customerId']); ?>">
                                <button type="button" class="btn btn-primary btn-sm flex-shrink-0" style="background-color: #313131; border: none;">
                                    Photo/Signature
                                </button>
                                <select class="form-select form-select-sm rounded-md">
                                    <option>Select</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Name -->
                <div class="col-12 form-group">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-md-end">
                            <label for="name" class="col-form-label-sm">Name</label>
                        </div>
                        <div class="col-md-10">
                            <input type="text" id="name" name="name" class="form-control form-control-sm rounded-md" value="<?php echo htmlspecialchars($formData['name']); ?>">
                        </div>
                    </div>
                </div>

                <!-- Address -->
                <div class="col-12 form-group">
                    <div class="row">
                        <div class="col-md-2 text-md-end">
                            <label for="address" class="col-form-label-sm">Address</label>
                        </div>
                        <div class="col-md-10">
                            <textarea id="address" name="address" class="form-control form-control-sm rounded-md" rows="3"><?php echo htmlspecialchars($formData['address']); ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Phone Number -->
                <div class="col-12 form-group">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-md-end">
                            <label for="phone" class="col-form-label-sm">Phone Number</label>
                        </div>
                        <div class="col-md-10">
                            <input type="text" id="phone" name="phone" class="form-control form-control-sm rounded-md" value="<?php echo htmlspecialchars($formData['phone']); ?>">
                        </div>
                    </div>
                </div>

                <!-- Occupation -->
                <div class="col-12 form-group">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-md-end">
                            <label for="occupation" class="col-form-label-sm">Occupation</label>
                        </div>
                        <div class="col-md-10">
                            <input type="text" id="occupation" name="occupation" class="form-control form-control-sm rounded-md" value="<?php echo htmlspecialchars($formData['occupation']); ?>">
                        </div>
                    </div>
                </div>

                <!-- Gender -->
                <div class="col-12 form-group">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-md-end">
                            <label for="gender" class="col-form-label-sm">Gender</label>
                        </div>
                        <div class="col-md-10">
                            <select id="gender" name="gender" class="form-select form-select-sm rounded-md">
                                <option value="">Select</option>
                                <option value="Male" <?php echo ($formData['gender'] === 'Male') ? 'selected' : ''; ?>>Male</option>
                                <option value="Female" <?php echo ($formData['gender'] === 'Female') ? 'selected' : ''; ?>>Female</option>
                                <option value="Other" <?php echo ($formData['gender'] === 'Other') ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Deposit Mobilized By -->
                <div class="col-12 form-group">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-md-end">
                            <label for="mobilizedBy" class="col-form-label-sm">Deposit Mobilized By</label>
                        </div>
                        <div class="col-md-5">
                            <input type="text" id="mobilizedBy" name="mobilizedBy" class="form-control form-control-sm rounded-md" value="<?php echo htmlspecialchars($formData['mobilizedBy']); ?>">
                        </div>
                        <div class="col-md-2 text-md-end">
                             <label for="empName" class="col-form-label-sm">Emp. Name</label>
                        </div>
                        <div class="col-md-3">
                             <input type="text" id="empName" name="empName" class="form-control form-control-sm rounded-md" value="<?php echo htmlspecialchars($formData['empName']); ?>">
                        </div>
                    </div>
                </div>

            </div>

            <!-- Action Buttons -->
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

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Automatically submit form when radio buttons change
    document.getElementById('introducedBy').addEventListener('change', function() {
        document.querySelector('form').submit();
    });
    document.getElementById('withCustomerId').addEventListener('change', function() {
        document.querySelector('form').submit();
    });
    document.getElementById('walkIn').addEventListener('change', function() {
        document.querySelector('form').submit();
    });
    document.getElementById('withoutCustomerId').addEventListener('change', function() {
        document.querySelector('form').submit();
    });
</script>
</body>
</html>
