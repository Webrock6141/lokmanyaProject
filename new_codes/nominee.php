<?php
session_start();
include('newVersion.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nominee Form</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background-color: #f4f4f4;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* Navigation Bar Styles */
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

    .nav-button a {
      display: block;
      padding: 10px 4px;
      text-decoration: none;
      color: #333;
      font-weight: bold;
    }

    .nav-button.active {
      background: #000;
    }

    .nav-button.active a {
      color: #fff;
    }

    /* Nominee Form Layout Styles */
    .image-form-layout {
      border: 1px solid #000;
      padding: 1rem;
      background-color: #fff;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      width: 100%;
      flex-grow: 1;
      box-sizing: border-box;
      padding-bottom: 20px;

      display: flex;
      flex-direction: column;
      align-items: center; /* ✅ center form block */
    }

    .form-area_nominee {
      flex-grow: 1;
      display: flex;
      flex-direction: column;
      padding: 20px;
      box-sizing: border-box;
      align-items: center; /* ✅ ensure centered */
    }

    .radio-selection_nominee {
      display: flex;
      justify-content: center;
      gap: 20px;
      margin-bottom: 1rem;
      padding-right: 20px;
    }

    /* Two-column grid layout */
    .image-form-grid {
      display: grid;
      grid-template-columns: 120px 250px 120px 250px; /* ✅ fixed widths */
      align-items: center;
      gap: 10px 15px;
      margin: 0 auto;        /* ✅ center the grid */
      max-width: 800px;      /* ✅ constrain total width */
    }

    .image-form-grid label {
      justify-self: end;
      font-size: 12px;
      font-weight: bold;
      text-align: right;
      padding-right: 5px;
    }

    .image-form-grid input,
    .image-form-grid select,
    .image-form-grid textarea {
      padding: 4px;
      font-size: 12px;
      border: 1px solid #ccc;
      box-sizing: border-box;
      width: 100%;   /* ✅ take full cell width (250px) */
    }

    /* Button cell */
    .image-form-grid .button-cell {
      grid-column: 1 / span 4; 
      display: flex;
      justify-content: center;
      margin-bottom: 15px;
    }

    .photo-signature-btn {
      background-color:#313131;
      color: #fff;
      border: none;
      text-align: center;
      font-weight: bold;
      font-size: 12px;
      cursor: pointer;
      width: 150px;
      padding: 8px;
    }

    /* Relationship full width */
    .image-form-grid .relationship-label {
      grid-column: 1 / 2;
      text-align: right;
    }

    .image-form-grid .relationship-input {
      grid-column: 2 / 5;
      width: 100%;  /* ✅ span across and centered */
      max-width: 600px;
    }

    /* Actions Buttons at the Bottom */
    .actions-row {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 8px;
      padding: 10px;
      border-top: 1px solid #ccc;
      margin-top: 30px;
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

  </style>
</head>
<body>

  <div class="top-nav">
    <button class="nav-button ac_holder_info"> <a href="acc.php">A/c Holder's Information</a> </button>
    <button class="nav-button active nominee_details"> <a href="nominee.php">Nominee Details</a></button>
    <button class="nav-button joint_holder_details"> <a href="joinholder.php">Joint Holder's Details</a> </button>
    <button class="nav-button introduced_by"><a href="introduceby.php">Introduced By</a> </button>
    <button class="nav-button guardian_details"><a href="guardians.php">Guardian's Details</a></button>
    <button class="nav-button operator_details"><a href="">Operator Details</a></button>
  </div>

  <div id="nominee_details" class="tab-content_nominee active">
    <div class="form-area_nominee">
      <div class="image-form-layout">
        <div class="radio-selection_nominee">
          <label><input type="radio" name="customer_id_option" value="with_id" checked> With Customer ID</label>
          <label><input type="radio" name="customer_id_option" value="without_id"> Without Customer ID</label>
        </div>

        <div class="image-form-grid">
          <div class="button-cell">
            <button type="button" class="photo-signature-btn">Photo/Signature</button>
          </div>

          <!-- Row 1 -->
          <label for="customer_id">Customer ID</label>
          <input type="text" id="customer_id" name="customer_id">

          <label for="name">Name</label>
          <input type="text" id="name" name="name">

          <!-- Row 2 -->
          <label for="address">Address</label>
          <textarea id="address" name="address" rows="2"></textarea>

          <label for="phone_number">Phone Number</label>
          <input type="text" id="phone_number" name="phone_number" placeholder="+91 1234567890">

          <!-- Row 3 -->
          <label for="age">Age</label>
          <input type="text" id="age" name="age">

          <label for="gender">Gender</label>
          <select id="gender" name="gender">
            <option>Select</option>
            <option>Male</option>
            <option>Female</option>
            <option>Other</option>
          </select>

          <!-- Row 4 -->
          <label for="relationship" class="relationship-label">Relationship with A/C Holder</label>
          <input type="text" id="relationship" name="relationship" class="relationship-input">
        </div>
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
</body>
</html>
