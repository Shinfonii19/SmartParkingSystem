<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $monthYear = $_POST['month-year'];
    $dateFrom = $monthYear . '-01';
    $dateTo = date('Y-m-t', strtotime($dateFrom)); // Get the last date of the selected month

    try {
        $pdo = new PDO('mysql:host=localhost;dbname=parktb', 'root', '');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sql = "SELECT date, COUNT(date) AS NUMBER, SUM(price) AS total FROM precord WHERE date BETWEEN :dateFrom AND :dateTo GROUP BY date";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':dateTo', $dateTo);
$stmt->execute();
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($results) {
    // Pagination
    $recordsPerPage = 7;
    $totalRecords = count($results);
    $totalPages = ceil($totalRecords / $recordsPerPage);

    // Check if page number is provided
    $currentPage = isset($_POST['page']) ? $_POST['page'] : 1;
    $start = ($currentPage - 1) * $recordsPerPage;
    $end = $start + $recordsPerPage;

    // Slice the results based on pagination
    $paginatedResults = array_slice($results, $start, $recordsPerPage);

    // Prepare data for the chart
    $dates = [];
    $totals = [];
    foreach ($results as $row) {
        $dates[] = $row['date'];
        $totals[] = $row['total'];
    }

    // Output the chart data and table
    echo '<input type="hidden" id="chart-dates" value="' . htmlspecialchars(json_encode($dates)) . '">';
    echo '<input type="hidden" id="chart-totals" value="' . htmlspecialchars(json_encode($totals)) . '">';

    echo '<div class="chart-container"><canvas id="collectionChart" width="800" height="180"></canvas></div>';
    echo '<div class="table-container">';
    echo '<table class="table table-striped table-smaller mt-2">';
    echo '<thead><tr><th>Date</th><th>Total Park</th><th>Total Money</th></tr></thead><tbody>';
    foreach ($paginatedResults as $row) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars($row['date']) . '</td>';
        echo '<td>' . htmlspecialchars($row['NUMBER']) . '</td>';
        echo '<td>' . htmlspecialchars($row['total']) . '</td>';
        echo '</tr>';
    }
    echo '</tbody></table>';

    // Pagination links
    echo '<div class="text-center">';
    if ($totalPages > 1) {
        for ($i = 1; $i <= $totalPages; $i++) {
            echo '<button class="btn btn-sm btn-info pagination-link" data-page="' . $i . '">' . $i . '</button> ';
        }
    }
    echo '</div>';

    echo '</div>';
} else {
    echo '<div class="alert alert-warning" role="alert">No records found for the selected month.</div>';
}
} catch (PDOException $e) {
    echo '<div class="alert alert-danger" role="alert">Database error: ' . htmlspecialchars($e->getMessage()) . '</div>';
}
?>

