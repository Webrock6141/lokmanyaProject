<?php
session_start();
include('newVersion.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Creation</title>
    <style>
        /* Base Styles & Full-Screen Layout */
        html, body {
            height: 100%;
            margin: 0;
            font-family: Arial, sans-serif;
            background: #e9e9e9;
            display: flex;
            flex-direction: column;
        }

        .main-container {
            width: 100%;
            display: flex;
            flex-direction: column;
            border: 1px solid #333;
            background: #fff;
            padding: 0.5rem;
            box-sizing: border-box;
            flex-grow: 1;
            overflow: hidden;
        }

        /* The overall header section at the very top */
        .page-header {
            background-color: #f1f1f1;
            padding: 10px 20px;
            border-bottom: 1px solid #000;
        }

        .page-header h1 {
            font-size: 12px;
            margin: 0;
            font-weight: bold;
        }

        /* The navigation bar containing the tabs */
       .top-nav {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    border-bottom: 1px solid #444;
    margin-bottom: 0.5rem;
    padding-bottom: 1rem;
}

.nav-button {
    /* To make the button act as a container for the link */
    flex: 1 1 auto;
    padding: 0.1rem; /* Adjust padding as needed for the container */
    background: #e0e0e0;
    font-weight: bold;
    cursor: pointer;
    font-size: 12px;
    white-space: nowrap;
    margin: 0.1rem;
    transition: background-color 0.3s, color 0.3s;
    border: none;
}

.nav-button a {
    /* Styling for the link itself */
    display: block; /* Makes the link fill the button area */
    padding: 10px 4px; /* Padding for the link text */
    text-decoration: none; /* Removes underline */
    color: #333;
    font-weight: bold;
}

.nav-button.active {
    background: #000;
    color: #fff;
}

.nav-button.active a {
    color: #fff;
}

        /* Main Form & Tabs Content Area */
        .form-content-area {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            margin-top: -1px;
        }

        .form-area {
            padding: 15px 20px;
            height: 100%;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .form-border {
            border: none;
            padding: 0;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        /* Tab Content Containers */
        .tab-content {
            display: none;
            flex-grow: 1;
            overflow: hidden;
        }

        .tab-content.active {
            display: block;
        }

        /* Form Layout (Horizontal & Grid) */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px 20px;
            flex-grow: 1;
            overflow-y: auto;
            padding-bottom: 10px;
        }

        .column {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-left: 10px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        /* New Style for the bordered row */
        .bordered-row {
            display: flex;
            flex-direction: row;
            align-items: center;
            gap: 20px;
            border: 1px solid #ccc;
            padding: 5px;
            /* border-radius: 4px; */
            width: 400px;
        }

        .bordered-row .form-group {
            flex-direction: row; /* This is the key change */
            align-items: center;
            width: 250px;
            gap: 5px;
            margin: 0;
        }

        label {
            font-size: 12px;
            margin-bottom: 0; /* Changed to 0 for row layout */
            white-space: nowrap;
            font-weight: bold;
            
        }

        input[type="text"],
        select,
        textarea {
            width: 60%;
            padding: 4px;
            font-size: 0.8rem;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        .row-group {
            display: flex;
            gap: 5px;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .radio-options {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }

        .radio-options label {
            display: flex;
            align-items: center;
            gap: 3px;
            font-weight: normal;
        }

        .header-buttons {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-bottom: 5px;
            margin-right: 5%; 
        }

        .header-buttons button {
            padding: 6px 10px;
            font-size: 12px;
            border: none;
        }

        .kyc-button, .photo-button {
            background-color: #313131;
            color: #fff;
        }
        
        .horizontal-fields {
            display: flex;
            gap: 3px;
            width: 75%;
        }

        .horizontal-fields input {
            flex: 1;
        }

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
        .formtype1 {
            margin-bottom: 20px;
        }

        
    </style>
</head>
<body>
    <div class="main-container">
        <div class="top-nav">
            <button class="nav-button active ac_holder_info"> <a href="acc.php">A/c Holder's Information</a> </button>
            <button class="nav-button nominee_details"> <a href="nominee.php">Nominee Details</a></button>
            <button class="nav-button joint_holder_details"> <a href="joinholder.php">Joint Holder's Details</a> </button>
            <button class="nav-button introduced_by"><a href="introduceby.php">Introduced By</a> </button>
            <button class="nav-button guardian_details"><a href="guardians.php">Guardian's Details</a></button>
            <button class="nav-button operator_details"><a href="">Operator Details</a></button>
        </div>

        <div class="form-content-area">
            <div class="page-header">
                <h1>Account Creation</h1>
            </div>
            
            <div id="ac_holder_info" class="tab-content active">
                <div class="form-area">
                    <div class="header-buttons">
                        <button class="photo-button">Photo Signature</button>
                        <button class="kyc-button">KYC Doc</button>
                    </div>
                    <form class="form-border">
                        <div class="form-grid">
                            <div class="column">
                                <div class="row-group">
                                    <div class="form-group" style="flex: 1;">
                                        <label for="ac_opening">*A/c Opening</label>
                                        <select id="ac_opening" name="ac_opening">
                                            <option>Fixed Deposit</option>
                                            <option>Savings Account</option>
                                        </select>
                                    </div>
                                    <div class="radio-options">
                                        <label><input type="radio" name="opening_type" value="fresh" checked> Fresh</label>
                                        <label><input type="radio" name="opening_type" value="renew"> Renew</label>
                                        <label><input type="radio" name="opening_type" value="others"> Others</label>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="share_type">Share Type</label>
                                    <select id="share_type" name="share_type">
                                        <option>Select</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="form_id">*Form Id</label>
                                    <input type="text" id="form_id" name="form_id" placeholder="[Enter]">
                                </div>
                                <div class="form-group">
                                    <label for="opening_date">Opening Date</label>
                                    <input type="text" id="opening_date" name="opening_date" value="23-Sep-2025">
                                </div>
                                <div class="form-group">
                                    <label for="customer_id">*Customer Id</label>
                                    <input type="text" id="customer_id" name="customer_id" placeholder="[Enter]">
                                </div>
                                <div class="form-group" style="flex-direction: row; align-items: center; gap: 5px;">
                                    <label>Domestic Deposit to Staff</label>
                                    <input type="checkbox" style="width: auto; height: auto;">
                                </div>
                                <div class="form-group">
                                    <label for="cust_status">*Customer Status</label>
                                    <select id="cust_status" name="cust_status">
                                        <option>Select</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="account_no">Account No</label>
                                    <input type="text" id="account_no" name="account_no" value="999030872">
                                </div>
                                <div class="form-group">
                                    <label for="fd_type">*FD Type</label>
                                    <select id="fd_type" name="fd_type">
                                        <option>-----Select-----</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="deposit_period">*Deposit Period</label>
                                    <div class="horizontal-fields" style="width: 60%;">
                                        <input type="text" placeholder="YYYY">
                                        <input type="text" placeholder="MM">
                                        <input type="text" placeholder="DD">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="rate_of_interest">Rate of Interest</label>
                                    <input type="text" id="rate_of_interest" name="rate_of_interest">
                                </div>
                                <div class="form-group">
                                    <label for="deposit_amount">*Deposit Amount</label>
                                    <input type="text" id="deposit_amount" name="deposit_amount" placeholder="[Enter]">
                                </div>
                                <div class="form-group">
                                    <label for="interest_amount">Interest Amount</label>
                                    <input type="text" id="interest_amount" name="interest_amount">
                                </div>
                                <div class="form-group, formtype1">
                                    <label for="fd_type1">*Are you willing to donate to our NGO</label>
                                    <select id="fd_type1" name="fd_type">
                                        <option>-----Select-----</option>
                                    </select>
                                </div>
                            </div>

                            <div class="column">
                                <div class="row-group">
                                    <div class="form-group" style="flex: 1;">
                                        <label for="share_ac_no">Share A/c No</label>
                                        <input type="text" id="share_ac_no" name="share_ac_no" value="9990172">
                                    </div>
                                    <div class="form-group" style="flex: 1;">
                                        <label for="dma_no">DMA</label>
                                        <select id="dma_no" name="dma_no">
                                            <option>Select</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group" >
                                    <label for="name">Name</label>
                                    <input type="text" id="name" name="name" placeholder="[Enter]">
                                </div>
                                <div class="form-group" style="flex-direction: row; align-items: center; gap: 5px;">
                                    <label for="emp_security_fd">Emp.Security FD</label>
                                    <input type="checkbox" id="emp_security_fd" name="emp_security_fd" style="width: auto; height: auto;">
                                </div>
                                <div class="form-group">
                                    <label for="phone_no">Phone No.</label>
                                    <input type="text" id="phone_no" name="phone_no">
                                </div>
                                <div class="form-group">
                                    <label for="dob">Date of Birth</label>
                                    <div class="horizontal-fields" style="width: 60%;">
                                        <input type="text" placeholder="DD">
                                        <input type="text" placeholder="MM">
                                        <input type="text" placeholder="YYYY">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="age">Age</label>
                                    <input type="text" id="age" name="age">
                                </div>
                                <div class="form-group">
                                    <label for="major_minor">Major / Minor</label>
                                    <input type="text" id="major_minor" name="major_minor">
                                </div>
                                <div class="form-group">
                                    <label for="gender">Gender</label>
                                    <input type="text" id="gender" name="gender">
                                </div>
                                
                                <div class="bordered-row" style="width: 60%;">
                                    <div class="form-group">
                                        <label for="senior_citizen">Senior Citizen</label>
                                        <input type="checkbox" id="senior_citizen" name="senior_citizen">
                                    </div>
                                    <div class="form-group">
                                        <label for="bulk_deposit">Bulk Deposit</label>
                                        <input type="checkbox" id="bulk_deposit" name="bulk_deposit">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="ac_status">*A/c Status</label>
                                    <select id="ac_status" name="ac_status">
                                        <option>Select</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="interest_on_maturity">Interest on maturity</label>
                                    <select id="interest_on_maturity" name="interest_on_maturity">
                                        <option>Select</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="int_transfer_ac">Interest Transfer A/c Type & No.</label>
                                    <select id="int_transfer_ac" name="int_transfer_ac">
                                        <option>Select</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="receipt_no">*Receipt No</label>
                                    <input type="text" id="receipt_no" name="receipt_no">
                                </div>
                            </div>

                            <div class="column">
                                <div class="form-group">
                                    <label for="executive">Executive</label>
                                    <input type="text" id="executive" name="executive" value="LWA">
                                </div>
                                <div class="form-group">
                                    <label for="address">Address</label>
                                    <textarea id="address" name="address" rows="3" style="width: 60%;"></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="maturity_date">Maturity Date</label>
                                    <input type="text" id="maturity_date" name="maturity_date">
                                </div>
                                <div class="form-group">
                                    <label for="pan_no">PAN No.</label>
                                    <input type="text" id="pan_no" name="pan_no">
                                </div>
                                <div class="form-group">
                                    <label for="aadhaar_no">Aadhaar No</label>
                                    <input type="text" id="aadhaar_no" name="aadhaar_no">
                                </div>
                                <div class="form-group">
                                    <label for="int_calc_type">Int. Calc. Type and Posting Type</label>
                                    <input type="text" id="int_calc_type" name="int_calc_type">
                                </div>
                                <div class="form-group">
                                    <label for="operation">*Operation</label>
                                    <select id="operation" name="operation">
                                        <option>Select</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="ac_no">A/C No.</label>
                                    <input type="text" id="ac_no" name="ac_no" placeholder="[Enter]">
                                </div>
                                <div class="form-group">
                                    <label for="ac_holder_name">A/c Holder Name</label>
                                    <input type="text" id="ac_holder_name" name="ac_holder_name">
                                </div>
                                <div class="form-group">
                                    <label for="scroll_date">Scroll Date</label>
                                    <input type="text" id="scroll_date" name="scroll_date" value="23-Sep-2025">
                                </div>
                                <div class="form-group">
                                    <label for="maturity_alert">Maturity Alert</label>
                                    <select id="maturity_alert" name="maturity_alert">
                                        <option>Select</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="auto_renewal">Auto Renewal</label>
                                    <select id="auto_renewal" name="auto_renewal">
                                        <option>Select</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="particular">Particular</label>
                                    <input type="text" id="particular" name="particular" style="margin-bottom: 20px;">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

         
            
            <div id="joint_holder_details" class="tab-content">
                <div class="form-area">
                    <h2>Joint Holder's Details</h2>
                    <p>Content for Joint Holder's Details goes here...</p>
                </div>
            </div>
            
            <div id="introduced_by" class="tab-content">
                <div class="form-area">
                    <h2>Introduced By</h2>
                    <p>Content for Introduced By details goes here...</p>
                </div>
            </div>

            <div id="guardian_details" class="tab-content">
                <div class="form-area">
                    <h2>Guardian's Details</h2>
                    <p>Content for Guardian's Details goes here...</p>
                </div>
            </div>

            <div id="operator_details" class="tab-content">
                <div class="form-area">
                    <h2>Operator Details</h2>
                    <p>Content for Operator Details goes here...</p>
                </div>
            </div>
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