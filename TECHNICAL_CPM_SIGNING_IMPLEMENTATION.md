# Technical Staff CPM Checklist Signing Implementation

## 📋 Overview

This implementation modifies the CPM checklist creation workflow so that technical staff must sign the checklist before employees are notified. This ensures the checklist is reviewed and approved before being sent to employees.

---

## 🔄 Workflow Changes

### **BEFORE (Old Workflow):**
1. Technical staff fills CPM checklist
2. Saves checklist
3. ✉️ Email sent to employee **immediately**
4. Employee submits signed checklist

### **AFTER (New Workflow):**
1. Technical staff fills CPM checklist
2. Saves checklist (no email sent yet)
3. ✍️ **Technical staff views and signs the checklist**
4. ✉️ Email sent to employee **after technical signature**
5. Employee submits their signed checklist

---

## 🎯 Key Features

### 1. **Sign Checklist Modal**
- Opens after checklist is saved
- Allows uploading PDF of checklist
- Provides signature overlay functionality
- Drag, rotate, resize signature on PDF
- Submit signed checklist to notify employee

### 2. **Signature Functionality**
- Upload PDF checklist
- Upload signature image
- Position signature on PDF with:
  - Drag & drop positioning
  - Rotation (0-360°)
  - Width adjustment (50-400px)
  - Opacity control (0-100%)
  - Reset and Center buttons

### 3. **Email Notification Control**
- Email is NOT sent when checklist is created
- Email is sent ONLY after technical staff signs
- Database tracks if email has been sent

---

## 📁 Files Modified

### 1. **Database Changes**

#### New Columns in `tblcpm_checklist`:
- `technical_signed_file` - VARCHAR(255) - Stores signed PDF filename
- `technical_signature_data` - TEXT - Stores signature image data
- `technical_signed_date` - DATETIME - Timestamp of signing
- `email_sent_to_employee` - TINYINT(1) - Flag to track if email was sent

### 2. **Backend Files**

#### `app\Controllers\TechnicalController.php`:
- ✅ Modified `saveCpmChecklist()` - Removed automatic email sending
- ✅ Added `viewCpmChecklistForSigning($checklistId)` - Returns checklist data for signing
- ✅ Added `submitSignedCpmChecklist()` - Handles signed PDF upload and sends email

#### `app\Models\CpmModel.php`:
- ✅ Added new fields to `$allowedFields` array

#### `app\Config\Routes.php`:
- ✅ Added `technical/viewCpmChecklistForSigning/(:num)`
- ✅ Added `technical/submitSignedCpmChecklist`

### 3. **Frontend Files**

#### `app\Views\JS\Technical\ICTAssetsCreation.php`:
- ✅ Modified `showCpmSuccessMessage()` - Changed to show "View & Sign" button
- ✅ Added `openSignChecklistModal()` - Opens signing modal
- ✅ Added PDF rendering functions
- ✅ Added signature upload and manipulation functions
- ✅ Added `handleChecklistSignSubmit()` - Submits signed checklist
- ✅ Added `generateChecklistSignedPdf()` - Merges signature with PDF

---

## 🗄️ Database Migration

### Run Migration:
```bash
php spark migrate
```

### OR Manual SQL:
```sql
ALTER TABLE `tblcpm_checklist` 
ADD COLUMN `technical_signed_file` VARCHAR(255) NULL AFTER `inspected_by`,
ADD COLUMN `technical_signature_data` TEXT NULL AFTER `technical_signed_file`,
ADD COLUMN `technical_signed_date` DATETIME NULL AFTER `technical_signature_data`,
ADD COLUMN `email_sent_to_employee` TINYINT(1) DEFAULT 0 AFTER `technical_signed_date`;

ALTER TABLE `tblcpm_checklist`
ADD INDEX `idx_email_sent` (`email_sent_to_employee`),
ADD INDEX `idx_technical_signed` (`technical_signed_date`);
```

---

## 📂 File Storage

### New Directory:
`writable/uploads/cpm_technical_signed/`

### Files Stored:
- Technical staff signed PDF files
- Naming: Random generated name by CodeIgniter
- Format: PDF with embedded signature

---

## 🎬 User Flow (Technical Staff)

