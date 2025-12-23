<?php
include 'db.php';

$registration_id = 1;
$amount = 800;

$sql = "INSERT INTO payment
        (registration_id, amount, payment_method, status)
        VALUES
        ($registration_id, $amount, 'PromptPay', 'Success')";

$conn->query($sql);
echo "ชำระเงินเรียบร้อย";
?>