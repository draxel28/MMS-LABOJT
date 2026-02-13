<?php
require 'includes/config.php';

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$labelMap = [
    14 => 'DEET 1',
    15 => 'DEET 2',
    17 => 'DEET 3',
    18 => 'DIT-1',
    19 => 'DIT-2',
    20 => 'DIT-3',
    21 => 'DOMT 1',
    22 => 'DOMT 2',
    23 => 'DOMT 3',
];

$sql = "SELECT membership_type, COUNT(*) AS total_members FROM members WHERE membership_type IN ('14', '15', '17','18', '19', '20', '21','22','23') GROUP BY membership_type";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $labels = [];
    $total_members = [];

    while ($row = $result->fetch_assoc()) {

        $label = isset($labelMap[$row['membership_type']]) ? $labelMap[$row['membership_type']] : 'Unknown';
        
        $labels[] = $label;
        $total_members[] = $row['total_members'];
    }

    $response = [
        'labels' => $labels,
        'total_members' => $total_members
    ];


    echo json_encode($response);
} else {
    
    echo json_encode([]);
}

$conn->close();
?>
