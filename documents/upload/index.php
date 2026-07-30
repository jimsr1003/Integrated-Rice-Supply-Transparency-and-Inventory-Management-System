<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_auth();

$title = 'Upload Document';
$activePage = 'documents';
include __DIR__ . '/../../includes/header.php';

$error = ''; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $documentType = trim($_POST['documentType'] ?? '');
    $businessName = trim($_POST['businessName'] ?? '');
    $permitNumber = trim($_POST['permitNumber'] ?? '');
    $expiryDate = trim($_POST['expiryDate'] ?? '');
    $taxId = trim($_POST['taxId'] ?? '');

    if (empty($_FILES['document']['name']) || $documentType === '' || $businessName === '' || $permitNumber === '') {
        $error = 'Please complete all required fields and choose a file.';
    } else {
        $uploadDir = __DIR__ . '/../../uploads';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $fileName = basename($_FILES['document']['name']);
        move_uploaded_file($_FILES['document']['tmp_name'], $uploadDir . '/' . $fileName);

        upload_document([
            'userId' => current_user_id() ?? '',
            'documentType' => $documentType,
            'fileName' => $fileName,
            'fileUrl' => '/uploads/' . $fileName,
            'status' => 'pending',
            'ocrData' => [
                'businessName' => $businessName,
                'permitNumber' => $permitNumber,
                'expiryDate' => $expiryDate,
            ],
        ]);

        header('Location: ' . url('documents/'));
        exit;
    }
}
?>
<h2>Upload Document</h2>
<p class="muted">Submit required business documents.</p>
<?php if ($error !== ''): ?>
    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>
<form method="post" enctype="multipart/form-data">
    <div class="form-group">
        <label for="documentType">Document Type</label>
        <select id="documentType" name="documentType">
            <option value="permit">Import/Business Permit</option>
            <option value="certificate">Certificate of Registration</option>
            <option value="business_registration">Business Registration</option>
            <option value="tax_id">Tax ID/TIN</option>
        </select>
    </div>
    <div class="form-group">
        <label for="document">Upload File</label>
        <input id="document" name="document" type="file" accept=".pdf,.jpg,.jpeg,.png" required>
    </div>
    <div class="form-group">
        <label for="businessName">Business Name</label>
        <input id="businessName" name="businessName" type="text" value="<?php echo htmlspecialchars($_POST['businessName'] ?? ''); ?>" required>
    </div>
    <div class="form-group">
        <label for="permitNumber">Permit/Reference Number</label>
        <input id="permitNumber" name="permitNumber" type="text" value="<?php echo htmlspecialchars($_POST['permitNumber'] ?? ''); ?>" required>
    </div>
    <div class="form-group">
        <label for="expiryDate">Expiry Date</label>
        <input id="expiryDate" name="expiryDate" type="date" value="<?php echo htmlspecialchars($_POST['expiryDate'] ?? ''); ?>">
    </div>
    <div class="form-group">
        <label for="taxId">Tax ID/TIN</label>
        <input id="taxId" name="taxId" type="text" value="<?php echo htmlspecialchars($_POST['taxId'] ?? ''); ?>">
    </div>
    <button class="btn btn-primary" type="submit">Upload Document</button>
</form>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
