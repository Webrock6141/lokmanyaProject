<?php
session_start();
include('newVersion.php'); // ensure this file doesn't output anything if you want header redirect to work

// Ensure session structure
if (!isset($_SESSION['customerData']) || !is_array($_SESSION['customerData'])) {
    $_SESSION['customerData'] = array();
}

// Process POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect incoming fields safely
    $customerId = isset($_POST['customerId']) ? trim($_POST['customerId']) : '';
    $name       = isset($_POST['name'])       ? trim($_POST['name'])       : '';
    $phone      = isset($_POST['phone'])      ? trim($_POST['phone'])      : '';
    $email      = isset($_POST['email'])      ? trim($_POST['email'])      : '';
    $gender     = isset($_POST['gender'])     ? trim($_POST['gender'])     : '';
    $address    = isset($_POST['address'])    ? trim($_POST['address'])    : '';
    $occupation = isset($_POST['occupation']) ? trim($_POST['occupation']) : '';
    $dob        = isset($_POST['dob'])        ? trim($_POST['dob'])        : '';
    $age        = isset($_POST['age'])        ? trim($_POST['age'])        : '';

    // Decide action by which submit button was clicked
    if (isset($_POST['add'])) {
        // Add new record. If customerId empty generate unique id
        if ($customerId === '') {
            $customerId = uniqid('cust_', true);
        }
        // Save keyed by customerId to allow modify/remove easily
        $_SESSION['customerData'][$customerId] = array(
            'customerId' => $customerId,
            'name'       => $name,
            'address'    => $address,
            'phone'      => $phone,
            'email'      => $email,
            'occupation' => $occupation,
            'dob'        => $dob,
            'age'        => $age,
            'gender'     => $gender,
        );
        $_SESSION['flash'] = "Record added (ID: {$customerId})";
    } elseif (isset($_POST['modify'])) {
        // Modify existing record: requires customerId to be present and exist
        if ($customerId !== '' && isset($_SESSION['customerData'][$customerId])) {
            $_SESSION['customerData'][$customerId] = array(
                'customerId' => $customerId,
                'name'       => $name,
                'address'    => $address,
                'phone'      => $phone,
                'email'      => $email,
                'occupation' => $occupation,
                'dob'        => $dob,
                'age'        => $age,
                'gender'     => $gender,
            );
            $_SESSION['flash'] = "Record modified (ID: {$customerId})";
        } else {
            // If not exists, we treat it as an error (you can change to auto-add if desired)
            $_SESSION['flash'] = "Modify failed: Customer ID missing or not found.";
        }
    } elseif (isset($_POST['remove'])) {
        // Remove by customerId
        if ($customerId !== '' && isset($_SESSION['customerData'][$customerId])) {
            unset($_SESSION['customerData'][$customerId]);
            $_SESSION['flash'] = "Record removed (ID: {$customerId})";
        } else {
            $_SESSION['flash'] = "Remove failed: Customer ID missing or not found.";
        }
    }

    // Redirect to avoid form resubmission (PRG). If headers already sent, fallback to meta+JS.
    $redirect = $_SERVER['PHP_SELF'];
    if (!headers_sent()) {
        header('Location: ' . $redirect);
        exit;
    } else {
        // fallback if headers already sent by included files
        echo '<!doctype html><html><head>';
        echo '<meta http-equiv="refresh" content="0;url=' . htmlspecialchars($redirect) . '">';
        echo '<script>window.location.href="' . htmlspecialchars($redirect) . '";</script>';
        echo '</head><body></body></html>';
        exit;
    }
}

