# PDF Signing Implementation for CPM Checklist Submission

## Overview
This implementation adds interactive PDF preview and digital signature overlay functionality to the CPM Checklist Submission feature. Employees can upload a PDF checklist, attach their signature image directly onto the PDF with drag-and-drop positioning, rotation, and resize capabilities, then submit the signed document.

## Features Added

### 1. PDF Canvas Rendering
- PDF is rendered on an HTML5 canvas using PDF.js library
- High-quality rendering at 1.5x scale for clarity
- First page of PDF is displayed automatically
- Canvas-based approach allows signature overlay

### 2. Signature Upload & Attachment
- File upload input accepts any image format (PNG, JPG, GIF, etc.)
- Signature appears as draggable overlay on top of PDF
- **Drag & Drop**: Click and drag signature to desired position on PDF
- **Rotate**: 0-360 degrees with slider control
- **Resize**: Drag corner handle or use width slider (50-400px)
- **Opacity**: Adjust transparency (0-100%)
- Reset position and Center buttons for quick adjustments
- Visual border shows signature is selected and movable
- Signature is required before submission

### 3. PDF Generation with Signature
- Signature overlay is merged with PDF on canvas
- Combined image is converted back to PDF using jsPDF
- Final signed PDF maintains original dimensions
- Uploaded to server as a single merged PDF file

### 4. Backend Processing
- Signed PDF (with embedded signature) is saved
- Original signature image data is also stored separately for records
- Files are stored in `writable/uploads/cpm_submissions/`
- Database stores both the signed PDF filename and signature data reference

### 5. Viewing Submitted Documents
- After submission, checklist displays success message with submission date
- **View Checklist** button: Opens original blank checklist template
- **View Signed PDF** button: Opens the submitted signed PDF in new tab
- Signed PDF includes the user's signature overlay as merged in submission
- Only the submitting user can view their submitted PDF (access control)

## Files Modified

### 1. `app\Views\Employee\CPMChecklistSubmission.php`
- Changed modal size from default to `modal-lg` for better preview
- Added PDF canvas rendering container with signature overlay
- Added draggable signature overlay div with resize handle
- Added signature upload input (accepts all image formats)
- Added transformation controls: rotate (0-360°), width (50-400px), opacity (0-100%)
- Added reset position and center buttons
- Added remove signature button
- Included PDF.js and jsPDF libraries via CDN

### 2. `app\Views\JS\Employee\CPMChecklistSubmission.php`
- Added signature image upload handler
- Added PDF upload handler to show/hide preview
- Added signature validation (prevents submission if no image uploaded)
- Added rotate and resize slider controls with real-time preview
- Added canvas-based image transformation (applies rotation and scaling)
- Added signature data to form submission (base64 encoded with transformations)
- Added reset and remove signature functionality

### 3. `app\Controllers\EmployeeController.php`
- Modified `submitCpmChecklist()` method to handle signed PDF blob
- Added signature data storage (base64 image)
- Modified `getPendingCpmChecklists()` to include submitted file info and submission date
- Added `viewSubmittedPdf()` method to display signed PDF with access control
- PDF served with inline disposition to display in browser

### 4. `app\Models\CpmSubmissionModel.php`
- Added `signature_file` to `$allowedFields` array

### 5. Routes (`app\Config\Routes.php`)
- Added route: `employee/viewSubmittedPdf/(:num)` → `EmployeeController::viewSubmittedPdf/$1`
- Existing route for viewing original checklist: `employee/viewCpmChecklist/(:num)`

### 6. Database Migration
- Created migration: `app\Database\Migrations\2026-04-28-000001_AddSignatureFileToCpmSubmissions.php`
- Added `signature_file` column to `tblcpm_submissions` table

## Installation Steps

### Step 1: Run Database Migration
Option A - Using CodeIgniter CLI:
```bash
php spark migrate
```

Option B - Manual SQL:
```sql
ALTER TABLE `tblcpm_submissions` 
ADD COLUMN `signature_file` VARCHAR(255) NULL AFTER `submitted_file`;
```

