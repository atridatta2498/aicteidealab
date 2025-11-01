<form method="post" action="update_equipment.php">
    <h2>Company Information</h2>
    <input type="text" name="company_name" placeholder="Company Name" required><br>
    <input type="text" name="contact_person" placeholder="Contact Person" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="text" name="phone" placeholder="Phone" required><br><br>

    <h2>Equipment Information</h2>
    <?php
    $conn = new mysqli("localhost", "root", "", "aicte");
    $result = $conn->query("SELECT * FROM equipment WHERE company_id IS NULL");
    $i = 1;
    while ($row = $result->fetch_assoc()) {
    ?>
        <input type="hidden" name="equipment_id[]" value="<?= $row['id'] ?>">
        <strong><?= $i++ . ". " . htmlspecialchars($row['name']) ?></strong><br>
        Specs: <pre><?= htmlspecialchars($row['specifications']) ?></pre><br>
        Quantity: <?= $row['quantity'] ?><br>
        Cost per unit: <input type="number" step="0.01" name="cost_per_unit[]" required><br>
        Remarks: <textarea name="remarks[]" required></textarea><br><br>
    <?php } ?>
    <input type="submit" value="Submit All">
</form>
