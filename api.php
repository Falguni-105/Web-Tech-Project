<?php
include 'config.php';
$user_id = $_SESSION['user_id'];

if($_GET['type']=='monthly'){
    $months = [];
    $amounts = [];

    for($i=5;$i>=0;$i--){
        $date = date("Y-m", strtotime("-$i months"));
        $monthName = date("M", strtotime($date));
        $sum = $conn->query("SELECT SUM(amount) as total FROM expenses 
            WHERE user_id=$user_id AND DATE_FORMAT(expense_date,'%Y-%m')='$date'")
            ->fetch_assoc()['total'] ?? 0;

        $months[] = $monthName;
        $amounts[] = $sum;
    }

    echo json_encode(['months'=>$months,'amounts'=>$amounts]);
}

if($_GET['type']=='budget'){
    $budget = 20000;
    $spent = 14236;
    echo json_encode(['budget'=>$budget,'spent'=>$spent]);
}
?>