<?php
require 'includes/config.php';

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$labelMap = [
    4123 => 'Alfonso',
    4119 => 'Amadeo',
    4102 => 'Bacoor',
    4116 => 'Carmona',
    4100 => 'Cavite City',
    4101 => 'Cavite Naval Base',
    4114 => 'Dasmarinas',
    4124 => 'Bailen',
    4117 => 'Gen. Mariano Alvarez',
    4107 => 'Gen. Trias',
    4103 => 'Imus',
    4122 => 'Indang',
    4104 => 'Kawit',
    4113 => 'Magallanes',
    4112 => 'Maragondon',
    4121 => 'Mendez',
    4135 => 'Molino',
    4110 => 'Naic',
    4105 => 'Noveleta',
    4106 => 'Rosario',
    4118 => 'Silang',
    4120 => 'Tagaytay',
    4108 => 'Tanza',
    4111 => 'Ternate',
    4109 => 'Trece Martirez',

];

$sql = "SELECT postcode, COUNT(*) AS total_location FROM members WHERE postcode IN ('4123', '4119', '4102','4116', '4100', '4101', '4114','4124','4117','4107','4103','4122','4104','4113','4112','4121','4135','4110','4105','4106','4118','4120','4108','4111','4109') GROUP BY postcode";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $labels = [];
    $total_location = [];

    while ($row = $result->fetch_assoc()) {
        $label = isset($labelMap[$row['postcode']]) ? $labelMap[$row['postcode']] : 'Unknown';
        $labels[] = $label;
        $total_location[] = $row['total_location'];
    }

    $response = [
        'labels' => $labels,
        'total_location' => $total_location
    ];

    echo json_encode($response);
} else {
    echo json_encode([]);
}

$conn->close();
?>
