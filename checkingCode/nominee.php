<?php
session_start();
include('header.php');
$errors = array();
$formData = array(
    'customerId' => '',
    'name' => '',
    'address' => '',
    'phoneNumber' => '',
    'age' => '',
    'gender' => '',
    'relationship' => ''
);
$hasCustomerId = isset($_POST['customerType']) && $_POST['customerType'] === 'with';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData = array(
        'customerId' => isset($_POST['customerId']) ? $_POST['customerId'] : '',
        'name' => isset($_POST['name']) ? $_POST['name'] : '',
        'address' => isset($_POST['address']) ? $_POST['address'] : '',
        'phoneNumber' => isset($_POST['phoneNumber']) ? $_POST['phoneNumber'] : '',
        'age' => isset($_POST['age']) ? $_POST['age'] : '',
        'gender' => isset($_POST['gender']) ? $_POST['gender'] : '',
        'relationship' => isset($_POST['relationship']) ? $_POST['relationship'] : ''
    );

    $trimmedCustomerId = trim($formData['customerId']);
    if ($hasCustomerId && empty($trimmedCustomerId)) {
        $errors[] = "Customer ID is required.";
    }

    $trimmedName = trim($formData['name']);
    if (empty($trimmedName)) {
        $errors[] = "Name is required.";
    }

    $trimmedAddress = trim($formData['address']);
    if (empty($trimmedAddress)) {
        $errors[] = "Address is required.";
    }

    $trimmedPhoneNumber = trim($formData['phoneNumber']);
    if (empty($trimmedPhoneNumber)) {
        $errors[] = "Phone number is required.";
    }

    $trimmedAge = trim($formData['age']);
    if (empty($trimmedAge)) {
        $errors[] = "Age is required.";
    }
    
    if (empty($formData['gender'])) {
        $errors[] = "Gender is required.";
    }
    
    $trimmedRelationship = trim($formData['relationship']);
    if (empty($trimmedRelationship)) {
        $errors[] = "Relationship is required.";
    }

    if (empty($errors)) {
        $message = "Form saved successfully!";
    } else {
        $message = "Please fill in all required fields:\n" . implode("\n", $errors);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nominee Form</title>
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
            width: 100%; /* Changed to 100% to fill available space */
            max-width: none; /* Removed max-width restriction */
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
            border-bottom: 1px solid black;
            padding-bottom: 8px;
        }
        .form-group label {
            text-align: right;
            padding-top: 8px;
            font-size: 0.875rem;
        }
        .btn-save {
            background-color: #1e3a8a;
            color: white;
        }
        .btn-next {
            background-color: #16a34a;
            color: white;
        }
        .btn-photo {
            background-color: #87CEEB; /* A nice light blue */
            color: white;
        }
        .radio-group {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-bottom: 1.5rem;
            font-size: 0.875rem;
        }
        .input-group-button {
            display: flex;
            align-items: center;
            gap: 10px;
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
        var defaultActiveTab = document.getElementById('tab2');
        if (defaultActiveTab) {
            // Apply the active state to this tab on page load
            selectTab(defaultActiveTab);
        }
    });
</script>
    </div>
    <div class="form-container">
        <div class="form-card">
            <h2 class="form-header">Nominee Details</h2>

            <div class="radio-group">
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="customerType" id="withCustomerId" value="with" <?php echo $hasCustomerId ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="withCustomerId">
                        With Customer ID
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="customerType" id="withoutCustomerId" value="without" <?php echo !$hasCustomerId ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="withoutCustomerId">
                        Without Customer ID
                    </label>
                </div>
            </div>

            <?php if (!empty($message)) : ?>
                <div class="alert <?php echo empty($errors) ? 'alert-success' : 'alert-danger'; ?> alert-dismissible fade show" role="alert">
                    <?php echo nl2br(htmlspecialchars($message)); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form method="POST" action="index.php">
                <div class="row g-3 text-sm">
                    <?php if ($hasCustomerId) : ?>
                        <div class="col-md-2 d-flex justify-content-end align-items-center">
                            <label for="customerId" class="form-label mb-0">Customer ID</label>
                        </div>
                        <div class="col-md-10">
                            <div class="d-flex align-items-center gap-3">
                                <input type="text" class="form-control" id="customerId" name="customerId" value="<?php echo htmlspecialchars($formData['customerId']); ?>">
                                <button type="button" class="btn btn-photo flex-shrink-0">
                                    Photo/Signature
                                </button>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="col-md-2 d-flex justify-content-end align-items-center">
                        <label for="name" class="form-label mb-0">Name</label>
                    </div>
                    <div class="col-md-10">
                        <div class="d-flex align-items-center gap-3">
                            <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($formData['name']); ?>">
                            <button type="button" class="btn btn-photo flex-shrink-0">
                                Photo/Signature
                            </button>
                        </div>
                    </div>

                    <div class="col-md-2 d-flex justify-content-end align-items-center">
                        <label for="address" class="form-label mb-0">Address</label>
                    </div>
                    <div class="col-md-10">
                        <textarea class="form-control" id="address" name="address" rows="2"><?php echo htmlspecialchars($formData['address']); ?></textarea>
                    </div>

                    <div class="col-md-2 d-flex justify-content-end align-items-center">
                        <label for="phoneNumber" class="form-label mb-0">Phone Number</label>
                    </div>
                    <div class="col-md-10">
                        <input type="text" class="form-control" id="phoneNumber" name="phoneNumber" value="<?php echo htmlspecialchars($formData['phoneNumber']); ?>">
                    </div>

                    <div class="col-md-2 d-flex justify-content-end align-items-center">
                        <label for="age" class="form-label mb-0">Age</label>
                    </div>
                    <div class="col-md-10">
                        <input type="text" class="form-control" id="age" name="age" value="<?php echo htmlspecialchars($formData['age']); ?>">
                    </div>

                    <div class="col-md-2 d-flex justify-content-end align-items-center">
                        <label for="gender" class="form-label mb-0">Gender</label>
                    </div>
                    <div class="col-md-10">
                        <select class="form-select" id="gender" name="gender">
                            <option value="">Select</option>
                            <option value="Male" <?php echo ($formData['gender'] === 'Male') ? 'selected' : ''; ?>>Male</option>
                            <option value="Female" <?php echo ($formData['gender'] === 'Female') ? 'selected' : ''; ?>>Female</option>
                            <option value="Other" <?php echo ($formData['gender'] === 'Other') ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex justify-content-end align-items-center">
                        <label for="relationship" class="form-label mb-0">Relationship with A/C Holder</label>
                    </div>
                    <div class="col-md-10">
                        <input type="text" class="form-control" id="relationship" name="relationship" value="<?php echo htmlspecialchars($formData['relationship']); ?>">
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('withCustomerId').addEventListener('change', function() {
            document.querySelector('form').submit();
        });
        document.getElementById('withoutCustomerId').addEventListener('change', function() {
            document.querySelector('form').submit();
        });
    </script>
</body>
</html>
