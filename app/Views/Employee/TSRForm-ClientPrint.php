<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Technical Support Request Form</title>
  <style>
    body {
      font-family: "Times New Roman", serif;
      background: #fff;
      margin: 0;
      padding: 20px;
    }

    .form-container {
      width: 700px;
      margin: auto;
      border: 2px solid #000;
      padding: 10px;
    }

    .header {
      text-align: center;
      margin-bottom: 10px;
    }

    .header h1,
    .header h2,
    .header h3 {
      margin: 2px 0;
      font-size: 16px;
      font-weight: bold;
    }

    .header h3 {
      text-decoration: underline;
      margin-top: 10px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 14px;
    }

    td, th {
      border: 1px solid #000;
      padding: 6px;
      vertical-align: top;
    }

    .no-border {
      border: none !important;
    }

    .section-title {
      font-weight: bold;
      background: #f5f5f5;
    }

    .checkbox-group label {
      display: block;
      margin-bottom: 4px;
    }

    .checkbox-box {
      display: inline-block;
      width: 14px;
      height: 14px;
      border: 2px solid #000;
      margin-right: 6px;
      vertical-align: middle;
      -webkit-print-color-adjust: exact;
      print-color-adjust: exact;
    }

    .small {
      font-size: 12px;
    }

    .center {
      text-align: center;
    }

    .right {
      text-align: right;
    }

    .spacer {
      height: 80px;
    }

    .filled-text {
      font-weight: normal;
      padding: 2px;
      display: inline-block;
    }

    .footer-note {
      font-size: 11px;
      text-align: right;
      margin-top: 5px;
    }

    @media print {
      body {
        padding: 0;
      }
      .no-print {
        display: none;
      }
    }
  </style>
</head>
<body>

