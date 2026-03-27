<?php
include "config.php";

if(!isset($_GET['id'])){
    echo "No trip selected";
    exit;
}

$trip_id = intval($_GET['id']);

$result = $conn->query("
SELECT amount, date, description 
FROM expenses 
WHERE category = $trip_id
ORDER BY date DESC
");

if($result->num_rows == 0){
    echo "No expenses found for this trip";
    exit;
}

echo "<table width='100%'>
<tr>
<th>Amount</th>
<th>Date</th>
<th>Description</th>
</tr>";

while($row = $result->fetch_assoc()){
    echo "<tr>
        <td>₹ ".$row['amount']."</td>
        <td>".$row['date']."</td>
        <td>".$row['description']."</td>
    </tr>";
}

echo "</table>";
?>