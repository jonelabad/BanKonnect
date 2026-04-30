<?php
include 'connection.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    echo json_encode(['status'=>'error','message'=>'You must be logged in!']);
    exit();
}

$type = $_POST['type'] ?? '';
$amount = floatval($_POST['amount'] ?? 0);
$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT balance FROM users WHERE id=:id LIMIT 1");
$stmt->execute(['id'=>$user_id]);
$balance = $stmt->fetchColumn();

try {
    if ($type === 'Deposit') {
        $balance += $amount;
        $stmt = $pdo->prepare("UPDATE users SET balance=:balance WHERE id=:id");
        $stmt->execute(['balance'=>$balance,'id'=>$user_id]);

        $message = "Deposit successful! New balance: ₱" . number_format($balance,2);

    } elseif ($type === 'Withdraw') {
        if ($amount > $balance) {
            echo json_encode(['status'=>'error','message'=>"Insufficient funds! Current balance: ₱" . number_format($balance,2)]);
            exit();
        }
        $balance -= $amount;
        $stmt = $pdo->prepare("UPDATE users SET balance=:balance WHERE id=:id");
        $stmt->execute(['balance'=>$balance,'id'=>$user_id]);

        $message = "Withdrawal successful! New balance: ₱" . number_format($balance,2);

    } else {
        echo json_encode(['status'=>'error','message'=>'Invalid transaction type!']);
        exit();
    }

    // Insert transaction record
    $stmt = $pdo->prepare("INSERT INTO transactions (user_id,type,amount) VALUES (:uid,:type,:amt)");
    $stmt->execute(['uid'=>$user_id,'type'=>$type,'amt'=>$amount]);

    echo json_encode([
        'status' => 'success',
        'message' => $message,
        'balance' => $balance,
        'type' => $type,
        'amount' => $amount
    ]);

} catch(Exception $e) {
    echo json_encode(['status'=>'error','message'=>"Transaction failed: ".$e->getMessage()]);
}
