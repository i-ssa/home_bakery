<?php
require_once '../autoload.php';

$forms = new Forms();
$formContent = $forms->signUp();

ob_start();
?>
<?php echo $formContent; ?>
<?php
$content = ob_get_clean();
include '../templates/layout.php';