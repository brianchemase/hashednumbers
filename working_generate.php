<?php
// Allow long execution
set_time_limit(0);

// --- DB CONNECTION ---
$host = "localhost";
$user = "root";
$pass = "";
$db   = "your_database";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}

// --- PREFIXES ---
$prefixes = [
    '110','111','112','113','114','115','700','701','702','703','704','705',
    '706','707','708','709','710','711','712','713','714','715','716','717',
    '718','719','720','721','722','723','724','725','726','727','728','729',
    '740','741','742','743','745','746','748','757','758','759','768','769',
    '790','791','792','793','794','795','796','797','798','799'
];

// --- PROGRESS FILE ---
$progressFile = "progress.json";

// Load progress
if (file_exists($progressFile)) {
    $progress = json_decode(file_get_contents($progressFile), true);
    $currentPrefixIndex = $progress['prefix_index'];
    $currentNumber = $progress['current_number'];
} else {
    $currentPrefixIndex = 0;
    $currentNumber = null;
}

echo "Starting job...\n\n";

// --- MAIN LOOP ---
for ($p = $currentPrefixIndex; $p < count($prefixes); $p++) {

    $prefix = $prefixes[$p];

    // Prefix number range
    $start = intval("254{$prefix}000000");
    $end   = intval("254{$prefix}999999");

    // Resume number
    if ($currentNumber === null) {
        $i = $start;
    } else {
        $i = $currentNumber;
        $currentNumber = null; // Reset once used
    }

    for (; $i <= $end; $i++) {

        $phone = strval($i);
        $hash = hash("sha256", $phone);

        // Insert the values
        $stmt = $conn->prepare("INSERT INTO phone_numbers (phone_number, hash) VALUES (?, ?)");
        $stmt->bind_param("ss", $phone, $hash);

        if (!$stmt->execute()) {
            echo "Insert error: " . $stmt->error . "\n";
        }

        // Save progress every 1000 entries
        if ($i % 1000 === 0) {
            file_put_contents($progressFile, json_encode([
                "prefix_index" => $p,
                "current_number" => $i
            ]));

            echo "Checkpoint saved: Prefix $prefix, Number $i\n";
        }
    }

    // Save end-of-prefix checkpoint
    file_put_contents($progressFile, json_encode([
        "prefix_index" => $p + 1,
        "current_number" => null
    ]));

    echo "Finished prefix $prefix\n\n";
}

echo "Job completed!\n";
?>



