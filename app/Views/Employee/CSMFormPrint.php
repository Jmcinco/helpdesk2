<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PIA Client Satisfaction Measurement Survey - Print</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: Arial, sans-serif;
      background: #f5f5f5;
      padding: 0.5rem;
    }

    .form-wrap {
      max-width: 780px;
      margin: 0 auto;
      padding: 0.8rem 1.2rem 0.8rem;
      background: #ffffff;
      border: 1px solid #cccccc;
    }

    .on-site {
      font-size: 8px;
      color: #555;
      margin-bottom: 0.2rem;
      font-style: italic;
    }

    /* Header */
    .header {
      display: flex;
      justify-content: center;
      align-items: center;
      margin-bottom: 0.25rem;
      gap: 8px;
    }

    .header-logos {
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .logo-box {
      width: auto;
      height: auto;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .logo-box img {
      width: auto;
      height: 65px;
      object-fit: contain;
    }

    .header-center {
      text-align: center;
      padding: 0 6px;
    }

    .header-center .office {
      font-size: 8.5px;
      color: #000;
      margin-bottom: 1px;
    }

    .header-center .agency {
      font-size: 13px;
      font-weight: bold;
      color: #0057a8;
      margin-bottom: 1px;
    }

    .header-center .tagline {
      font-size: 8.5px;
      color: #000;
      font-style: italic;
    }

    .header-right {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 2px;
    }

    .header-right .bagong-logo {
      width: auto;
      height: 65px;
      object-fit: contain;
    }

    .divider {
      border: none;
      border-top: 1.5px solid #0057a8;
      margin: 0.3rem 0;
    }

    .title {
      text-align: center;
      font-size: 10px;
      font-weight: bold;
      text-transform: uppercase;
      letter-spacing: 0.03em;
      margin-bottom: 0.3rem;
    }

    .intro {
      font-size: 8.5px;
      line-height: 1.4;
      color: #333;
      margin-bottom: 0.4rem;
      text-align: justify;
    }

    /* Form Fields */
    .field-row {
      display: flex;
      align-items: baseline;
      gap: 4px;
      margin-bottom: 0.25rem;
      font-size: 9px;
      flex-wrap: wrap;
    }

    .field-label {
      font-weight: bold;
      white-space: nowrap;
      color: #000;
    }

    .check-group {
      display: flex;
      flex-wrap: wrap;
      gap: 2px 10px;
    }

    .check-item {
      display: flex;
      align-items: center;
      gap: 3px;
      font-size: 9px;
      color: #000;
    }

    .check-item input {
      width: 12px;
      height: 12px;
      margin: 0;
    }

    .underline-field {
      border: none;
      border-bottom: 1px solid #333;
      outline: none;
      font-size: 9px;
      padding: 0 2px 1px 2px;
      background: transparent;
      color: #000;
      min-width: 100px;
      flex: 1;
      font-weight: 600;
    }

    /* CC Questions */
    .section-instruction {
      font-size: 8px;
      line-height: 1.3;
      color: #000;
      margin: 0.3rem 0 0.25rem 0;
    }

    .cc-block {
      margin-bottom: 0.3rem;
    }

    .cc-q {
      font-size: 8.5px;
      font-weight: bold;
      color: #000;
      margin-bottom: 2px;
    }

    .cc-options {
      display: flex;
      flex-direction: column;
      gap: 2px;
    }

    /* Table Styles */
    table.sqd {
      width: 100%;
      border-collapse: collapse;
      margin-top: 0.25rem;
      margin-bottom: 0.3rem;
    }

    table.sqd th,
    table.sqd td {
      border: 1px solid #000000;
      padding: 3px 2px;
      vertical-align: middle;
    }

    table.sqd th {
      background: #f0f0f0;
      color: #000;
      font-weight: bold;
      text-align: center;
      font-size: 7px;
      line-height: 1.2;
    }

    table.sqd th.qhead {
      text-align: left;
      font-size: 8px;
      width: 36%;
      padding-left: 4px;
    }

    table.sqd td {
      border: 1px solid #000000;
      padding: 3px 2px;
      vertical-align: middle;
      background: #ffffff;
      color: #000000;
    }

    table.sqd td.qcell {
      font-size: 8px;
      line-height: 1.2;
      text-align: left;
      padding-left: 4px;
    }

    table.sqd td.ccell {
      text-align: center;
    }

    .scale-emoji {
      display: block;
      font-size: 11px;
      line-height: 1.2;
    }

    .scale-label {
      display: block;
      font-size: 6.5px;
      line-height: 1.1;
      color: #000;
    }

    /* PIA Questions */
    .pia-q {
      font-size: 8.5px;
      font-weight: bold;
      color: #000;
      margin-bottom: 2px;
    }

    .textarea-box {
      width: 100%;
      min-height: 40px;
      border: 1px solid #999;
      padding: 4px;
      font-size: 8px;
      line-height: 1.3;
      color: #000;
      background: #fff;
      resize: none;
      overflow: hidden;
      white-space: pre-wrap;
      word-wrap: break-word;
    }

    /* Footer */
    .footer-block {
      margin-top: 0.4rem;
      border-top: 1.5px solid #0057a8;
      padding-top: 0.3rem;
      text-align: center;
    }

    .thanks {
      font-size: 9px;
      font-weight: bold;
      color: #000;
      margin-bottom: 0.2rem;
    }

    .address {
      font-size: 8px;
      line-height: 1.3;
      color: #333;
    }

    .doc-meta {
      font-size: 7.5px;
      color: #666;
      display: flex;
      justify-content: space-between;
      margin-top: 0.3rem;
    }

    .checked {
      font-weight: bold;
    }

    @media print {
      body {
        background: white;
        padding: 0;
        margin: 0;
      }
      .form-wrap {
        border: none;
        padding: 0.3rem 0.8rem;
        max-width: 100%;
        margin: 0;
      }
      @page {
        size: letter;
        margin: 0.3in 0.4in 0.4in 0.4in;
      }
    }
  </style>
</head>

<body>
  <div class="form-wrap">
    <p class="on-site">(On-site version)</p>

    <div class="header">
      <!-- Left: PCO Seal + PIA Logo -->
      <div class="header-logos">
        <div class="logo-box">
          <img src="<?= base_url('public/assets/img/PCO.png') ?>" alt="PCO Seal">
        </div>
        <div class="logo-box">
          <img src="<?= base_url('public/assets/img/PIALogo.png') ?>" alt="PIA Logo">
        </div>
      </div>

      <!-- Center: Agency name -->
      <div class="header-center">
        <p class="office">Presidential Communications Office</p>
        <p class="agency">Philippine Information Agency</p>
        <p class="tagline">Ahensiyang Pang-impormasyon ng Pilipinas</p>
      </div>

      <!-- Right: Bagong Pilipinas logo -->
      <div class="header-right">
        <img src="<?= base_url('public/assets/img/BPLogo.png') ?>" alt="Bagong Pilipinas" class="bagong-logo">
      </div>
    </div>

    <hr class="divider">
    <p class="title">Help Us Serve You Better!</p>

    <p class="intro">As part of our ongoing effort to improve our service, we kindly invite you to complete this Client
      Satisfaction Measurement (CSM) survey regarding your transaction with PIA. Your feedback is valuable to us, and
      any personal information you provide will be kept confidential. Thank you!</p>

    <?php
    // Helper function to check if value matches
    function isChecked($field, $value) {
      return isset($GLOBALS['feedback'][$field]) && $GLOBALS['feedback'][$field] == $value ? '✓' : '';
    }

    // Make feedback available globally for the helper function
    $GLOBALS['feedback'] = $feedback;
    ?>

    <!-- Client Type -->
    <div class="field-row">
      <span class="field-label">Client type:</span>
      <div class="check-group">
        <label class="check-item"><?= isChecked('client_type', 'citizen') ?> Citizen</label>
        <label class="check-item"><?= isChecked('client_type', 'business') ?> Business</label>
        <label class="check-item"><?= isChecked('client_type', 'govt_pia') ?> Government (PIA employee)</label>
        <label class="check-item"><?= isChecked('client_type', 'govt_non_pia') ?> Government (non-PIA employee)</label>
      </div>
    </div>

    <!-- Gender -->
    <div class="field-row">
      <span class="field-label">Gender:</span>
      <div class="check-group">
        <label class="check-item"><?= isChecked('gender', 'male') ?> Male</label>
        <label class="check-item"><?= isChecked('gender', 'female') ?> Female</label>
        <label class="check-item"><?= isChecked('gender', 'lgbtqia') ?> LGBTQIA+</label>
        <label class="check-item"><?= isChecked('gender', 'prefer_not') ?> Prefer not to say/No answer</label>
      </div>
    </div>

    <!-- Age -->
    <div class="field-row">
      <span class="field-label">Age:</span>
      <div class="check-group">
        <label class="check-item"><?= isChecked('age_range', '18-24') ?> 18-24 years old</label>
        <label class="check-item"><?= isChecked('age_range', '25-34') ?> 25-34 years old</label>
        <label class="check-item"><?= isChecked('age_range', '35-44') ?> 35-44 years old</label>
        <label class="check-item"><?= isChecked('age_range', '45-54') ?> 45-54 years old</label>
        <label class="check-item"><?= isChecked('age_range', '55-64') ?> 55-64 years old</label>
        <label class="check-item"><?= isChecked('age_range', '65+') ?> 65 years old and above</label>
      </div>
    </div>

    <!-- Office & Date -->
    <div class="field-row" style="margin-top:0.4rem;">
      <span class="field-label">PIA Office visited/transacted with:</span>
      <input class="underline-field" type="text" value="<?= esc($feedback['pia_office'] ?? '') ?>" readonly style="min-width:180px;">
      <span class="field-label" style="margin-left:16px;">Date:</span>
      <input class="underline-field" type="text" value="<?= esc($feedback['transaction_date'] ?? '') ?>" readonly style="min-width:110px; max-width:160px;">
    </div>

    <!-- Service Availed -->
    <div class="field-row">
      <span class="field-label">Service availed:</span>
      <input class="underline-field" type="text" value="<?= esc($feedback['service_availed'] ?? '') ?>" readonly style="min-width:240px;">
    </div>

    <!-- CC Instruction -->
    <p class="section-instruction">
      <u>INSTRUCTION:</u> Check mark (✓) your answer to the Citizen's Charter (CC) questions. The Citizen's
      Charter is an official document that reflects the services of a government agency/office including its
      requirements, fees, and processing times, and other relevant details.
    </p>

    <!-- CC1 -->
    <div class="cc-block">
      <p class="cc-q">CC1. &nbsp;Which of the following best describes your awareness of a CC?</p>
      <div class="cc-options">
        <label class="check-item"><?= isChecked('cc1', '1') ?> 1. I know what a CC is and I saw this office's CC.</label>
        <label class="check-item"><?= isChecked('cc1', '2') ?> 2. I know what a CC is but I did NOT see this office's CC.</label>
        <label class="check-item"><?= isChecked('cc1', '3') ?> 3. I learned of the CC only when I saw this office's CC.</label>
        <label class="check-item"><?= isChecked('cc1', '4') ?> 4. I do not know what a CC is and I did not see one in this office. (This question will be the last. Thank you for your cooperation.)</label>
      </div>
    </div>

    <!-- CC2 -->
    <div class="cc-block">
      <p class="cc-q">CC2. &nbsp;If aware of CC (answered 1-3 in CC1), would you say that the CC of this office was ...?</p>
      <div class="cc-options">
        <label class="check-item"><?= isChecked('cc2', '1') ?> 1. Easy to see</label>
        <label class="check-item"><?= isChecked('cc2', '2') ?> 2. Somewhat easy to see</label>
        <label class="check-item"><?= isChecked('cc2', '3') ?> 3. Difficult to see</label>
        <label class="check-item"><?= isChecked('cc2', '4') ?> 4. Not visible at all</label>
        <label class="check-item"><?= isChecked('cc2', '5') ?> 5. N/A</label>
      </div>
    </div>

    <!-- CC3 -->
    <div class="cc-block">
      <p class="cc-q">CC3. &nbsp;If aware of CC (answered 1-3 in CC1), how much did the CC help you in your transaction?
      </p>
      <div class="cc-options" style="flex-direction:row; flex-wrap:wrap; gap:4px 24px;">
        <label class="check-item"><?= isChecked('cc3', '1') ?> 1. Helped very much</label>
        <label class="check-item"><?= isChecked('cc3', '3') ?> 3. Did not help</label>
        <label class="check-item"><?= isChecked('cc3', '2') ?> 2. Somewhat helped</label>
        <label class="check-item"><?= isChecked('cc3', '4') ?> 4. N/A</label>
      </div>
    </div>

    <!-- SQD Instruction -->
    <p class="section-instruction">
      <u>INSTRUCTION:</u> Please put a check mark (✓) on the column that best corresponds to your answer.
    </p>

    <!-- SQD Table -->
    <table class="sqd">
      <thead>
        <tr>
          <th class="qhead">STATEMENT</th>
          <th>
            <span class="scale-emoji">😞</span>
            <span class="scale-label">Strongly<br>Disagree<br>1</span>
          </th>
          <th>
            <span class="scale-emoji">🙁</span>
            <span class="scale-label">Disagree<br><br>2</span>
          </th>
          <th>
            <span class="scale-emoji">😐</span>
            <span class="scale-label">Neither Agree<br>nor Disagree<br>3</span>
          </th>
          <th>
            <span class="scale-emoji">🙂</span>
            <span class="scale-label">Agree<br><br>4</span>
          </th>
          <th>
            <span class="scale-emoji">😊</span>
            <span class="scale-label">Strongly<br>Agree<br>5</span>
          </th>
          <th>
            <span class="scale-emoji">—</span>
            <span class="scale-label">N/A<br><br>6</span>
          </th>
        </tr>
      </thead>
      <tbody>
        <?php
        $sqdQuestions = [
          ['SQD0', 'I am satisfied with the service that I availed.'],
          ['SQD1', 'I spent a reasonable amount of time for my transaction.'],
          ['SQD2', 'The office followed the transaction\'s requirements and steps based on the information provided.'],
          ['SQD3', 'The steps (including payment) I needed to do for my transaction were easy and simple.'],
          ['SQD4', 'I easily found information about my transaction from the office or its website.'],
          ['SQD5', 'I paid a reasonable amount of fees for my transaction. (If service was free, mark \'N/A\')'],
          ['SQD6', 'I feel the office was fair and my transaction was secure.'],
          ['SQD7', 'The office\'s support staff was courteous, helpful, and quick to respond.'],
          ['SQD8', 'I got what I needed from the government office, or (if denied) denial of request was sufficiently explained to me.']
        ];

        foreach ($sqdQuestions as $index => [$num, $text]) {
          $fieldName = 'sqd' . $index;
          echo '<tr>';
          echo '<td class="qcell"><strong>' . $num . '.</strong> ' . $text . '</td>';
          for ($i = 1; $i <= 6; $i++) {
            $checked = isChecked($fieldName, (string)$i);
            echo '<td class="ccell">' . $checked . '</td>';
          }
          echo '</tr>';
        }
        ?>
      </tbody>
    </table>

    <!-- PIA Questions -->
    <p class="section-instruction" style="margin-top:0.8rem;">
      <u>ADDITIONAL PIA QUESTIONS:</u>
    </p>

    <!-- PIA1 -->
    <div class="cc-block">
      <p class="pia-q">PIA1. &nbsp;Are you going to engage the service of PIA again?</p>
      <div class="cc-options" style="flex-direction:row; flex-wrap:wrap; gap:4px 24px;">
        <label class="check-item"><?= isChecked('pia1', 'yes') ?> Yes</label>
        <label class="check-item"><?= isChecked('pia1', 'no') ?> No</label>
        <label class="check-item"><?= isChecked('pia1', 'maybe') ?> Maybe</label>
        <label class="check-item"><?= isChecked('pia1', 'na') ?> N/A (for PIA employee)</label>
      </div>
    </div>

    <!-- PIA2 -->
    <div class="cc-block">
      <p class="pia-q">PIA2. &nbsp;Would you recommend PIA to another colleague or agency/organization?</p>
      <div class="cc-options" style="flex-direction:row; flex-wrap:wrap; gap:4px 24px;">
        <label class="check-item"><?= isChecked('pia2', 'yes') ?> Yes</label>
        <label class="check-item"><?= isChecked('pia2', 'no') ?> No</label>
        <label class="check-item"><?= isChecked('pia2', 'maybe') ?> Maybe</label>
        <label class="check-item"><?= isChecked('pia2', 'na') ?> N/A (for PIA employee)</label>
      </div>
    </div>

    <!-- PIA3 -->
    <div class="cc-block">
      <p class="pia-q">PIA3. &nbsp;Do you have any comments or suggestions to improve our service?</p>
      <div class="textarea-box"><?= esc($feedback['pia3'] ?? 'No comments provided.') ?></div>
    </div>

    <!-- Footer -->
    <div class="footer-block">
      <p class="thanks">Thank you for your time and feedback.</p>
      <p class="address">
        PIA Building, Visayas Avenue, Vasra, Quezon City 1128<br>
        Tel. No. +63 2 8920 1224 &nbsp;·&nbsp; www.pia.gov.ph
      </p>
    </div>
    <div class="doc-meta">
      <span>PCRD-F-004 rev2</span>
      <span><?= date('d F Y') ?></span>
    </div>
  </div>

  <script>
    // Auto print when page loads
    window.onload = function() {
      window.print();
    };
  </script>
</body>

</html>
