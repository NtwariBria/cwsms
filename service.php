<?php
session_start();
include("db.php");

if(isset($_POST['save'])) {
    $plate = $_POST['plateNumber'];
    $package = $_POST['packageNumber'];
    $date = $_POST['serviceDate'];

    $sql = "INSERT INTO ServicePackage 
            (ServiceDate, PlateNumber, PackageNumber)
            VALUES ('$date', '$plate', '$package')";
    mysqli_query($conn, $sql);
}
?>

<?php include("includes/header.php"); ?>

<h2>Service Record</h2>

<form method="POST">
    <input type="text" name="plateNumber" placeholder="Plate Number" required>
    <input type="number" name="packageNumber" placeholder="Package Number" required>
    <input type="date" name="serviceDate" required>
    <button type="submit" name="save">Save</button>
</form>
<h3>All Service Records</h3>

<table class="dashboard-table">
<tr>
    <th>ID</th>
    <th>Plate</th>
    <th>Package</th>
    <th>Date</th>
    <th>Action</th>
</tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM ServicePackage");

while($row = mysqli_fetch_assoc($result)) {
?>
<tr>
    <td><?php echo $row['RecordNumber']; ?></td>
    <td><?php echo $row['PlateNumber']; ?></td>
    <td><?php echo $row['PackageNumber']; ?></td>
    <td><?php echo $row['ServiceDate']; ?></td>
    <td>
        <a href="edit.php?id=<?php echo $row['RecordNumber']; ?>">Edit</a>
        <a href="delete.php?id=<?php echo $row['RecordNumber']; ?>">Delete</a>
    </td>
</tr>
<?php } ?>
</table>

<?php include("includes/footer.php"); ?>