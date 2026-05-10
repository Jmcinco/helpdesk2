<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Computer Preventive Maintenance Checklist</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link
    href="https://fonts.googleapis.com/css2?family=Source+Serif+4:wght@400;600;700&family=IBM+Plex+Sans:wght@400;500;600&display=swap"
    rel="stylesheet" />
  <style>
    :root {
      --ink: #1a1a2e;
      --header-bg: #f5f5f8;
    }

    * {
      box-sizing: border-box;
    }

    body {
      background: #d6d6e0;
      font-family: 'IBM Plex Sans', sans-serif;
      font-size: 12px;
      color: var(--ink);
      display: flex;
      flex-direction: column;
      align-items: center;
      min-height: 100vh;
      padding: 20px 16px;
    }

    .print-button-container {
      text-align: center;
      margin-bottom: 16px;
    }

    .btn-print {
      background: #2c2c6c;
      color: white;
      border: none;
      padding: 10px 24px;
      font-size: 14px;
      border-radius: 6px;
      cursor: pointer;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    }

    .btn-print:hover {
      background: #1a1a4a;
    }

    .form-wrapper {
      background: #fff;
      width: 100%;
      max-width: 800px;
      padding: 20px 28px 16px;
      box-shadow: 0 4px 32px rgba(30, 30, 80, 0.18), 0 1px 4px rgba(30, 30, 80, 0.08);
      border: 1px solid #bbb;
    }

    .form-header {
      text-align: center;
      margin-bottom: 10px;
      font-family: 'Source Serif 4', serif;
    }

    .form-header p { margin: 0; line-height: 1.35; }
    .form-header .agency { font-weight: 700; font-size: 13px; }
    .form-header .division { font-size: 12px; }
    .form-header .doc-title {
      font-weight: 700;
      font-size: 13.5px;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      margin-top: 1px;
    }

    .checklist-table {
      width: 100%;
      border-collapse: collapse;
      border: 1.5px solid var(--ink);
    }

    .checklist-table td,
    .checklist-table th {
      border: 1px solid var(--ink);
      padding: 3px 7px;
      vertical-align: middle;
    }

    .row-control .label-cell { font-weight: 700; font-size: 11px; width: 55%; }
    .row-control .date-label { font-weight: 700; font-size: 11px; }
    .row-control input[type="text"],
    .row-control input[type="date"] {
      border: none; outline: none; width: 100%; font-family: inherit; font-size: 11px;
    }

    .row-property th {
      font-weight: 600; font-size: 10px; text-align: center;
      background: var(--header-bg); width: 33.33%;
    }
    .row-property-inputs td { text-align: center; }
    .row-property-inputs input {
      border: none; border-bottom: 1px solid #999; outline: none;
      width: 80%; text-align: center; font-family: inherit; font-size: 11px;
    }

    .section-header td {
      background: var(--header-bg); font-weight: 700;
      font-size: 11.5px; text-align: center; padding: 4px 7px;
    }

    .particulars-row td { font-size: 11px; padding: 3px 7px; }
    .particulars-row .remarks-cell { border-left: 1px solid var(--ink); }
    .particulars-row input[type="text"] {
      border: none; outline: none; width: 100%; font-family: inherit; font-size: 11px;
    }

    .network-row td { font-size: 11px; padding: 3px 7px; }
    .network-label { font-weight: 500; }
    .network-options {
      display: flex; justify-content: space-evenly; align-items: center; gap: 12px; padding: 1px 6px;
    }
    .network-options label {
      display: flex; align-items: center; gap: 4px; font-size: 11px; cursor: pointer; white-space: nowrap;
    }

    .sub-row td { font-size: 10.5px; padding: 3px 7px; }
    .sub-row .sub-label { font-weight: 500; }
    .sub-row .sub-inputs { display: flex; justify-content: space-around; gap: 10px; }
    .sub-row .sub-inputs input {
      border: none; border-bottom: 1px solid #999; outline: none;
      width: 48%; min-width: 100px; font-family: inherit; font-size: 10.5px; text-align: center;
    }

    .device-label-row td { font-weight: 700; font-size: 11px; padding: 3px 7px; }
    .device-row td { font-size: 11px; padding: 3px 7px 3px 20px; }
    .device-row .device-name { font-weight: 500; width: 30%; }
    .device-row input[type="text"] {
      border: none; border-bottom: 1px solid #999; outline: none;
      width: 100%; font-family: inherit; font-size: 11px;
    }

    .findings-label-row td { font-weight: 700; font-size: 11px; padding: 3px 7px; }
    .findings-body-row td { padding: 0; height: 64px; }
    .findings-body-row textarea {
      width: 100%; height: 64px; border: none; outline: none;
      resize: none; padding: 4px 7px; font-family: inherit; font-size: 11px;
    }

    .ack-label-cell {
      font-weight: 700; font-size: 10.5px; vertical-align: middle;
      padding: 6px; width: 20%; line-height: 1.35; border-right: 1px solid var(--ink);
    }
    .ack-fields-cell { padding: 10px 10px; }
    .ack-row-inner { display: flex; align-items: flex-end; gap: 10px; margin-bottom: 10px; }
    .ack-row-inner:last-child { margin-bottom: 0; }
    .sig-block { display: flex; flex-direction: column; align-items: center; flex: 2; }
    .div-block  { display: flex; flex-direction: column; align-items: center; flex: 1.2; }
    .date-block { display: flex; flex-direction: column; align-items: center; flex: 1; }
    .sig-block input, .div-block input, .date-block input {
      border: none; border-bottom: 1px solid #666; outline: none;
      width: 100%; text-align: center; font-family: inherit; font-size: 10.5px;
      padding-top: 28px;
    }
    .sig-label { font-size: 9px; color: #555; margin-top: 2px; }

    .readonly-field {
      background-color: transparent !important;
      pointer-events: none;
    }

    .form-footer {
      text-align: right; font-size: 9.5px; color: #555;
      margin-top: 6px; font-family: 'IBM Plex Sans', sans-serif;
    }

    /* ═══════════════════════════════════════════════
       PRINT — single A4 page, no page breaks
       ═══════════════════════════════════════════════ */
    @media print {
      @page {
        size: A4 portrait;
        margin: 6mm;
      }

      html, body {
        margin: 0 !important; padding: 0 !important;
        background: #fff !important; display: block !important;
        width: 100% !important; height: auto !important;
      }

      .print-button-container { display: none !important; }

      .form-wrapper {
        box-shadow: none !important; border: none !important;
        padding: 0 !important; margin: 0 !important;
        max-width: 100% !important; width: 100% !important;
        font-size: 10pt !important;
      }

      .form-header { margin-bottom: 4px !important; }
      .form-header .agency   { font-size: 11pt !important; }
      .form-header .division { font-size: 10pt  !important; }
      .form-header .doc-title{ font-size: 11pt !important; }

      .checklist-table td,
      .checklist-table th    { padding: 2px 6px !important; font-size: 9.5pt !important; }
      .section-header td     { padding: 3px 6px !important; font-size: 10pt !important; }
      .particulars-row td    { padding: 2px 6px !important; font-size: 9.5pt !important; }
      .particulars-row input[type="text"] { font-size: 9.5pt !important; }
      .network-row td        { padding: 2px 6px !important; font-size: 9.5pt !important; }
      .network-options label { font-size: 9.5pt !important; }
      .sub-row td            { padding: 2px 6px !important; font-size: 9pt  !important; }
      .sub-row .sub-inputs input { font-size: 9pt !important; min-width: 80px !important; }
      .device-label-row td   { padding: 2px 6px !important; font-size: 9.5pt !important; }
      .device-row td         { padding: 2px 6px 2px 16px !important; font-size: 9.5pt !important; }
      .findings-label-row td { padding: 2px 6px !important; font-size: 9.5pt !important; }
      .findings-body-row td  { height: 50px !important; }
      .findings-body-row textarea { height: 50px !important; font-size: 9.5pt !important; padding: 3px 6px !important; }
      .ack-label-cell        { padding: 5px !important; font-size: 9.5pt !important; }
      .ack-fields-cell       { padding: 5px 10px !important; }
      .ack-row-inner         { margin-bottom: 8px !important; gap: 10px !important; }
      .sig-block input, .div-block input, .date-block input { font-size: 9.5pt !important; }
      .sig-label             { font-size: 8.5pt !important; }
      .form-footer           { margin-top: 4px !important; font-size: 8.5pt !important; }

      *, *::before, *::after {
        page-break-inside: avoid !important;
        break-inside: avoid !important;
      }
      table { page-break-inside: avoid !important; break-inside: avoid !important; }
    }
  </style>
</head>

<body>

  <?php if (isset($isPrintMode) && $isPrintMode): ?>
  <div class="print-button-container">
    <button onclick="window.print()" class="btn-print">🖨️ Print Checklist</button>
  </div>
  <?php endif; ?>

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
          <input type="text" placeholder="&nbsp;" value="<?= esc($checklist['control_number'] ?? '') ?>"
            <?= isset($isPrintMode) && $isPrintMode ? 'readonly class="readonly-field"' : '' ?>>
        </td>
        <td class="date-label" style="width:45%">
          <strong>Date:</strong>
          <input type="date" style="border:none;outline:none;font-family:inherit;font-size:11px;"
            value="<?= esc($checklist['inspection_date'] ?? '') ?>"
            <?= isset($isPrintMode) && $isPrintMode ? 'readonly class="readonly-field"' : '' ?>>
        </td>
      </tr>

      <!-- Property Number Headers -->
      <tr class="row-property">
        <th>Computer Property Number:</th>
        <th>Printer Property Number:</th>
        <th>Scanner Property Number:</th>
      </tr>
      <!-- Property Number Inputs -->
      <tr class="row-property-inputs">
        <td><input type="text" placeholder="—" value="<?= esc($checklist['computer_property_number'] ?? '') ?>"
            <?= isset($isPrintMode) && $isPrintMode ? 'readonly class="readonly-field"' : '' ?>></td>
        <td><input type="text" placeholder="—" value="<?= esc($checklist['printer_property_number'] ?? '') ?>"
            <?= isset($isPrintMode) && $isPrintMode ? 'readonly class="readonly-field"' : '' ?>></td>
        <td><input type="text" placeholder="—" value="<?= esc($checklist['scanner_property_number'] ?? '') ?>"
            <?= isset($isPrintMode) && $isPrintMode ? 'readonly class="readonly-field"' : '' ?>></td>
      </tr>

      <!-- Blank spacer -->
      <tr>
        <td colspan="3"
          style="padding:2px;border:none;border-left:1px solid var(--ink);border-right:1px solid var(--ink);"></td>
      </tr>

      <!-- Particulars / Remarks header -->
      <tr class="section-header">
        <td colspan="2" style="width:60%">Particulars</td>
        <td class="col-remarks">Remarks</td>
      </tr>

      <!-- Checklist Items -->
      <tr class="particulars-row">
        <td colspan="2">Computer hostname</td>
        <td class="remarks-cell"><input type="text"></td>
      </tr>
      <tr class="particulars-row">
        <td colspan="2">Physical condition of computer (e.g., laptop, desktop, cables, connectors, keyboard, mouse)</td>
        <td class="remarks-cell"><input type="text"></td>
      </tr>
      <tr class="particulars-row">
        <td colspan="2">Login system is password protected (compliant with ICT policy)</td>
        <td class="remarks-cell"><input type="text"></td>
      </tr>
      <tr class="particulars-row">
        <td colspan="2">Startup programs on boot up</td>
        <td class="remarks-cell"><input type="text"></td>
      </tr>
      <tr class="particulars-row">
        <td colspan="2">Condition of the computer hard drive</td>
        <td class="remarks-cell"><input type="text"></td>
      </tr>
      <tr class="particulars-row">
        <td colspan="2">Status of the computer hard drive (not exceeding 75% utilization)</td>
        <td class="remarks-cell"><input type="text"></td>
      </tr>
      <tr class="particulars-row">
        <td colspan="2">Available backup data (e.g., external drive, cloud storage)</td>
        <td class="remarks-cell"><input type="text"></td>
      </tr>
      <tr class="particulars-row">
        <td colspan="2">Updated system (e.g., OS, antivirus)</td>
        <td class="remarks-cell"><input type="text"></td>
      </tr>
      <tr class="particulars-row">
        <td colspan="2">Accessible PMIS</td>
        <td class="remarks-cell"><input type="text"></td>
      </tr>
      <tr class="particulars-row">
        <td colspan="2">Office Productivity Tool (e.g., Microsoft, Open Office)</td>
        <td class="remarks-cell"><input type="text"></td>
      </tr>
      <tr class="particulars-row">
        <td colspan="2">Synchronize with Philippine Standard Time (ntp.pagasa.dost.gov.ph).</td>
        <td class="remarks-cell"><input type="text"></td>
      </tr>

      <!-- Network Connectivity -->
      <tr class="network-row">
        <td colspan="2">
          <span class="network-label">Default network connectivity:</span>
        </td>
        <td>
          <div class="network-options">
            <label>LAN Cable</label>
            <label>WIFI</label>
          </div>
        </td>
      </tr>

      <!-- Speed test -->
      <tr class="sub-row">
        <td colspan="2" class="sub-label">Speed test result:</td>
        <td>
          <div class="sub-inputs">
            <input type="text" placeholder="LAN">
            <input type="text" placeholder="WIFI">
          </div>
        </td>
      </tr>

      <!-- Adapter Mac Address -->
      <tr class="sub-row">
        <td colspan="2" class="sub-label">Adapter Mac Address:</td>
        <td>
          <div class="sub-inputs">
            <input type="text" placeholder="LAN">
            <input type="text" placeholder="WIFI">
          </div>
        </td>
      </tr>

      <!-- IP Address -->
      <tr class="sub-row">
        <td colspan="2" class="sub-label">IP Address</td>
        <td>
          <div class="sub-inputs">
            <input type="text" placeholder="LAN">
            <input type="text" placeholder="WIFI">
          </div>
        </td>
      </tr>

      <!-- Connected Devices -->
      <tr class="device-label-row">
        <td colspan="3"><strong>Connected Devices (if any):</strong></td>
      </tr>
      <tr class="device-row">
        <td class="device-name">Printer:</td>
        <td colspan="2"><input type="text" placeholder="Model / Description"></td>
      </tr>
      <tr class="device-row">
        <td class="device-name">Scanner:</td>
        <td colspan="2"><input type="text" placeholder="Model / Description"></td>
      </tr>

      <!-- Findings and Recommendations -->
      <tr class="findings-label-row">
        <td colspan="3"><strong>Findings and Recommendations:</strong></td>
      </tr>
      <tr class="findings-body-row">
        <td colspan="3"><textarea placeholder="Enter findings and recommendations here..."></textarea></td>
      </tr>

      <!-- End-User Acknowledgment: Signature + Division + Date -->
      <tr class="ack-row">
        <td class="ack-label-cell">End-User acknowledgment:</td>
        <td class="ack-fields-cell" colspan="2">
          <div class="ack-row-inner">
            <div class="sig-block">
              <input type="text">
              <span class="sig-label">Signature over printed name</span>
            </div>
            <div class="div-block">
              <input type="text">
              <span class="sig-label">Division</span>
            </div>
            <div class="date-block">
              <input type="text">
              <span class="sig-label">Date Signed</span>
            </div>
          </div>
        </td>
      </tr>

      <!-- Conducted By: Signature + Date only (no Division) -->
      <tr class="ack-row">
        <td class="ack-label-cell">Conducted by:</td>
        <td class="ack-fields-cell" colspan="2">
          <div class="ack-row-inner">
            <div class="sig-block">
              <input type="text">
              <span class="sig-label">Signature over printed name</span>
            </div>
            <div class="date-block">
              <input type="text" id="conductedByDate">
              <span class="sig-label">Date Signed</span>
            </div>
          </div>
        </td>
      </tr>

    </table>

    <div class="form-footer">MISD-F-004 rev0</div>

  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <?php if (isset($isPrintMode) && $isPrintMode && isset($checklist)): ?>
  <script>
    // Populate form fields with checklist data for print mode
    document.addEventListener('DOMContentLoaded', function () {
      const checklist = <?= json_encode($checklist) ?>;
      const inspectorName = '<?= addslashes($inspectorName ?? '') ?>';
      const endUserName   = '<?= addslashes($endUserName ?? '') ?>';

      // Fill remarks cells (the particulars table)
      const remarksCells = document.querySelectorAll('.remarks-cell input');
      if (remarksCells.length > 0) {
        const remarksData = [
          checklist.computer_hostname         || '',
          checklist.physical_condition        || '',
          checklist.login_system              || '',
          checklist.startup_programs          || '',
          checklist.hard_drive_condition      || '',
          checklist.hard_drive_status         || '',
          checklist.backup_data               || '',
          checklist.system_update             || '',
          checklist.pmis_accessible           || '',
          checklist.office_productivity_tool  || '',
          checklist.time_sync                 || '',
        ];

        remarksData.forEach((value, index) => {
          if (remarksCells[index]) {
            remarksCells[index].value = value;
          }
        });
      }

      // Fill speed test results (LAN and WiFi)
      const speedInputs = document.querySelectorAll('.sub-row .sub-inputs input');
      if (speedInputs.length >= 2) {
        speedInputs[0].value = checklist.lan_speed  ? parseInt(checklist.lan_speed)  + ' Mbps' : '';
        speedInputs[1].value = checklist.wifi_speed ? parseInt(checklist.wifi_speed) + ' Mbps' : '';
      }

      // Fill MAC addresses (LAN and WiFi)
      if (speedInputs.length >= 4) {
        speedInputs[2].value = checklist.mac_address_lan  || '';
        speedInputs[3].value = checklist.mac_address_wifi || '';
      }

      // Fill IP addresses (LAN and WiFi)
      if (speedInputs.length >= 6) {
        speedInputs[4].value = checklist.ip_address_lan  || '';
        speedInputs[5].value = checklist.ip_address_wifi || '';
      }

      // Fill connected devices
      const deviceInputs = document.querySelectorAll('.device-row input');
      if (deviceInputs.length >= 2) {
        deviceInputs[0].value = checklist.printer_connected || '';
        deviceInputs[1].value = checklist.scanner_connected || '';
      }

      // Fill findings and recommendations textarea
      const textarea = document.querySelector('textarea');
      if (textarea) {
        textarea.value = checklist.findings_recommendations || '';
      }

      // Fill End-User acknowledgment name and division
      const sigInputs = document.querySelectorAll('.sig-block input[type="text"]');
      const divInputs = document.querySelectorAll('.div-block input[type="text"]');

      if (sigInputs.length >= 1) sigInputs[0].value = endUserName;
      if (divInputs.length >= 1) divInputs[0].value = checklist.end_user_division || 'N/A';

      // Fill Conducted By name (sig-block index 1)
      if (sigInputs.length >= 2) sigInputs[1].value = inspectorName;

      // Fill "Conducted by" date with today's date
      const conductedByDateInput = document.getElementById('conductedByDate');
      if (conductedByDateInput) {
        const today = new Date();
        const year = today.getFullYear();
        const month = String(today.getMonth() + 1).padStart(2, '0');
        const day = String(today.getDate()).padStart(2, '0');
        const formattedDate = `${month}/${day}/${year}`; // Format as MM/DD/YYYY
        conductedByDateInput.value = formattedDate;
      }

      // Make all fields readonly in print mode
      document.querySelectorAll('input, textarea').forEach(field => {
        field.setAttribute('readonly', 'readonly');
        field.classList.add('readonly-field');
      });

      <?php if (isset($autoprint) && $autoprint): ?>
      // Auto-trigger print dialog
      setTimeout(() => {
        window.print();
      }, 500);
      <?php endif; ?>
    });
  </script>
  <?php endif; ?>

</body>
</html>