1. Navigate to ICT Assets Creation
2. Select asset and click "Computer Preventive Maintenance"
3. Fill out CPM checklist form
4. Click **"Save Checklist"**
5. Success modal appears with message:
   - "Checklist saved successfully. Please view and sign the checklist to notify the employee."
6. Click **"View & Sign Checklist"** button
7. Sign Checklist modal opens
8. **Checklist automatically loads and renders** (with all filled data)
9. Checklist displays on canvas (no manual PDF upload needed!)
10. Upload signature image
11. Signature appears as overlay on checklist
12. Adjust signature:
    - Drag to position anywhere on checklist
    - Rotate (0-360°)
    - Resize (50-400px)
    - Adjust opacity (0-100%)
13. Add remarks (optional)
14. Click **"Sign & Send to Employee"**
15. System:
    - Merges signature with checklist on canvas
    - Converts to PDF using jsPDF
    - Saves signed PDF
    - Saves signature data
    - Sets `technical_signed_date`
    - ✉️ Sends email to employee
    - Sets `email_sent_to_employee` = 1

---

## 📧 Email Notification

### Email Sent When:
- Technical staff submits signed checklist
- Only sent once (tracked by `email_sent_to_employee` flag)

### Email NOT Sent When:
- Checklist is initially created/saved
- If `end_user_id` is empty

### Email Contains:
- Notification that CPM checklist is ready for submission
- Link/instructions for employee to submit their signature

---

## 🔧 API Endpoints

### 1. `GET /technical/viewCpmChecklistForSigning/:checklistId`
**Purpose:** Fetch checklist data for signing modal
**Returns:**
```json
{
    "success": true,
    "checklist": { ... },
    "inspectorName": "John Doe",
    "endUserName": "Jane Smith"
}
```

### 2. `POST /technical/submitSignedCpmChecklist`
**Purpose:** Submit signed checklist and send email
**Parameters:**
- `checklist_id` - ID of the checklist
- `checklist_file` - Signed PDF file (blob)
- `signature_data` - Base64 signature image data

**Returns:**
```json
{
    "success": true,
    "message": "Checklist signed and submitted successfully. Email sent to employee."
}
```

---

## 🎨 UI Components

### Success Modal (After Save):
```
┌─────────────────────────────────┐
│ ✓ Checklist Created             │
├─────────────────────────────────┤
│ ✓ Checklist Saved Successfully! │
│   Checklist ID: 123             │
│                                 │
│ ℹ️ Please view and sign the     │
│   checklist to send             │
│   notification to the employee. │
│                                 │
│ [Close] [✎ View & Sign]        │
└─────────────────────────────────┘
```

### Sign Checklist Modal:
```
┌───────────────────────────────────────┐
│ Sign CPM Checklist                    │
├───────────────────────────────────────┤
│ Upload Checklist PDF *                │
│ [Choose file...]                      │
│                                       │
│ Preview PDF and Attach Signature      │
│ ┌─────────────────────────────┐       │
│ │    [PDF Canvas Display]     │       │
│ │    [Signature Overlay]      │       │
│ └─────────────────────────────┘       │
│                                       │
│ Upload Your Signature *               │
│ [Choose file...]  [Remove Signature]  │
│                                       │
│ Adjust Signature                      │
│ Rotate: [====o====] 0°                │
│ Width:  [====o====] 150px             │
│ Opacity:[====o====] 100%              │
│ [Reset Position] [Center]             │
│                                       │
│ [Cancel] [📤 Sign & Send to Employee]│
└───────────────────────────────────────┘
```

---

## ✅ Testing Checklist

- [ ] Create new CPM checklist
- [ ] Verify email is NOT sent immediately
- [ ] Success modal shows "View & Sign" button
- [ ] Click "View & Sign" opens modal
- [ ] Upload PDF renders correctly
- [ ] Upload signature works
- [ ] Signature drag & drop works
- [ ] Rotation slider works
- [ ] Width slider works
- [ ] Opacity slider works
- [ ] Reset position button works
- [ ] Center button works
- [ ] Submit signed checklist works
- [ ] Email is sent to employee after signing
- [ ] `email_sent_to_employee` flag is set to 1
- [ ] Signed PDF is saved in database and file system

---

**Implementation Date:** April 29, 2026  
**Version:** 1.0  
**Status:** ✅ Ready for Testing