<div class="form-container">
  <div class="header">
    <h1>Philippine Information Agency</h1>
    <h2>Management Information Systems Division</h2>
    <h3>TECHNICAL SUPPORT REQUEST FORM</h3>
  </div>

  <table>
    <colgroup>
      <col style="width:22%">
      <col style="width:18%">
      <col style="width:20%">
      <col style="width:40%">
    </colgroup>
    <tr>
      <td colspan="4"><strong>Control Number</strong> <span class="filled-text"><?= $ticketIdFormatted ?></span></td>
    </tr>

    <tr>
      <td rowspan="2" colspan="2"><strong>Requestor's Information</strong> <br/><br/><span class="filled-text"><?= $ticket['requestor_name'] ?? 'N/A' ?></span></td>
      <td>Date/Time:<br/><span class="filled-text"><?= $dateReported ?></span></td>
      <td>Received by: <br/><span class="filled-text"><?= $acceptedByName ?></span></td>
    </tr>
    <tr>
      <td><span class="filled-text"><?= $ticket['position'] ?? 'N/A' ?></span></td>
      <td><span class="filled-text"><?= $ticket['division'] ?? 'N/A' ?></span></td>
    </tr>

    <tr>
      <td colspan="2">Name</td>
      <td colspan="1.33">Position</td>
      <td colspan="1.33">Division/Region</td>
    </tr>

    <tr>
      <td colspan="4" class="section-title">Category</td>
    </tr>
    <tr>
      <td colspan = "2" class="checkbox-group">
        <label><span class = "checkbox-box" style="<?= $categoryShade['HARDWARE'] ?>"></span> HARDWARE</label>
        <label><span class = "checkbox-box" style="<?= $categoryShade['SOFTWARE'] ?>"></span> SOFTWARE</label>
        <label><span class = "checkbox-box" style="<?= $categoryShade['NETWORK / CONNECTIVITY'] ?>"></span> NETWORK / CONNECTIVITY</label>
      </td>
      <td colspan="4" class="checkbox-group">
        <label><span class = "checkbox-box" style="<?= $categoryShade['PRINTERS'] ?>"></span> PRINTERS</label>
        <label><span class = "checkbox-box" style="<?= $categoryShade['APPLICATION SYSTEM'] ?>"></span> APPLICATION SYSTEM</label>
        <label><span class = "checkbox-box" style="<?= $categoryShade['OTHERS'] ?>"></span> OTHERS: _____________</label>
      </td>
    </tr>

    <tr>
      <td colspan="4"><strong>Category Details</strong> <span class="small">(e.g., hardware model / software / serial number, etc.)</span></td>
    </tr>
    <tr>
      <td colspan="4" style="height: 100px; vertical-align: top; white-space: pre-line;">
        <span class="filled-text">
          <?php
            $categoryName = strtoupper($ticket['category_name'] ?? '');
            // For HARDWARE(PC) - show Property Number, Serial Number, and PC Model
            if (strpos($categoryName, 'HARDWARE(PC)') !== false) {
                echo "Property Number: " . ($ticket['property_number'] ?? 'N/A') . "\n";
                echo "Serial Number: " . ($ticket['asset_serial_number'] ?? 'N/A') . "\n";
                echo "PC Model: " . ($ticket['asset_pc_model'] ?? 'N/A');
            }
            // For HARDWARE(LAPTOP) - show Property Number, Serial Number, and Laptop Model
            elseif (strpos($categoryName, 'HARDWARE(LAPTOP)') !== false) {
                echo "Property Number: " . ($ticket['property_number'] ?? 'N/A') . "\n";
                echo "Serial Number: " . ($ticket['asset_serial_number'] ?? 'N/A') . "\n";
                echo "Laptop Model: " . ($ticket['asset_laptop_model'] ?? 'N/A');
            }
            // For PRINTERS/SCANNERS - show only Property Number and Serial Number
            elseif (strpos($categoryName, 'PRINTERS') !== false || strpos($categoryName, 'SCANNERS') !== false) {
                echo "Property Number: " . ($ticket['property_number'] ?? 'N/A') . "\n";
                echo "Serial Number: " . ($ticket['asset_serial_number'] ?? 'N/A');
            } else {
                // For other categories, show the original category details
                echo $ticket['category_details'] ?? 'N/A';
            }
          ?>
        </span>
      </td>
    </tr>

    <tr>
      <td colspan="4" class="center"><strong>MISD Personnel use only</strong></td>
    </tr>
    <tr>
      <td>Assigned Staff</td>
      <td>Date</td>
      <td>Initial Response Time</td>
      <td rowspan="4">
        <strong>Source of Request</strong><br><br>
        <label><span class="checkbox-box" style="<?= $sourceShade['Walk-in'] ?>"></span> Walk-in</label><br>
        <label><span class="checkbox-box" style="<?= $sourceShade['Call'] ?>"></span> Call</label><br>
        <label><span class="checkbox-box" style="<?= $sourceShade['Email'] ?>"></span> Email</label><br>
        <label><span class="checkbox-box" style="<?= $sourceShade['Messaging'] ?>"></span> Messaging</label><br>
        <label><span class="checkbox-box" style="<?= $sourceShade['System'] ?>"></span> System</label><br>
      </td>
    </tr>
    <tr>
      <td><span class="filled-text"><?= $acceptedByName ?></span></td>
      <td><span class="filled-text"><?= isset($ticket['date_accepted']) && $ticket['date_accepted'] ? date('F d, Y', strtotime($ticket['date_accepted'])) : 'N/A' ?></span></td>
      <td><span class="filled-text"><?= isset($ticket['date_accepted']) && $ticket['date_accepted'] ? date('h:i A', strtotime($ticket['date_accepted'])) : 'N/A' ?></span></td>
    </tr>
    <tr>
      <td colspan="3"><strong>Problem Description:</strong></td>
    </tr>
    <tr>
      <td colspan="3" style="height:90px"><span class="filled-text"><?= $ticket['problem_description'] ?? 'N/A' ?></span></td>
    </tr>

    <tr>
      <td colspan="3"><strong>Action Taken</strong></td>
      <td colspan="2"><strong>Date & Time Resolved</strong></td>
    </tr>
    <tr>
      <td colspan="3" style="height: 80px; vertical-align: top;"><span class="filled-text"><?= $resolution['action_taken'] ?? 'N/A' ?></span></td>
      <td colspan="2"><span class="filled-text"><?= $dateResolved ?></span></td>
    </tr>
  </table>

  <div class="footer-note">Client Copy</div>
</div>

</body>
</html>
