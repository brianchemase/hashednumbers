<?php
require_once "db.php";
// Allow long execution
set_time_limit(0);



$prefixes = [
    '110', '111', '112', '113', '114', '115', '700', '701', '702', '703',
    '704', '705', '706', '707', '708', '709', '710', '711', '712', '713',
    '714', '715', '716', '717', '718', '719', '720', '721', '722', '723',
    '724', '725', '726', '727', '728', '729', '740', '741', '742', '743',
    '745', '746', '748', '757', '758', '759', '768', '769', '790', '791',
    '792', '793', '794', '795', '796', '797', '798', '799'
];

// Pointer file
$pointerFile = "last_position.txt";

// Load last position
if (file_exists($pointerFile)) {
    $last = json_decode(file_get_contents($pointerFile), true);
    $prefixIndex = $last["prefix_index"];
    $current = $last["current"];
} else {
    $prefixIndex = 0;
    $current = null;
}

$conn = dbConnect();

for ($i = $prefixIndex; $i < count($prefixes); $i++) {

    $prefix = $prefixes[$i];

    $start = intval("254{$prefix}000000");
    $end   = intval("254{$prefix}999999");

    // Starting point
    if ($current === null) {
        $current = $start;
    }

    for ($number = $current; $number <= $end; $number++) {

        $phone = strval($number);
        $hash = hash('sha256', $phone);

        $stmt = $conn->prepare("INSERT INTO phone_numbers (phone_number, hash) VALUES (?, ?)");
        $stmt->bind_param("ss", $phone, $hash);
        $stmt->execute();

        // Save progress
        file_put_contents($pointerFile, json_encode([
            "prefix_index" => $i,
            "current" => $number + 1
        ]));
    }

    // Move to next prefix
    $current = null;
}

echo "Generation finished successfully.";
?>
