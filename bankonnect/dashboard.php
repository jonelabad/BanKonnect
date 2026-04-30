<?php
include 'connection.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "Please log in first!";
    header("Location: login.php");
    exit();
}

// Get current balance
$stmt = $pdo->prepare("SELECT balance FROM users WHERE id = :id LIMIT 1");
$stmt->execute(['id' => $_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
$balance = $user ? $user['balance'] : 0;

// Get recent transactions for receipt table
$stmt2 = $pdo->prepare("SELECT * FROM transactions WHERE user_id = :id ORDER BY created_at DESC LIMIT 10");
$stmt2->execute(['id' => $_SESSION['user_id']]);
$transactions = $stmt2->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en" class="">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Dashboard</title>
<script src="https://cdn.tailwindcss.com"></script>
<script>tailwind.config = { darkMode: 'class' }</script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
<style>
.bank-primary { background-color: #003366; }
.bank-text-primary { color: #003366; }
.sidebar-link:hover { background-color: #001f3f; }
.deposit-btn { background-color: #10B981; }
.withdraw-btn { background-color: #EF4444; }
.check-btn { background-color: #3B82F6; }
</style>
</head>

<body class="bg-gray-100 dark:bg-gray-900 dark:text-gray-200 min-h-screen flex transition-colors duration-300" >

<!-- SIDEBAR -->
<aside class="w-64 bank-primary text-white hidden md:flex flex-col flex-shrink-0 shadow-lg">
    <div class="p-6 text-2xl font-extrabold flex items-center border-b border-blue-800">
        <i class="fa-solid fa-landmark mr-3 text-blue-300"></i> BanKonnect
    </div>

    <nav class="flex-grow p-4 space-y-2">
        <a href="dashboard.php" class="sidebar-link flex items-center p-3 rounded-lg bg-blue-800">
            <i class="fa-solid fa-house w-5 h-5 mr-3"></i> Dashboard
        </a>
        <a href="logout.php" class="sidebar-link flex items-center p-3 rounded-lg transition">
            <i class="fa-solid fa-arrow-right-from-bracket w-5 h-5 mr-3"></i> Logout
        </a>
    </nav>
</aside>

<!-- MAIN CONTENT -->
<div class="flex-grow flex flex-col">
<header class="bg-white dark:bg-gray-800 shadow-md p-4 flex justify-between items-center sticky top-0 z-20 transition-colors duration-300">
    <h1 class="text-xl font-semibold bank-text-primary dark:text-blue-400">
        Welcome, <?php echo htmlspecialchars($_SESSION['fullname']); ?>
    </h1>

    <button id="darkModeToggle" aria-label="Toggle Dark Mode" class="focus:outline-none p-2 rounded hover:bg-gray-300 dark:hover:bg-gray-700 transition">
        <i id="toggleIcon" class="fa-solid fa-moon text-gray-700 dark:text-yellow-300 text-lg"></i>
    </button>
</header>

<main class="p-6 space-y-8">
<section>
    <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200 mb-4">Quick Actions</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <button id="depositBtn" class="deposit-btn text-white p-10 rounded-xl shadow-xl hover:shadow-2xl transition transform hover:scale-[1.01] flex flex-col items-center">
            <i class="fa-solid fa-circle-plus text-5xl mb-3"></i>
            <span class="text-2xl font-semibold">Deposit Funds</span>
        </button>

        <button id="withdrawBtn" class="withdraw-btn text-white p-10 rounded-xl shadow-xl hover:shadow-2xl transition transform hover:scale-[1.01] flex flex-col items-center">
            <i class="fa-solid fa-circle-minus text-5xl mb-3"></i>
            <span class="text-2xl font-semibold">Withdraw Cash</span>
        </button>

        <button id="checkBalanceBtn" class="check-btn text-white p-10 rounded-xl shadow-xl hover:shadow-2xl transition transform hover:scale-[1.01] flex flex-col items-center">
            <i class="fa-solid fa-magnifying-glass-dollar text-5xl mb-3"></i>
            <span class="text-2xl font-semibold">Check Balance</span>
        </button>
    </div>
</section>

<!-- RECEIPT TABLE -->
<section class="mt-10">
    <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200 mb-4">Recent Transactions</h2>
    <div class="overflow-x-auto">
    <table id="transactionsTable" class="min-w-full bg-white dark:bg-gray-800 rounded-lg shadow">
    <thead class="bg-gray-200 dark:bg-gray-700">
        <tr>
            <th>#</th>
            <th>Type</th>
            <th>Amount</th>
            <th>Date</th>
            <th>Action</th>
        </tr>
    </thead>
<tbody>
<?php foreach($transactions as $i => $t): ?>
<tr class="border-b dark:border-gray-600">

    <td><?= $i+1 ?></td>
    <td><?= htmlspecialchars($t['type']) ?></td>
    <td>₱<?= number_format($t['amount'],2) ?></td>
    <td><?= date('F d, Y h:i A', strtotime($t['created_at'])) ?></td>

    <td>
        <button 
            class="viewReceiptBtn bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700"
            data-type="<?= htmlspecialchars($t['type']) ?>"
            data-amount="<?= $t['amount'] ?>"
            data-date="<?= date('F d, Y h:i A', strtotime($t['created_at'])) ?>"
        >
            View
        </button>
    </td>

</tr>
<?php endforeach; ?>
</tbody>
</table>
    </div>
</section>

</main>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <?php if (isset($_SESSION['success'])): ?>
        <script>
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: '<?php echo $_SESSION['success']; ?>',
            showConfirmButton: false,
            timer: 2500,
            timerProgressBar: true
        });
        </script>
    <?php unset($_SESSION['success']); endif; ?>
    <script>
        document.addEventListener('click', function(e) {
    if (e.target.classList.contains('viewReceiptBtn')) {
        
        let type = e.target.dataset.type;
        let amount = parseFloat(e.target.dataset.amount).toFixed(2);
        let date = e.target.dataset.date;

        Swal.fire({
            title: 'Transaction Receipt',
            icon: 'info',
            html: `
                <div style="text-align:left; font-size:16px;">
                    <strong>🧾 RECEIPT</strong><br><br>
                    <b>Transaction:</b> ${type}<br>
                    <b>Amount:</b> ₱${amount}<br>
                    <b>Date:</b> ${date}<br><br>
                </div>
            `,
            confirmButtonText: 'Close'
        });
    }
});
    </script>
<script>
const toggleBtn = document.getElementById('darkModeToggle');
const toggleIcon = document.getElementById('toggleIcon');
const htmlEl = document.documentElement;
function loadTheme() {
    const saved = localStorage.getItem('theme');
    if(saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)){
        htmlEl.classList.add('dark');
        toggleIcon.classList.remove('fa-moon');
        toggleIcon.classList.add('fa-sun');
    } else {
        htmlEl.classList.remove('dark');
        toggleIcon.classList.remove('fa-sun');
        toggleIcon.classList.add('fa-moon');
    }
}
toggleBtn.addEventListener('click', ()=>{
    if(htmlEl.classList.contains('dark')){
        htmlEl.classList.remove('dark');
        localStorage.setItem('theme','light');
        toggleIcon.classList.remove('fa-sun');
        toggleIcon.classList.add('fa-moon');
    } else {
        htmlEl.classList.add('dark');
        localStorage.setItem('theme','dark');
        toggleIcon.classList.remove('fa-moon');
        toggleIcon.classList.add('fa-sun');
    }
});
loadTheme();

// User balance from PHP
let userBalance = <?php echo json_encode($balance); ?>;

document.getElementById('checkBalanceBtn').addEventListener('click', ()=>{
    Swal.fire({
        title: 'Your Account Balance',
        html: `<strong style="color:green;">₱${parseFloat(userBalance).toFixed(2)}</strong>`,
        icon: 'info',
        confirmButtonText: 'OK',
        background: htmlEl.classList.contains('dark') ? '#1F2937' : '#fff',
        color: htmlEl.classList.contains('dark') ? '#fff' : '#000'
    });
});

// Deposit
document.getElementById('depositBtn').addEventListener('click', async () => {
    const { value: amount } = await Swal.fire({
        title: 'Deposit Funds',
        input: 'number',
        inputLabel: 'Enter amount to deposit',
        inputAttributes: { min: 0, step: 0.01 },
        showCancelButton: true
    });

    if (amount) {
        const response = await fetch('transaction.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `type=Deposit&amount=${amount}`
        });

        const result = await response.json();

        Swal.fire({
            icon: result.status === 'success' ? 'success' : 'error',
            title: result.status === 'success' ? 'Transaction Receipt' : 'Oops...',
            html: result.status === 'success'
                ? `
                    <div style="text-align:left; font-size:16px;">
                        <strong>🧾 RECEIPT</strong><br><br>
                        <b>Transaction:</b> ${result.type}<br>
                        <b>Amount:</b> ₱${parseFloat(result.amount).toFixed(2)}<br>
                        <b>New Balance:</b> ₱${parseFloat(result.balance).toFixed(2)}<br><br>
                        <small>${new Date().toLocaleString()}</small>
                    </div>
                  `
                : result.message,
            confirmButtonText: 'OK'
        }).then(() => {
            if (result.status === 'success') location.reload();
        });
    }
});

// Withdraw
document.getElementById('withdrawBtn').addEventListener('click', async () => {
    const { value: amount } = await Swal.fire({
        title: 'Withdraw Funds',
        input: 'number',
        inputLabel: 'Enter amount to withdraw',
        inputAttributes: { min: 0, step: 0.01 },
        showCancelButton: true
    });

    if (amount) {
        const response = await fetch('transaction.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `type=Withdraw&amount=${amount}`
        });

        const result = await response.json();

        Swal.fire({
            icon: result.status === 'success' ? 'success' : 'error',
            title: result.status === 'success' ? 'Transaction Receipt' : 'Oops...',
            html: result.status === 'success'
                ? `
                    <div style="text-align:left; font-size:16px;">
                        <strong>🧾 RECEIPT</strong><br><br>
                        <b>Transaction:</b> ${result.type}<br>
                        <b>Amount:</b> ₱${parseFloat(result.amount).toFixed(2)}<br>
                        <b>New Balance:</b> ₱${parseFloat(result.balance).toFixed(2)}<br><br>
                        <small>${new Date().toLocaleString()}</small>
                    </div>
                  `
                : result.message,
            confirmButtonText: 'OK'
        }).then(() => {
            if (result.status === 'success') location.reload();
        });
    }
});
</script>


    <script>
        <?php if (isset($_SESSION['success'])): ?>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '<?php echo $_SESSION['success']; ?>',
            confirmButtonText: 'OK'
        });
        <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: '<?php echo $_SESSION['error']; ?>',
            confirmButtonText: 'OK'
        });
        <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
    </script>
    <script>
$(document).ready(function() {
    $('#transactionsTable').DataTable({
        pageLength: 5,
        lengthMenu: [5, 10, 25, 50],
        language: {
            search: "Search:",
            lengthMenu: "Show _MENU_ entries",
            info: "Showing _START_ to _END_ of _TOTAL_ transactions",
            infoEmpty: "No transactions found",
            infoFiltered: "(filtered from _MAX_ total transactions)",
            paginate: {
                previous: "Prev",
                next: "Next"
            }
        }
    });
});
</script>

</body>
</html>
