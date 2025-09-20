<?php
// Start a PHP session to store joint holder data
// This MUST be the very first thing in your PHP file.
session_start();
include('header.php');

// Initialize session data if it doesn't exist
if (!isset($_SESSION['jointHolders'])) {
    $_SESSION['jointHolders'] = array();
}

$formData = array(
    'customerId' => '',
    'customerName' => '',
    'address' => '',
    'phoneNo' => '',
    'emailId' => '',
    'occupation' => '',
    'dob' => '',
    'gender' => '',
);
$editIndex = null;
$message = '';
$errors = array();

// Helper function to validate form data
function validateForm($data)
{
    $errors = array();
    $requiredFields = array('customerId', 'customerName', 'address', 'phoneNo', 'emailId', 'occupation', 'dob', 'gender');
    foreach ($requiredFields as $field) {
        // Corrected logic: Store the trimmed value in a temporary variable
        // This avoids the "Can't use function return value in write context" error in older PHP versions.
        $trimmedValue = trim($data[$field]);
        if (empty($trimmedValue)) {
            $errors[] = ucwords(str_replace('No', ' Number', preg_replace('/([A-Z])/', ' $1', $field))) . ' is required.';
        }
    }
    return $errors;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check for a specific action
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    $editIndex = isset($_POST['editIndex']) ? (int)$_POST['editIndex'] : null;

    if ($action === 'add' || $action === 'update') {
        // Populate formData from POST request
        $formData = array(
            'customerId' => isset($_POST['customerId']) ? $_POST['customerId'] : '',
            'customerName' => isset($_POST['customerName']) ? $_POST['customerName'] : '',
            'address' => isset($_POST['address']) ? $_POST['address'] : '',
            'phoneNo' => isset($_POST['phoneNo']) ? $_POST['phoneNo'] : '',
            'emailId' => isset($_POST['emailId']) ? $_POST['emailId'] : '',
            'occupation' => isset($_POST['occupation']) ? $_POST['occupation'] : '',
            'dob' => isset($_POST['dob']) ? $_POST['dob'] : '',
            'gender' => isset($_POST['gender']) ? $_POST['gender'] : '',
        );

        $errors = validateForm($formData);

        if (empty($errors)) {
            if ($action === 'update' && $editIndex !== null) {
                // Update an existing entry
                $_SESSION['jointHolders'][$editIndex] = $formData;
                $message = 'Joint holder details updated successfully.';
            } else {
                // Add a new entry
                $_SESSION['jointHolders'][] = $formData;
                $message = 'Joint holder added successfully.';
            }
            // Clear the form fields after successful add/update
            $formData = array(
                'customerId' => '',
                'customerName' => '',
                'address' => '',
                'phoneNo' => '',
                'emailId' => '',
                'occupation' => '',
                'dob' => '',
                'gender' => '',
            );
            // Redirect to prevent form resubmission on refresh
            header("Location: " . $_SERVER['PHP_SELF']);
            exit();
        } else {
            $message = "Please correct the following errors:\n" . implode("\n", $errors);
        }
    } elseif ($action === 'edit' && $editIndex !== null && isset($_SESSION['jointHolders'][$editIndex])) {
        // Populate the form for editing
        $formData = $_SESSION['jointHolders'][$editIndex];
    } elseif ($action === 'remove' && $editIndex !== null) {
        // Remove a joint holder
        array_splice($_SESSION['jointHolders'], $editIndex, 1);
        $message = 'Joint holder removed successfully.';
        // Redirect to prevent form resubmission on refresh
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    } elseif ($action === 'save') {
        $message = 'All data saved successfully.';
        // Implement database saving logic here
        // For demonstration, we'll just show a message.
    } elseif ($action === 'next') {
        // Redirect to the next page
        header("Location: /next-page"); // Replace with the actual URL
        exit();
    } elseif ($action === 'clear') {
        // Reset the form data
        $formData = array(
            'customerId' => '',
            'customerName' => '',
            'address' => '',
            'phoneNo' => '',
            'emailId' => '',
            'occupation' => '',
            'dob' => '',
            'gender' => '',
        );
        $editIndex = null;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Joint Holder Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f3f4f6;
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
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            background-color: white;
            border: 1px solid black;
        }

        .form-header {
            font-size: 1rem;
            font-weight: bold;
            margin-bottom: 1.5rem;
            color: #1e3a8a;
            border-bottom: 1px solid black;
            padding-bottom: 8px;
        }

        .form-group label {
            text-align: right;
            padding-top: 8px;
            font-size: 0.875rem;
        }

        .btn-add-update {
            background-color: #1e3a8a;
            color: white;
        }

        .btn-clear {
            background-color: #6b7280;
            color: white;
        }

        .btn-save {
            background-color: #1e3a8a;
            color: white;
        }

        .btn-next {
            background-color: #16a34a;
            color: white;
        }

        .btn-modify {
            background-color: #f59e0b;
            color: white;
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
        }

        .btn-remove {
            background-color: #dc2626;
            color: white;
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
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
            background-color: #4b6a8b;
            /* Primary button color */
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
            /* This line removes the rounded corners */
            border-radius: 0 !important;
        }

        /* Optional: Add a subtle focus effect */
        .form-control:focus,
        .form-select:focus {
            box-shadow: 0 0 0 0.25rem rgba(0, 0, 0, 0.25) !important;
        }
    </style>
</head>

<body class="bg-light">
    <?php
    // $sdaccno = formatAccountNo($brno,$_SESSION['PRODUCT_CODES']['FD']);
    ?>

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
        /**
         * This function manages the active state of the tabs.
         * It removes the 'tabborsel' class from all tabs and adds it to the one that was clicked.
         */
        function selectTab(clickedTab) {
            // Get all the <td> elements that are children of the table row
            var tabs = document.querySelectorAll('#actab tr td');

            // Loop through all tabs to remove the active class
            tabs.forEach(function(tab) {
                tab.classList.remove('tabborsel');
                tab.classList.add('tabbor');
            });

            // Add the active class to the clicked tab and ensure the old class is gone
            clickedTab.classList.remove('tabbor');
            clickedTab.classList.add('tabborsel');
        }

        // This code ensures that the correct tab is active when the page loads
        document.addEventListener('DOMContentLoaded', function() {
            // Find the element with ID 'tab4' (for "Introduced By")
            var defaultActiveTab = document.getElementById('tab3');
            if (defaultActiveTab) {
                // Apply the active state to this tab on page load
                selectTab(defaultActiveTab);
            }
        });
    </script>

    <div class="form-container">
        <div class="form-card">
            <h2 class="form-header">Joint Holder Details</h2>

            <?php if (!empty($message)) : ?>
                <div class="alert <?php echo empty($errors) ? 'alert-success' : 'alert-danger'; ?> alert-dismissible fade show" role="alert">
                    <?php echo nl2br(htmlspecialchars($message)); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="mb-4">
                <input type="hidden" name="action" value="<?php echo ($editIndex !== null) ? 'update' : 'add'; ?>">
                <input type="hidden" name="editIndex" value="<?php echo htmlspecialchars($editIndex); ?>">

                <div class="row g-3 text-sm">
                    <div class="col-md-6 row g-3">
                        <div class="col-md-4 d-flex justify-content-end align-items-center">
                            <label for="customerId" class="form-label mb-0">Customer ID</label>
                        </div>
                        <div class="col-md-8">
                            <input type="text" class="form-control" id="customerId" name="customerId" value="<?php echo htmlspecialchars($formData['customerId']); ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6 row g-3">
                        <div class="col-md-4 d-flex justify-content-end align-items-center">
                            <label for="customerName" class="form-label mb-0">Customer Name</label>
                        </div>
                        <div class="col-md-8">
                            <input type="text" class="form-control" id="customerName" name="customerName" value="<?php echo htmlspecialchars($formData['customerName']); ?>" required>
                        </div>
                    </div>

                    <div class="col-md-2 d-flex justify-content-end align-items-center">
                        <label for="address" class="form-label mb-0">Address</label>
                    </div>
                    <div class="col-md-4" style="margin-left: -9px;">
                        <textarea class="form-control" id="address" name="address" rows="2"><?php echo htmlspecialchars($formData['address']); ?></textarea>
                    </div>

                    <div class="col-md-6 row g-3">
                        <div class="col-md-4 d-flex justify-content-end align-items-center">
                            <label for="phoneNo" class="form-label mb-0">Phone Number</label>
                        </div>
                        <div class="col-md-8">
                            <input type="text" class="form-control" id="phoneNo" name="phoneNo" value="<?php echo htmlspecialchars($formData['phoneNo']); ?>" required>
                        </div>
                    </div>

                    <div class="col-md-6 row g-3">
                        <div class="col-md-4 d-flex justify-content-end align-items-center">
                            <label for="emailId" class="form-label mb-0">Email ID</label>
                        </div>
                        <div class="col-md-8">
                            <input type="email" class="form-control" id="emailId" name="emailId" value="<?php echo htmlspecialchars($formData['emailId']); ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6 row g-3">
                        <div class="col-md-4 d-flex justify-content-end align-items-center">
                            <label for="occupation" class="form-label mb-0">Occupation</label>
                        </div>
                        <div class="col-md-8">
                            <input type="text" class="form-control" id="occupation" name="occupation" value="<?php echo htmlspecialchars($formData['occupation']); ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6 row g-3">
                        <div class="col-md-4 d-flex justify-content-end align-items-center">
                            <label for="dob" class="form-label mb-0">Date of Birth</label>
                        </div>
                        <div class="col-md-8">
                            <input type="date" class="form-control" id="dob" name="dob" value="<?php echo htmlspecialchars($formData['dob']); ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6 row g-3">
                        <div class="col-md-4 d-flex justify-content-end align-items-center">
                            <label for="gender" class="form-label mb-0">Gender</label>
                        </div>
                        <div class="col-md-8">
                            <select class="form-select" id="gender" name="gender" style="width: 200px;" required>
                                <option value="">Select</option>
                                <option value="Male" <?php echo ($formData['gender'] === 'Male') ? 'selected' : ''; ?>>Male</option>
                                <option value="Female" <?php echo ($formData['gender'] === 'Female') ? 'selected' : ''; ?>>Female</option>
                                <option value="Other" <?php echo ($formData['gender'] === 'Other') ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-start gap-3 mt-4" style="padding-left: 16.666%;">
                    <button type="submit" class="btn btn-save" name="action" value="<?php echo ($editIndex !== null) ? 'update' : 'add'; ?>">
                        <?php echo ($editIndex !== null) ? 'Update' : 'Add'; ?>
                    </button>
                    <button type="submit" name="action" value="clear" class="btn btn-secondary">
                        Clear
                    </button>
                </div>
            </form>

            <div class="table-responsive mt-6">
                <table class="table table-bordered table-sm text-center align-middle">
                    <thead class="bg-secondary text-white">
                        <tr>
                            <th>Customer ID</th>
                            <th>Customer Name</th>
                            <th>Address</th>
                            <th>Phone No</th>
                            <th>Email-Id</th>
                            <th>Occupation</th>
                            <th>Date of Birth</th>
                            <th>Gender</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($_SESSION['jointHolders'])) : ?>
                            <?php foreach ($_SESSION['jointHolders'] as $index => $holder) : ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($holder['customerId']); ?></td>
                                    <td><?php echo htmlspecialchars($holder['customerName']); ?></td>
                                    <td><?php echo htmlspecialchars($holder['address']); ?></td>
                                    <td><?php echo htmlspecialchars($holder['phoneNo']); ?></td>
                                    <td><?php echo htmlspecialchars($holder['emailId']); ?></td>
                                    <td><?php echo htmlspecialchars($holder['occupation']); ?></td>
                                    <td><?php echo htmlspecialchars($holder['dob']); ?></td>
                                    <td><?php echo htmlspecialchars($holder['gender']); ?></td>
                                    <td>
                                        <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="d-inline-block">
                                            <input type="hidden" name="editIndex" value="<?php echo $index; ?>">
                                            <button type="submit" name="action" value="edit" class="btn btn-warning btn-sm btn-modify me-1">Modify</button>
                                        </form>
                                        <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="d-inline-block">
                                            <input type="hidden" name="editIndex" value="<?php echo $index; ?>">
                                            <button type="submit" name="action" value="remove" class="btn btn-danger btn-sm btn-remove">Remove</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="9" class="text-center text-muted">No joint holders added.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>


            <div class="transfer-mode-grid">
                <div class="button-container">
                    <p style="padding: 0; margin: 2px;">
                        <?php
                        $check = isset($_REQUEST['contra']) ? $_REQUEST['contra'] : 0;
                        if ($check != 1) {
                            $check = 0;
                        }
                        $audit = isset($_SESSION['AUDITID']) ? $_SESSION['AUDITID'] : 0;
                        if ($audit == 1) {
                        ?>
                            <input class="disabled" type="button" name="new1" id="new1" disabled="disabled" value="New" onclick="accopenNew('<?php echo $check; ?>');" />
                        <?php
                        } else {
                        ?>
                            <input class="submit" type="button" name="new1" id="new1" value="New" onclick="accopenNew('<?php echo $check; ?>');" />
                        <?php
                        }
                        if ($check == 1) {
                        ?>
                            <input type="button" name="ok" id="ok" value="OK" class="disabled" disabled="disabled" onClick="savedata();" />
                        <?php
                        } else {
                        ?>
                            <input class="disabled" type="button" name="save" id="save" value="Save" disabled onClick="savemaster();" />
                        <?php
                        }
                        ?>
                        <input type="hidden" class="form-control" placeholder="Enter ..." autocomplete='off' id="file2" name="file2" disabled>

                        <input class="disabled" type="button" name="modify" id="modify" value="Modify" disabled onClick="modifycheck();" />
                        <input class="disabled" type="button" name="delete" id="delete" value="Delete" disabled onClick="delcheck();" />
                        <input class="submit" type="button" name="search" id="search" value="Search" onClick="searchmaster();" />
                        <input class="submit" type="button" name="cancel" id="cancel" value="Cancel" onClick="redirectBack('<?php echo $check; ?>');" />
                        <input class="submit" type="button" name="close" id="close" value="Close" onClick="CloseRDMaster();" />
                        <input class="disabled" type="button" name="print" id="print" value="Print" disabled onClick="checkprint(1);" />
                        <input hidden class="disabled" type="button" name="print1" id="print1" value="Print(old)" disabled onClick="checkprint(2);" />
                        <input class="disabled" type="button" name="accprint" id="accprint" value="Print Form" disabled onClick="printAccount();" />
                        <input class="disabled" type="button" name="formview" id="formview" value="View Form" disabled onClick="viewform();" />
                    </p>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>