<?php
include "classes/Account.php";
include "classes/Customer.php";


//The 4 accounts I used with the account number being my student no. and so on.
$accounts = [
    new Account(20917811, "Checking",-2000.00),
    new Account(20917812, "Savings",30000.0),
    new Account(20917813, "Payroll", 17000.00),
    new Account(20917814, "Deposit", 40000.00)
];

//For the customer name I used my name.
$customer = new Customer("James Jethro", "Dizon", $accounts);

include "includes/header.php";
?>

<h1>Name: <?= $customer->getFullName(); ?></h1>

<table>
    <tr>
        <th>Account Number</th>
        <th>Account Type</th>
        <th>Balance</th>
    </tr>

    <?php foreach ($customer->accounts as $account): ?>
        <tr>
            <td><?= $account->number; ?></td>
            <td><?= $account->type; ?></td>

            <?php if ($account->balance >= 0): ?>
                <td class="credit">
                    ₱<?= number_format($account->balance, 2); ?>
                </td>
            <?php else: ?>
                <td class="overdrawn">
                    ₱<?= number_format($account->balance, 2); ?>
                </td>
            <?php endif; ?>
        </tr>
    <?php endforeach; ?>

</table>

<?php include "includes/footer.php"; ?>