// When showing page, optionally pull a flash message and then clear it
$flash = '';
if (isset($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Customer Form</title>
<style>
    body { font-family: Arial, sans-serif; background:#f9f9f9; margin:0; padding:0; }
    .form-container {
        border:1px solid #000;
        margin:20px;
        padding:15px;
        background:#fff;
    }
    .image-form-grid {
        display:grid;
        grid-template-columns: 180px 1fr 180px 1fr; /* left-right layout */
        grid-gap:8px 20px;
        align-items:center;
    }
label {
    font-size: 12px;
    font-weight: bold;
    display: block;          /* make label a block element */
    position: relative;      /* relative positioning for right offset */
    left: 50%;              /* move 20% from the right */
    margin-bottom: 5px;      /* optional spacing below label */
    text-align: right;       /* text inside the label aligned right */
}

   input, select, textarea {
    padding: 2px;
    font-size: 14px;
    width: 50%;          /* keeps width at 50% */
    box-sizing: border-box;
    display: block;      /* make block so margin auto works */
    margin: 0 auto 10px auto; /* horizontal center + 10px bottom gap */
}

    textarea { 
        resize:vertical; 
    }
    .button-row { 
        margin-top:20px; 
        display:flex; 
        gap:12px; 
        align-items:center; }
    .button-row button {
        background:#313131; 
        color:#fff; 
        border:none; 
        padding:6px 14px; 
        cursor:pointer;
        font-size:14px; 
    }
    .button-row button:hover { 
        background:#aca4a4ff; 
    }
    table { 
        border-collapse:collapse; 
        width:100%; 
        margin-top:20px; 
    }
    table, th, td { 
        border:1px solid #555; 
    }
    th { 
        background:#555; 
        color:#fff; 
        padding:8px; 
        text-align:left; 
    }
    td { 
        padding:8px; 
        background:#f4f4f4; 
    }
    .flash { 
        padding:8px 12px; 
        background:#e8f0ff; 
        border:1px solid #99b6f0; 
        margin-bottom:12px; 
        color:#123; 
        border-radius:4px; 
    }
    .top-nav {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      border-bottom: 1px solid #444;
      margin-bottom: 1.5rem;
      padding: 1rem 20px;
      background-color: #fff;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .nav-button {
      flex: 1 1 auto;
      padding: 0.1rem;
      background: #e0e0e0;
      font-weight: bold;
      cursor: pointer;
      font-size: 12px;
      white-space: nowrap;
      margin: 0.1rem;
      border: none;
      transition: background-color 0.3s, color 0.3s;
    }
    .nav-button a { display:block; padding:10px 4px; text-decoration:none; color:#333; font-weight:bold;}
    .nav-button.active { background:#000; }
    .nav-button.active a { color:#fff; }

    /* Actions Buttons at the Bottom */
        .actions-row {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 8px;
            padding: 10px;
            border-top: 1px solid #ccc;
            margin-top: 50px;
        }

        .actions-row button {
            padding: 6px 12px;
            background: #313131;
            color: #fff;
            border: none;
            font-weight: bold;
            font-size: 12px;
            cursor: pointer;
        }

        .actions-row button:hover {
            background-color: #aca4a4ff;
            color: #000000;
        }

        /* 🔽 Remove arrows in Chrome, Edge, Safari */
input[type=number]::-webkit-inner-spin-button,
input[type=number]::-webkit-outer-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

/* 🔽 Remove arrows in Firefox */
input[type=number] {
  -moz-appearance: textfield;
}

</style>
</head>
<body>

<div class="top-nav">
    <button class="nav-button ac_holder_info"> <a href="acc.php">A/c Holder's Information</a> </button>
    <button class="nav-button  nominee_details"> <a href="nominee.php">Nominee Details</a></button>
    <button class="nav-button active joint_holder_details"> <a href="joinholder.php">Joint Holder's Details</a> </button>
    <button class="nav-button introduced_by"><a href="introduceby.php">Introduced By</a> </button>
    <button class="nav-button guardian_details"><a href="guardians.php">Guardian's Details</a></button>
    <button class="nav-button operator_details"><a href="">Operator Details</a></button>
</div>

<div class="form-container">
    <?php if ($flash !== ''): ?>
        <div class="flash"><?php echo htmlspecialchars($flash); ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <div class="image-form-grid">
            <!-- Left side -->
            <label for="customerId">Customer ID</label>
            <input type="text" id="customerId" name="customerId">

            <!-- Right side -->
            <label for="address">Address</label>
            <textarea id="address" name="address" rows="2"></textarea>

            <!-- Left side -->
            <label for="name">Name</label>
            <input type="text" id="name" name="name">

            <!-- Right side -->
            <label for="occupation">Occupation</label>
            <input type="text" id="occupation" name="occupation">

            <!-- Left side -->
            <label for="phone">Phone Number</label>
            <input type="text" id="phone" name="phone">

            <!-- Right side -->
            <label for="dob">Date of Birth</label>
            <input type="text" id="dob" name="dob" placeholder="DD-MM-YYYY" style="text-align: center;">

            <!-- Left side -->
            <label for="email">Email-Id</label>
            <input type="email" id="email" name="email">

            <!-- Right side -->
            <label for="age">Age</label>
            <input type="number" id="age" name="age">

            <!-- Left side -->
            <label for="gender">Gender</label>
            <select id="gender" name="gender">
                <option value="">Select</option>
                <option>Male</option>
                <option>Female</option>
                <option>Other</option>
            </select>
        </div>

        <div class="button-row">
            <button type="submit" name="modify">Modify</button>
            <button type="submit" name="add">Add</button>
            <button type="submit" name="remove">Remove</button>
            <button type="button">Photo/Signature</button>
        </div>
    </form>

    <!-- Stored data table (from session) -->
    <table>
        <tr>
            <th>Customer ID</th>
            <th>Customer Name</th>
            <th>Address</th>
            <th>Phone No</th>
            <th>Email-Id</th>
            <th>Occupation</th>
            <th>Date of Birth</th>
            <th>Age</th>
            <th>Gender</th>
        </tr>
        <?php
        if (!empty($_SESSION['customerData']) && is_array($_SESSION['customerData'])) {
            foreach ($_SESSION['customerData'] as $id => $row) {
                // Some keys may be numeric or string; ensure we can show ID
                $displayId = isset($row['customerId']) ? $row['customerId'] : $id;
                echo '<tr>';
                echo '<td>' . htmlspecialchars($displayId) . '</td>';
                echo '<td>' . htmlspecialchars(isset($row['name']) ? $row['name'] : '') . '</td>';
                echo '<td>' . htmlspecialchars(isset($row['address']) ? $row['address'] : '') . '</td>';
                echo '<td>' . htmlspecialchars(isset($row['phone']) ? $row['phone'] : '') . '</td>';
                echo '<td>' . htmlspecialchars(isset($row['email']) ? $row['email'] : '') . '</td>';
                echo '<td>' . htmlspecialchars(isset($row['occupation']) ? $row['occupation'] : '') . '</td>';
                echo '<td>' . htmlspecialchars(isset($row['dob']) ? $row['dob'] : '') . '</td>';
                echo '<td>' . htmlspecialchars(isset($row['age']) ? $row['age'] : '') . '</td>';
                echo '<td>' . htmlspecialchars(isset($row['gender']) ? $row['gender'] : '') . '</td>';
                echo '</tr>';
            }
        } else {
            echo '<tr><td colspan="9" style="text-align:center; padding:10px;">No records yet</td></tr>';
        }
        ?>
    </table>
</div>

 <div class="actions-row">
            <button type="button">New</button>
            <button type="button">Save</button>
            <button type="button">Modify</button>
            <button type="button">Delete</button>
            <button type="button">Search</button>
            <button type="button">Cancel</button>
            <button type="button">Close</button>
            <button type="button">Print</button>
            <button type="button">Print Form</button>
            <button type="button">View Form</button>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const navButtons = document.querySelectorAll('.nav-button');
            const tabContents = document.querySelectorAll('.tab-content');

            navButtons.forEach(button => {
                button.addEventListener('click', () => {
                    navButtons.forEach(btn => btn.classList.remove('active'));
                    tabContents.forEach(content => content.classList.remove('active'));

                    const tabId = button.getAttribute('data-tab');
                    document.getElementById(tabId).classList.add('active');
                    button.classList.add('active');
                });
            });
        });

        </script>

</body>
</html>
