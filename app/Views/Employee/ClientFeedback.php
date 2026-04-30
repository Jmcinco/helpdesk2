<?= $this->extend('Layouts/Employee/ClientFeedback-Layout') ?>
<?= $this->section('content') ?>

<!-- Page Header -->
<div class="page-header mb-4">
  <h2><i class="bx bx-comment-detail"></i> Client Feedback</h2>
  <p class="text-muted">Provide feedback for your closed tickets</p>
</div>

<!-- Closed Tickets Section -->
<div class="closed-tickets-section mb-4">
  <h4 class="mb-3"><i class="bx bx-check-circle"></i> My Closed Tickets</h4>
  <p class="text-muted">Select a closed ticket to provide feedback</p>

  <div class="table-responsive">
    <table class="table table-hover" id="closedTicketsTable">
      <thead>
        <tr>
          <th>Ticket ID</th>
          <th>Category</th>
          <th>Problem Description</th>
          <th>Date Closed</th>
          <th>Feedback Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td colspan="6" class="text-center">
            <div class="spinner-border text-primary" role="status">
              <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2">Loading closed tickets...</p>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

<!-- Feedback Form Modal -->
<div class="modal fade" id="feedbackModal" tabindex="-1" aria-labelledby="feedbackModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="feedbackModalLabel">Client Feedback Form</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="feedbackForm">
          <input type="hidden" id="ticket_id" name="ticket_id">

          <!-- Client Type -->
          <div class="mb-3">
            <label class="section-label d-block mb-2">Client type:</label>
            <div class="d-flex flex-wrap gap-3">
              <div class="form-check">
                <input class="form-check-input" type="radio" id="citizen" name="client_type" value="citizen">
                <label class="form-check-label" for="citizen">Citizen</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" id="business" name="client_type" value="business">
                <label class="form-check-label" for="business">Business</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" id="govt_pia" name="client_type" value="govt_pia">
                <label class="form-check-label" for="govt_pia">Government (PIA employee)</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" id="govt_non_pia" name="client_type" value="govt_non_pia">
                <label class="form-check-label" for="govt_non_pia">Government (non-PIA employee)</label>
              </div>
            </div>
          </div>

          <!-- Gender -->
          <div class="mb-3">
            <label class="section-label d-block mb-2">Gender:</label>
            <div class="d-flex flex-wrap gap-3">
              <div class="form-check">
                <input class="form-check-input" type="radio" id="male" name="gender" value="male">
                <label class="form-check-label" for="male">Male</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" id="female" name="gender" value="female">
                <label class="form-check-label" for="female">Female</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" id="lgbtqia" name="gender" value="lgbtqia">
                <label class="form-check-label" for="lgbtqia">LGBTQIA+</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" id="prefer_not" name="gender" value="prefer_not">
                <label class="form-check-label" for="prefer_not">Prefer not to say/No answer</label>
              </div>
            </div>
          </div>

          <!-- Age -->
          <div class="mb-3">
            <label class="section-label d-block mb-2">Age:</label>
            <div class="d-flex flex-wrap gap-3">
              <div class="form-check">
                <input class="form-check-input" type="radio" id="age1" name="age" value="18-24">
                <label class="form-check-label" for="age1">18-24 years old</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" id="age2" name="age" value="25-34">
                <label class="form-check-label" for="age2">25-34 years old</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" id="age3" name="age" value="35-44">
                <label class="form-check-label" for="age3">35-44 years old</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" id="age4" name="age" value="45-54">
                <label class="form-check-label" for="age4">45-54 years old</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" id="age5" name="age" value="55-64">
                <label class="form-check-label" for="age5">55-64 years old</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" id="age6" name="age" value="65+">
                <label class="form-check-label" for="age6">65 years old and above</label>
              </div>
            </div>
          </div>

          <!-- PIA Office and Date -->
          <div class="row mb-3">
            <div class="col-md-8">
              <label class="section-label">PIA Office visited/transacted with:</label>
              <input type="text" class="form-control" name="pia_office" readonly>
            </div>
            <div class="col-md-4">
              <label class="section-label">Date:</label>
              <input type="date" class="form-control" name="date">
            </div>
          </div>

          <!-- Service Availed -->
          <div class="mb-3">
            <label class="section-label">Service availed:</label>
            <input type="text" class="form-control" name="service_availed">
          </div>

          <!-- CC1 Section -->
          <div class="instruction-text">
            INSTRUCTION: Check mark (✓) your answer to the Citizen's Charter (CC) questions. The Citizen's Charter is an official document that reflects the services of a government agency/office including its requirements, fees, and processing times, and other relevant details.
          </div>

          <div class="mb-3">
            <strong>CC1.</strong> Which of the following best describes your awareness of a CC?
            <div class="ms-4 mt-2">
              <div class="form-check">
                <input class="form-check-input" type="radio" id="cc1_1" name="cc1" value="1">
                <label class="form-check-label" for="cc1_1">1. I know what a CC is, and I saw this office's CC.</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" id="cc1_2" name="cc1" value="2">
                <label class="form-check-label" for="cc1_2">2. I know what a CC is, but I did NOT see this office's CC.</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" id="cc1_3" name="cc1" value="3">
                <label class="form-check-label" for="cc1_3">3. I learned of the CC only when I saw this office's CC.</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" id="cc1_4" name="cc1" value="4">
                <label class="form-check-label" for="cc1_4">4. I do not know what a CC is, and I did not see one in this office. <em>(Answer 'N/A' in CC2 and CC3)</em></label>
              </div>
            </div>
          </div>

          <!-- CC2 Section -->
          <div class="mb-3">
            <strong>CC2.</strong> If aware of CC (answered 1-3 in CC1), would you say that the CC of this office was...?
            <div class="ms-4 mt-2">
              <div class="form-check">
                <input class="form-check-input" type="radio" id="cc2_1" name="cc2" value="1">
                <label class="form-check-label" for="cc2_1">1. Easy to see</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" id="cc2_2" name="cc2" value="2">
                <label class="form-check-label" for="cc2_2">2. Somewhat easy to see</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" id="cc2_3" name="cc2" value="3">
                <label class="form-check-label" for="cc2_3">3. Difficult to see</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" id="cc2_4" name="cc2" value="4">
                <label class="form-check-label" for="cc2_4">4. Not visible at all</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" id="cc2_5" name="cc2" value="5">
                <label class="form-check-label" for="cc2_5">5. N/A</label>
              </div>
            </div>
          </div>

          <!-- CC3 Section -->
          <div class="mb-3">
            <strong>CC3.</strong> If aware of CC (answered 1-3 in CC1), how much did the CC help you in your transaction?
            <div class="ms-4 mt-2">
              <div class="form-check">
                <input class="form-check-input" type="radio" id="cc3_1" name="cc3" value="1">
                <label class="form-check-label" for="cc3_1">1. Helped very much</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" id="cc3_2" name="cc3" value="2">
                <label class="form-check-label" for="cc3_2">2. Somewhat helped</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" id="cc3_3" name="cc3" value="3">
                <label class="form-check-label" for="cc3_3">3. Did not help</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" id="cc3_4" name="cc3" value="4">
                <label class="form-check-label" for="cc3_4">4. N/A</label>
              </div>
            </div>
          </div>

          <!-- Satisfaction Table -->
          <div class="instruction-text">
            INSTRUCTION: Please put a check mark (✓) on the column that best corresponds to your answer.
          </div>

          <div class="table-responsive">
            <table class="table table-bordered">
              <thead>
                <tr>
                  <th class="question-col"></th>
                  <th>Strongly<br>Disagree</th>
                  <th>Disagree</th>
                  <th>Neither Agree<br>nor Disagree</th>
                  <th>Agree</th>
                  <th>Strongly<br>Agree</th>
                  <th>N/A<br>Not<br>Applicable</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td><strong>SQD0.</strong> I am satisfied with the service that I availed.</td>
                  <td class="text-center"><input type="radio" name="sqd0" value="1"></td>
                  <td class="text-center"><input type="radio" name="sqd0" value="2"></td>
                  <td class="text-center"><input type="radio" name="sqd0" value="3"></td>
                  <td class="text-center"><input type="radio" name="sqd0" value="4"></td>
                  <td class="text-center"><input type="radio" name="sqd0" value="5"></td>
                  <td class="text-center"><input type="radio" name="sqd0" value="na"></td>
                </tr>
                <tr>
                  <td><strong>SQD1.</strong> I spent a reasonable amount of time for my transaction.</td>
                  <td class="text-center"><input type="radio" name="sqd1" value="1"></td>
                  <td class="text-center"><input type="radio" name="sqd1" value="2"></td>
                  <td class="text-center"><input type="radio" name="sqd1" value="3"></td>
                  <td class="text-center"><input type="radio" name="sqd1" value="4"></td>
                  <td class="text-center"><input type="radio" name="sqd1" value="5"></td>
                  <td class="text-center"><input type="radio" name="sqd1" value="na"></td>
                </tr>
                <tr>
                  <td><strong>SQD2.</strong> The office followed the transaction's requirements and steps based on the information provided.</td>
                  <td class="text-center"><input type="radio" name="sqd2" value="1"></td>
                  <td class="text-center"><input type="radio" name="sqd2" value="2"></td>
                  <td class="text-center"><input type="radio" name="sqd2" value="3"></td>
                  <td class="text-center"><input type="radio" name="sqd2" value="4"></td>
                  <td class="text-center"><input type="radio" name="sqd2" value="5"></td>
                  <td class="text-center"><input type="radio" name="sqd2" value="na"></td>
                </tr>
                <tr>
                  <td><strong>SQD3.</strong> The steps (including payment) I needed to do for my transaction were easy and simple.</td>
                  <td class="text-center"><input type="radio" name="sqd3" value="1"></td>
                  <td class="text-center"><input type="radio" name="sqd3" value="2"></td>
                  <td class="text-center"><input type="radio" name="sqd3" value="3"></td>
                  <td class="text-center"><input type="radio" name="sqd3" value="4"></td>
                  <td class="text-center"><input type="radio" name="sqd3" value="5"></td>
                  <td class="text-center"><input type="radio" name="sqd3" value="na"></td>
                </tr>
                <tr>
                  <td><strong>SQD4.</strong> I easily found information about my transaction from the office or its website.</td>
                  <td class="text-center"><input type="radio" name="sqd4" value="1"></td>
                  <td class="text-center"><input type="radio" name="sqd4" value="2"></td>
                  <td class="text-center"><input type="radio" name="sqd4" value="3"></td>
                  <td class="text-center"><input type="radio" name="sqd4" value="4"></td>
                  <td class="text-center"><input type="radio" name="sqd4" value="5"></td>
                  <td class="text-center"><input type="radio" name="sqd4" value="na"></td>
                </tr>
                <tr>
                  <td><strong>SQD5.</strong> I paid a reasonable amount of fees for my transaction. <em>(If service was free, mark 'N/A')</em></td>
                  <td class="text-center"><input type="radio" name="sqd5" value="1"></td>
                  <td class="text-center"><input type="radio" name="sqd5" value="2"></td>
                  <td class="text-center"><input type="radio" name="sqd5" value="3"></td>
                  <td class="text-center"><input type="radio" name="sqd5" value="4"></td>
                  <td class="text-center"><input type="radio" name="sqd5" value="5"></td>
                  <td class="text-center"><input type="radio" name="sqd5" value="na"></td>
                </tr>
                <tr>
                  <td><strong>SQD6.</strong> I feel the office was fair and my transaction was secure.</td>
                  <td class="text-center"><input type="radio" name="sqd6" value="1"></td>
                  <td class="text-center"><input type="radio" name="sqd6" value="2"></td>
                  <td class="text-center"><input type="radio" name="sqd6" value="3"></td>
                  <td class="text-center"><input type="radio" name="sqd6" value="4"></td>
                  <td class="text-center"><input type="radio" name="sqd6" value="5"></td>
                  <td class="text-center"><input type="radio" name="sqd6" value="na"></td>
                </tr>
                <tr>
                  <td><strong>SQD7.</strong> The office's support staff was courteous, helpful, and quick to respond.</td>
                  <td class="text-center"><input type="radio" name="sqd7" value="1"></td>
                  <td class="text-center"><input type="radio" name="sqd7" value="2"></td>
                  <td class="text-center"><input type="radio" name="sqd7" value="3"></td>
                  <td class="text-center"><input type="radio" name="sqd7" value="4"></td>
                  <td class="text-center"><input type="radio" name="sqd7" value="5"></td>
                  <td class="text-center"><input type="radio" name="sqd7" value="na"></td>
                </tr>
                <tr>
                  <td><strong>SQD8.</strong> I got what I needed from the government office, or (if denied) denial of request was sufficiently explained to me.</td>
                  <td class="text-center"><input type="radio" name="sqd8" value="1"></td>
                  <td class="text-center"><input type="radio" name="sqd8" value="2"></td>
                  <td class="text-center"><input type="radio" name="sqd8" value="3"></td>
                  <td class="text-center"><input type="radio" name="sqd8" value="4"></td>
                  <td class="text-center"><input type="radio" name="sqd8" value="5"></td>
                  <td class="text-center"><input type="radio" name="sqd8" value="na"></td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Additional Questions -->
          <div class="mb-3">
            <strong>PIA1.</strong> Are you going to engage the service of PIA again?
            <div class="d-flex flex-wrap gap-3 ms-3 mt-2">
              <div class="form-check">
                <input class="form-check-input" type="radio" id="pia1_yes" name="pia1" value="yes">
                <label class="form-check-label" for="pia1_yes">Yes</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" id="pia1_no" name="pia1" value="no">
                <label class="form-check-label" for="pia1_no">No</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" id="pia1_maybe" name="pia1" value="maybe">
                <label class="form-check-label" for="pia1_maybe">Maybe</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" id="pia1_na" name="pia1" value="na">
                <label class="form-check-label" for="pia1_na">N/A (for PIA employee)</label>
              </div>
            </div>
          </div>

          <div class="mb-3">
            <strong>PIA2.</strong> Would you recommend PIA to another colleague or agency/organization?
            <div class="d-flex flex-wrap gap-3 ms-3 mt-2">
              <div class="form-check">
                <input class="form-check-input" type="radio" id="pia2_yes" name="pia2" value="yes">
                <label class="form-check-label" for="pia2_yes">Yes</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" id="pia2_no" name="pia2" value="no">
                <label class="form-check-label" for="pia2_no">No</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" id="pia2_maybe" name="pia2" value="maybe">
                <label class="form-check-label" for="pia2_maybe">Maybe</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" id="pia2_na" name="pia2" value="na">
                <label class="form-check-label" for="pia2_na">N/A (for PIA employee)</label>
              </div>
            </div>
          </div>

          <div class="mb-4">
            <label class="form-label"><strong>PIA3.</strong> How could we further improve our service?</label>
            <textarea class="form-control" name="pia3" rows="3" placeholder="Please share your suggestions..."></textarea>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary" id="submitFeedbackBtn">Submit Feedback</button>
      </div>
    </div>
  </div>
</div>

<!-- View Feedback Modal -->
<div class="modal fade" id="viewFeedbackModal" tabindex="-1" aria-labelledby="viewFeedbackModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="viewFeedbackModalLabel">View Submitted Feedback</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="viewFeedbackContent">
        <div class="text-center">
          <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
          </div>
          <p class="mt-2">Loading feedback...</p>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary" id="printFeedbackBtn" style="display: none;">
          <i class="bx bx-printer"></i> Print Feedback
        </button>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
  .closed-tickets-section {
    background: white;
    padding: 2rem;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  }

  .table th {
    background-color: #f8f9fa;
    font-weight: 600;
  }

  .badge-success {
    background-color: #28a745;
  }

  .badge-warning {
    background-color: #ffc107;
  }
</style>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?= $this->include('JS/Employee/ClientFeedback') ?>
<?= $this->endSection() ?>
