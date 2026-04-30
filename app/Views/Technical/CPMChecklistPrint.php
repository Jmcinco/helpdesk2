<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Computer Preventive Maintenance Checklist - Print</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Source+Serif+4:wght@400;600;700&family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet"/>
  <style>
    :root {
      --ink: #1a1a2e;
      --rule: #c8c8d8;
      --header-bg: #f5f5f8;
      --accent: #2c2c6c;
      --light-rule: #e4e4ee;
    }

    * { box-sizing: border-box; }

    body {
      background: #d6d6e0;
      font-family: 'IBM Plex Sans', sans-serif;
      font-size: 12px;
      color: var(--ink);
      display: flex;
      justify-content: center;
      align-items: flex-start;
      min-height: 100vh;
      padding: 32px 16px;
    }

    .form-wrapper {
      background: #fff;
      width: 100%;
      max-width: 680px;
      padding: 36px 40px 32px;
      box-shadow: 0 4px 32px rgba(30,30,80,0.18), 0 1px 4px rgba(30,30,80,0.08);
      border: 1px solid #bbb;
    }

    /* ── Header ── */
    .form-header {
      text-align: center;
      margin-bottom: 18px;
      font-family: 'Source Serif 4', serif;
    }
    .form-header p {
      margin: 0;
      line-height: 1.5;
    }
    .form-header .agency { font-weight: 700; font-size: 13px; }
    .form-header .division { font-size: 12px; }
    .form-header .doc-title {
      font-weight: 700;
      font-size: 14px;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      margin-top: 2px;
    }

    /* ── Outer border table ── */
    .checklist-table {
      width: 100%;
      border-collapse: collapse;
      border: 1.5px solid var(--ink);
    }

    .checklist-table td,
    .checklist-table th {
      border: 1px solid var(--ink);
      padding: 5px 8px;
      vertical-align: middle;
    }

    /* ── Control Number / Date row ── */
    .row-control .label-cell {
      font-weight: 700;
      font-size: 11.5px;
      width: 55%;
    }
    .row-control .date-label {
      font-weight: 700;
      font-size: 11.5px;
    }
    .row-control input[type="text"],
    .row-control input[type="date"] {
      border: none;
      outline: none;
      font-family: inherit;
      font-size: 11.5px;
      margin-left: 4px;
      background: transparent;
      color: var(--ink);
    }

    /* ── Property Number rows ── */
    .row-property th {
      font-weight: 600;
      font-size: 10.5px;
      text-align: center;
      background: var(--header-bg);
      width: 33.33%;
    }
    .row-property-inputs td {
      text-align: center;
      padding: 8px;
    }
    .row-property-inputs .filled-value {
      font-size: 11.5px;
    }

    /* ── Checklist items ── */
    .item-row td:first-child {
      font-weight: 500;
      font-size: 11px;
      padding-left: 16px;
      background: var(--header-bg);
    }
    .item-row td.text-input {
      text-align: left;
      padding-left: 6px;
    }
    .item-row input[type="text"] {
      border: none;
      outline: none;
      width: 100%;
      font-size: 10.5px;
      background: transparent;
      color: var(--ink);
    }

    /* ── Radio button area ── */
    .radio-cell {
      text-align: center;
      width: 20%;
      font-size: 10px;
    }
    .radio-cell input[type="radio"] {
      margin-right: 3px;
    }

    /* ── Speed input rows ── */
    .speed-row td:first-child {
      font-size: 11px;
      font-weight: 500;
      background: var(--header-bg);
      padding-left: 16px;
    }
    .speed-row input {
      border: none;
      outline: none;
      width: 100%;
      font-size: 10.5px;
      background: transparent;
      color: var(--ink);
    }

    /* ── Address & MAC rows ── */
    .address-row td:first-child {
      font-weight: 500;
      font-size: 11px;
      background: var(--header-bg);
      padding-left: 16px;
    }
    .address-row input {
      border: none;
      outline: none;
      width: 100%;
      font-size: 10.5px;
      background: transparent;
      color: var(--ink);
    }

    /* ── Device label row ── */
    .device-label-row td {
      font-weight: 700;
      font-size: 11.5px;
      background: var(--light-rule);
    }
    .device-row td:first-child {
      font-weight: 500;
      font-size: 11px;
      background: var(--header-bg);
      padding-left: 16px;
    }
    .device-row input {
      border: none;
      outline: none;
      width: 100%;
      font-size: 10.5px;
      background: transparent;
      color: var(--ink);
    }

    /* ── Findings & Recommendations ── */
    .findings-label-row td {
      font-weight: 700;
      font-size: 11.5px;
      background: var(--light-rule);
    }
    .findings-body-row textarea {
      width: 100%;
      min-height: 72px;
      border: none;
      outline: none;
      font-size: 10.5px;
      font-family: inherit;
      resize: vertical;
      background: transparent;
      color: var(--ink);
      padding: 4px;
    }

    /* ── Signature row ── */
    .signature-row {
      border-top: 1.5px solid var(--ink);
    }
    .signature-row td {
      text-align: center;
      padding: 10px 6px;
    }
    .sig-container {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 2px;
    }
    .date-block {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 2px;
    }
    .date-block input {
      border: none;
      border-bottom: 1px solid #666;
      outline: none;
      width: 100%;
      text-align: center;
      font-family: inherit;
      font-size: 11px;
      background: transparent;
      color: var(--ink);
    }
    .date-block .sig-label {
      font-size: 9.5px;
      color: #555;
      margin-top: 2px;
    }

    /* ── Form number footer ── */
    .form-footer {
      text-align: right;
      font-size: 10px;
      color: #555;
      margin-top: 8px;
      font-family: 'IBM Plex Sans', sans-serif;
    }

    /* Print Button */
    .print-button-container {
      text-align: center;
      margin-bottom: 20px;
    }
    .btn-print {
      background: #2c2c6c;
      color: white;
      border: none;
      padding: 10px 24px;
      font-size: 14px;
      border-radius: 6px;
      cursor: pointer;
      box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    }
    .btn-print:hover {
      background: #1a1a4a;
    }

    .filled-value {
      font-weight: 600;
      color: var(--ink);
    }

    @media print {
      body { background: #fff; padding: 0; }
      .form-wrapper { box-shadow: none; border: none; max-width: 100%; }
      .print-button-container { display: none; }
    }
  </style>
</head>
<body>

<div class="print-button-container">
  <button onclick="window.print()" class="btn-print">🖨️ Print Checklist</button>
</div>

<div class="form-wrapper">

  <!-- Header -->
  <div class="form-header">
    <p class="agency">Philippine Information Agency</p>
    <p class="division">Management Information Systems Division</p>
    <p class="doc-title">Computer Preventive Maintenance Checklist</p>
  </div>

  <!-- Main Table -->
  <table class="checklist-table">

    <!-- Control Number / Date -->
    <tr class="row-control">
      <td class="label-cell" colspan="2" style="width:55%">
        <strong>Control Number:</strong>
        <span class="filled-value"><?= esc($checklist['control_number'] ?? 'N/A') ?></span>
      </td>
      <td class="date-label" style="width:45%">
        <strong>Date:</strong>
        <span class="filled-value"><?= esc($checklist['inspection_date'] ?? 'N/A') ?></span>
      </td>
    </tr>

    <!-- Property Numbers -->
    <tr class="prop-row">
      <td>Computer Property Number:</td>
      <td colspan="2"><span class="filled-value"><?= esc($checklist['computer_property_number'] ?? 'N/A') ?></span></td>
    </tr>
    <tr class="prop-row">
      <td>Printer Property Number:</td>
      <td colspan="2"><span class="filled-value"><?= esc($checklist['printer_property_number'] ?? 'N/A') ?></span></td>
    </tr>
    <tr class="prop-row">
      <td>Scanner Property Number:</td>
      <td colspan="2"><span class="filled-value"><?= esc($checklist['scanner_property_number'] ?? 'N/A') ?></span></td>
    </tr>
    <tr class="prop-row">
      <td>Computer Hostname:</td>
      <td colspan="2"><span class="filled-value"><?= esc($checklist['computer_hostname'] ?? 'N/A') ?></span></td>
    </tr>

    <!-- Physical Condition -->
    <tr class="item-row">
      <td>Physical Condition of Computer Unit:</td>
      <td class="radio-cell">
        <?= (!empty($checklist['physical_condition']) && $checklist['physical_condition'] === 'Good') ? '☑ Good' : '☐ Good' ?>
      </td>
      <td class="radio-cell">
        <?= (!empty($checklist['physical_condition']) && $checklist['physical_condition'] === 'Not Good') ? '☑ Not Good' : '☐ Not Good' ?>
      </td>
    </tr>

    <!-- Login to System -->
    <tr class="item-row">
      <td>Login to System:</td>
      <td class="radio-cell">
        <?= (!empty($checklist['login_system']) && $checklist['login_system'] === 'Successful') ? '☑ Successful' : '☐ Successful' ?>
      </td>
      <td class="radio-cell">
        <?= (!empty($checklist['login_system']) && $checklist['login_system'] === 'Failed') ? '☑ Failed' : '☐ Failed' ?>
      </td>
    </tr>

    <!-- Startup Programs -->
    <tr class="item-row">
      <td>Startup Programs:</td>
      <td class="radio-cell">
        <?= (!empty($checklist['startup_programs']) && $checklist['startup_programs'] === 'Normal') ? '☑ Normal' : '☐ Normal' ?>
      </td>
      <td class="radio-cell">
        <?= (!empty($checklist['startup_programs']) && $checklist['startup_programs'] === 'Slow') ? '☑ Slow' : '☐ Slow' ?>
      </td>
    </tr>

    <!-- Hard Drive Condition -->
    <tr class="item-row">
      <td>Hard Drive Condition:</td>
      <td class="radio-cell">
        <?= (!empty($checklist['hard_drive_condition']) && $checklist['hard_drive_condition'] === 'Good') ? '☑ Good' : '☐ Good' ?>
      </td>
      <td class="radio-cell">
        <?= (!empty($checklist['hard_drive_condition']) && $checklist['hard_drive_condition'] === 'Not Good') ? '☑ Not Good' : '☐ Not Good' ?>
      </td>
    </tr>

    <!-- Hard Drive Status -->
    <tr class="item-row">
      <td>Hard Drive Status:</td>
      <td class="text-input" colspan="2"><span class="filled-value"><?= esc($checklist['hard_drive_status'] ?? 'N/A') ?></span></td>
    </tr>

    <!-- Backup Data -->
    <tr class="item-row">
      <td>Backup Data:</td>
      <td class="radio-cell">
        <?= (!empty($checklist['backup_data']) && $checklist['backup_data'] === 'Yes') ? '☑ Yes' : '☐ Yes' ?>
      </td>
      <td class="radio-cell">
        <?= (!empty($checklist['backup_data']) && $checklist['backup_data'] === 'No') ? '☑ No' : '☐ No' ?>
      </td>
    </tr>

    <!-- System Update -->
    <tr class="item-row">
      <td>System Update:</td>
      <td class="radio-cell">
        <?= (!empty($checklist['system_update']) && $checklist['system_update'] === 'Updated') ? '☑ Updated' : '☐ Updated' ?>
      </td>
      <td class="radio-cell">
        <?= (!empty($checklist['system_update']) && $checklist['system_update'] === 'Not Updated') ? '☑ Not Updated' : '☐ Not Updated' ?>
      </td>
    </tr>

    <!-- PMIS Accessible -->
    <tr class="item-row">
      <td>PMIS Accessible:</td>
      <td class="radio-cell">
        <?= (!empty($checklist['pmis_accessible']) && $checklist['pmis_accessible'] === 'Yes') ? '☑ Yes' : '☐ Yes' ?>
      </td>
      <td class="radio-cell">
        <?= (!empty($checklist['pmis_accessible']) && $checklist['pmis_accessible'] === 'No') ? '☑ No' : '☐ No' ?>
      </td>
    </tr>

    <!-- Office Productivity Tool -->
    <tr class="item-row">
      <td>Office Productivity Tool:</td>
      <td class="radio-cell">
        <?= (!empty($checklist['office_productivity_tool']) && $checklist['office_productivity_tool'] === 'Available') ? '☑ Available' : '☐ Available' ?>
      </td>
      <td class="radio-cell">
        <?= (!empty($checklist['office_productivity_tool']) && $checklist['office_productivity_tool'] === 'Not Available') ? '☑ Not Available' : '☐ Not Available' ?>
      </td>
    </tr>

    <!-- Time Sync -->
    <tr class="item-row">
      <td>Time Sync:</td>
      <td class="radio-cell">
        <?= (!empty($checklist['time_sync']) && $checklist['time_sync'] === 'Synced') ? '☑ Synced' : '☐ Synced' ?>
      </td>
      <td class="radio-cell">
        <?= (!empty($checklist['time_sync']) && $checklist['time_sync'] === 'Not Synced') ? '☑ Not Synced' : '☐ Not Synced' ?>
      </td>
    </tr>

    <!-- LAN Speed -->
    <tr class="speed-row">
      <td>LAN Speed (Mbps):</td>
      <td colspan="2"><span class="filled-value"><?= esc($checklist['lan_speed'] ?? 'N/A') ?></span></td>
    </tr>

    <!-- WiFi Speed -->
    <tr class="speed-row">
      <td>WiFi Speed (Mbps):</td>
      <td colspan="2"><span class="filled-value"><?= esc($checklist['wifi_speed'] ?? 'N/A') ?></span></td>
    </tr>

    <!-- MAC Address LAN -->
    <tr class="address-row">
      <td>MAC Address (LAN):</td>
      <td colspan="2"><span class="filled-value"><?= esc($checklist['mac_address_lan'] ?? 'N/A') ?></span></td>
    </tr>

    <!-- MAC Address WiFi -->
    <tr class="address-row">
      <td>MAC Address (WiFi):</td>
      <td colspan="2"><span class="filled-value"><?= esc($checklist['mac_address_wifi'] ?? 'N/A') ?></span></td>
    </tr>

    <!-- IP Address LAN -->
    <tr class="address-row">
      <td>IP Address (LAN):</td>
      <td colspan="2"><span class="filled-value"><?= esc($checklist['ip_address_lan'] ?? 'N/A') ?></span></td>
    </tr>

    <!-- IP Address WiFi -->
    <tr class="address-row">
      <td>IP Address (WiFi):</td>
      <td colspan="2"><span class="filled-value"><?= esc($checklist['ip_address_wifi'] ?? 'N/A') ?></span></td>
    </tr>

    <!-- Connected Devices -->
    <tr class="device-label-row">
      <td colspan="3"><strong>Connected Devices (if any):</strong></td>
    </tr>
    <tr class="device-row">
      <td class="device-name">Printer:</td>
      <td colspan="2"><span class="filled-value"><?= esc($checklist['printer_connected'] ?? 'N/A') ?></span></td>
    </tr>
    <tr class="device-row">
      <td class="device-name">Scanner:</td>
      <td colspan="2"><span class="filled-value"><?= esc($checklist['scanner_connected'] ?? 'N/A') ?></span></td>
    </tr>

    <!-- Findings and Recommendations -->
    <tr class="findings-label-row">
      <td colspan="3"><strong>Findings and Recommendations:</strong></td>
    </tr>
    <tr class="findings-body-row">
      <td colspan="3"><div style="padding: 8px; min-height: 60px; white-space: pre-wrap;"><?= esc($checklist['findings_recommendations'] ?? 'No findings or recommendations provided.') ?></div></td>
    </tr>

    <!-- Signature Row -->
    <tr class="signature-row">
      <td colspan="2">
        <div class="sig-container">
          <div style="min-height:32px; border-bottom:1px solid #666; width:80%; margin-bottom:4px;"></div>
          <div style="font-size:10px; font-weight:600;">Inspected by:</div>
          <div style="font-size:10px; margin-top:2px;"><?= esc($inspectorName) ?></div>
        </div>
      </td>
      <td>
        <div class="date-block">
          <div style="min-height:32px; border-bottom:1px solid #666; width:80%; margin-bottom:4px;"></div>
          <div class="sig-label">Date</div>
        </div>
      </td>
    </tr>

    <tr class="signature-row">
      <td colspan="2">
        <div class="sig-container">
          <div style="min-height:32px; border-bottom:1px solid #666; width:80%; margin-bottom:4px;"></div>
          <div style="font-size:10px; font-weight:600;">Noted by (End User):</div>
          <div style="font-size:10px; margin-top:2px;"><?= esc($endUserName) ?></div>
        </div>
      </td>
      <td>
        <div class="date-block">
          <div style="min-height:32px; border-bottom:1px solid #666; width:80%; margin-bottom:4px;"></div>
          <div class="sig-label">Date</div>
        </div>
      </td>
    </tr>

  </table>

  <!-- Form Footer -->
  <div class="form-footer">
    PIA MISD CPM Form – Rev. 2024
  </div>

</div>

</body>
</html>