### Step 2: Verify Permissions
Ensure the upload directory is writable:
```bash
chmod 755 writable/uploads/cpm_submissions/
```

### Step 3: Clear Cache (if applicable)
```bash
php spark cache:clear
```

## How It Works

### User Flow:
1. Employee clicks "Submit" on a pending checklist
2. Modal opens with file upload field
3. Employee selects a PDF file
4. PDF is rendered on canvas (first page displayed)
5. Signature upload field appears below the preview
6. Employee uploads a signature image file (PNG, JPG, etc.)
7. Signature appears as draggable overlay on top of the PDF
8. Employee drags signature to desired position on the PDF
9. Employee adjusts:
   - **Position**: Drag signature anywhere on PDF
   - **Rotation**: 0-360° using slider
   - **Size**: Drag corner handle or use width slider (50-400px)
   - **Opacity**: Adjust transparency (0-100%)
10. Employee can use "Reset Position" or "Center" buttons for quick placement
11. Employee clicks "Submit Checklist"
12. System validates:
    - PDF file is present
    - Signature image is uploaded
13. Signature overlay is merged with PDF on canvas
14. Combined canvas is converted to PDF using jsPDF
15. Signed PDF is uploaded to server
16. Submission record is created with signed PDF

### Technical Flow:
1. PDF file input change event triggers `handlePdfUpload()`
2. PDF is validated and preview is shown using `createObjectURL()`
3. Signature file input change event triggers `handleSignatureUpload()`
4. Signature image is loaded and displayed in preview
5. Slider controls update CSS transform in real-time
6. On submit, `getTransformedSignature()` is called:
   - Creates temporary canvas element
   - Applies rotation and scale transformations
   - Draws transformed image on canvas
   - Converts to base64 PNG data URL
7. FormData includes PDF file, transformed signature data, rotation, and scale values
8. Backend extracts signature data and saves as image file
9. Both filenames are stored in database

## Dependencies

### Frontend:
- **HTML5 Canvas API**: For image transformation (native browser support)
- **FileReader API**: For reading uploaded images (native browser support)
- **Bootstrap 5**: For UI components (sliders, buttons, modals)
- No external JavaScript libraries required!

### Backend:
- CodeIgniter 4
- PHP 8.1+
- GD or Imagick extension (for image processing)

## File Storage

### Upload Directory:
`writable/uploads/cpm_submissions/`

### File Naming:
- PDF: Random name generated by CodeIgniter
- Signature: `signature_{checklist_id}_{timestamp}.{png|jpg}`

## Future Enhancements (Optional)

1. **PDF Annotation**: Embed signature directly into PDF using a library like FPDI
2. **Signature Templates**: Allow users to save and reuse signatures
3. **Multi-page Preview**: Add pagination for multi-page PDFs
4. **Signature Verification**: Add cryptographic signature verification
5. **Mobile Optimization**: Improve touch signature capture on mobile devices

## Troubleshooting

### Signature not saving:
- Check `writable/uploads/cpm_submissions/` directory permissions
- Verify PHP has write permissions
- Check PHP error logs

### Preview not showing:
- Ensure browser supports PDF embed (most modern browsers do)
- Check PDF file is not corrupted
- Verify file type is actually application/pdf

### SignaturePad not loading:
- Check internet connection (CDN dependency)
- Verify no JavaScript errors in browser console
- Ensure bootstrap modal is properly initialized

## Security Considerations

1. File type validation ensures only PDFs are accepted
2. File uploads are stored outside web root
3. Signature data is sanitized and validated
4. Access control verifies checklist belongs to user
5. Prevents duplicate submissions

## Browser Compatibility

- Chrome/Edge: Full support
- Firefox: Full support
- Safari: Full support
- Mobile browsers: Touch signature supported

---

**Implementation Date**: April 28, 2026
**Version**: 1.0
**Status**: Ready for testing
