<?php
include "config.php";

$result = mysqli_query($conn, "SELECT * FROM items ORDER BY id DESC");

echo "<table>
<tr>
<th>ID</th><th>Type</th><th>Name</th><th>Category</th>
<th>Location</th><th>Date</th><th>Contact</th><th>Email</th><th>Action</th>
</tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['item_type']}</td>
        <td>{$row['item_name']}</td>
        <td>{$row['category']}</td>
        <td>{$row['location']}</td>
        <td>{$row['item_date']}</td>
        <td>{$row['contact']}</td>
        <td>{$row['email']}</td>
        <td><a href='delete.php?id={$row['id']}'>Delete</a></td>
    </tr>";
}
echo "</table>";
?>
