<?php
session_start();
include('db.php');
 
if (!isset($_SESSION['login_id'])) {
    header('Location: index.php');
    exit;
}
 
$min_max_query = "SELECT 
                    MIN(TRUNC(CREATE_TIME)) as min_date,
                    MAX(TRUNC(CREATE_TIME)) as max_date
                  FROM CONSULTATION_DOCTORDESK 
                  WHERE TYPE = 'med'";
$min_max_stid = oci_parse($conn, $min_max_query);
oci_execute($min_max_stid);
$date_range = oci_fetch_assoc($min_max_stid);

$min_date = $date_range['MIN_DATE'] ? date('Y-m-d', strtotime($date_range['MIN_DATE'])) : date('Y-m-d');
$max_date = $date_range['MAX_DATE'] ? date('Y-m-d', strtotime($date_range['MAX_DATE'])) : date('Y-m-d');

oci_free_statement($min_max_stid);
 
$default_from_date = $min_date;
$default_to_date = $max_date;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Welcome - Hospital Management Information System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f8f0;
        }
         
        .header {
            background-color: #80c080;
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .project-title {
            font-size: 24px;
            font-weight: bold;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .user-name {
            font-size: 16px;
        }
        
        .logout-btn {
            background-color: #e74c3c;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
        }
        
        .logout-btn:hover {
            background-color: #c0392b;
        }
         
        .main-content {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 20px;
        }
         
        .report-section {
            background-color: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        
        .section-title {
            font-size: 22px;
            color: #2d5a2d;
            margin-bottom: 25px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e0e0e0;
        }
        
        .date-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .form-group {
            display: flex;
            flex-direction: column;
        }
        
        .form-group label {
            margin-bottom: 8px;
            color: #333;
            font-weight: bold;
        }
        
        .form-group input[type="date"] {
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }
        
        .generate-btn {
            background-color: #80c080;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: background-color 0.3s;
            grid-column: 1 / -1;
            justify-self: start;
        }
        
        .generate-btn:hover {
            background-color: #66b366;
        }
         
        .results-section {
            background-color: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
         
        .status-legend {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 20px;
            padding: 15px;
            background-color: #f9f9f9;
            border-radius: 5px;
        }
        
        .legend-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .legend-color {
            width: 15px;
            height: 15px;
            border-radius: 3px;
        }
        
        .legend-text {
            font-size: 14px;
        }
         
        .detailed-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 14px;
        }
        
        .detailed-table th,
        .detailed-table td {
            padding: 10px;
            text-align: left;
            border: 1px solid #e0e0e0;
        }
        
        .detailed-table th {
            background-color: #80c080;
            color: white;
            position: sticky;
            top: 0;
        }
        
        .detailed-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        .status-cell {
            font-weight: bold;
            padding: 4px 8px;
            border-radius: 3px;
            text-align: center;
            display: inline-block;
        }
        
        .fully {
            background-color: #d4edda;
            color: #155724;
        }
        
        .partial {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .notgiven {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .pending {
            background-color: #cce5ff;
            color: #004085;
        }
        
        .zero-stock {
            background-color: #d1ecf1;
            color: #0c5460;
        }
        
        .expired {
            background-color: #e2e3e5;
            color: #383d41;
        }
        
        .canceled {
            background-color: #f8d7da;
            color: #721c24;
            font-weight: bold;
        }
        
        .notapproved {
            background-color: #ffcccc;
            color: #990000;
            font-weight: bold;
        }
         
        .export-btn {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 20px;
        }
        
        .export-btn:hover {
            background-color: #2980b9;
        }
         
        .no-results {
            text-align: center;
            padding: 40px;
            color: #666;
            font-size: 18px;
            background-color: #f9f9f9;
            border-radius: 8px;
            border: 1px dashed #ccc;
        }
        
        .no-results-icon {
            font-size: 48px;
            margin-bottom: 15px;
            color: #999;
        }
        
        .error-box {
            background-color: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #dc3545;
        }
        
        .info-box {
            background-color: #d1ecf1;
            color: #0c5460;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #0c5460;
        }
         
        @media (max-width: 1024px) {
            .main-content {
                max-width: 100%;
                padding: 10px;
            }
            
            .detailed-table {
                display: block;
                overflow-x: auto;
            }
        }
        
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .user-info {
                flex-direction: column;
                gap: 10px;
            }
            
            .date-form {
                grid-template-columns: 1fr;
            }
            
            .generate-btn {
                width: 100%;
            }
            
            .detailed-table th,
            .detailed-table td {
                padding: 8px 5px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="project-title">Hospital Management Information System</div>
        <div class="user-info">
            <div class="user-name">Welcome, <?php echo $_SESSION['user_name']; ?></div>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Report Form Section -->
        <div class="report-section">
            <h2 class="section-title">Prescription Medicine Dispensing Report</h2>
            <form method="post" action="" id="reportForm">
                <div class="date-form">
                    <div class="form-group">
                        <label for="from_date">From Date</label>
                        <input type="date" id="from_date" name="from_date" 
                               value="<?php echo isset($_POST['from_date']) ? $_POST['from_date'] : $default_from_date; ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="to_date">To Date</label>
                        <input type="date" id="to_date" name="to_date" 
                               value="<?php echo isset($_POST['to_date']) ? $_POST['to_date'] : $default_to_date; ?>" 
                               required>
                    </div>
                    
                    <button type="submit" name="generate" class="generate-btn">
                        Generate Report
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Results Section -->
        <div class="results-section">
            <?php
            if (isset($_POST['generate'])) {
                $from_date = $_POST['from_date'];
                $to_date = $_POST['to_date'];
                
                echo '<div class="info-box">';
                echo '<strong>Report Period:</strong> ' . date('d-M-Y', strtotime($from_date)) . ' to ' . date('d-M-Y', strtotime($to_date));
                echo '</div>';
                
                try { 
                    $query = "
                        WITH PrescriptionSummary AS (
                          SELECT 
                            PID AS Prescription_ID,
                            MAX(VISIT_NR) AS Visit_Number,
                            MAX(CREATE_ID) AS Create_ID,
                            COUNT(*) AS Total_Medicines,
                            SUM(CASE WHEN STATUS = 'issue' THEN 1 ELSE 0 END) AS Issued_Count,
                            SUM(CASE WHEN STATUS = 'request' THEN 1 ELSE 0 END) AS Requested_Count,
                            SUM(CASE WHEN STATUS = 'cancel' THEN 1 ELSE 0 END) AS Cancelled_Count,
                            SUM(CASE WHEN STATUS = '1' THEN 1 ELSE 0 END) AS NotApproved_Count,
                            MAX(CREATE_TIME) AS Last_Prescription_Date,
                            MAX(PRESCRIPTION_EXPIRY_DATE) AS Prescription_Expiry_Date
                          FROM CONSULTATION_DOCTORDESK
                          WHERE TYPE = 'med'
                          AND TRUNC(CREATE_TIME) BETWEEN TO_DATE(:from_date, 'YYYY-MM-DD') 
                          AND TO_DATE(:to_date, 'YYYY-MM-DD')
                          GROUP BY PID
                        )
                        SELECT 
                          Prescription_ID,
                          Visit_Number,
                          Create_ID,
                          Total_Medicines,
                          Issued_Count,
                          Requested_Count,
                          Cancelled_Count,
                          NotApproved_Count,
                          TO_CHAR(Last_Prescription_Date, 'DD-MON-YYYY HH24:MI') AS Last_Prescription_Date,
                          TO_CHAR(Prescription_Expiry_Date, 'DD-MON-YYYY') AS Prescription_Expiry_Date,
                          CASE 
                            WHEN NotApproved_Count = Total_Medicines THEN 'Doctor Not Approved'
                            WHEN Cancelled_Count = Total_Medicines THEN 'Cancelled'
                            WHEN Issued_Count = Total_Medicines THEN 'Fully Given'
                            WHEN Issued_Count > 0 AND Issued_Count < Total_Medicines AND Cancelled_Count > 0 THEN 'Partially Given (' || Cancelled_Count || ' cancelled)'
                            WHEN Issued_Count > 0 AND Issued_Count < Total_Medicines THEN 'Partially Given'
                            WHEN Requested_Count = Total_Medicines THEN 'Not Given (Pending)'
                            WHEN Prescription_Expiry_Date < SYSDATE THEN 'Expired'
                            ELSE 'Pending/Unknown'
                          END AS Dispensing_Status,
                          CASE 
                            WHEN NotApproved_Count = Total_Medicines THEN 'notapproved'
                            WHEN Cancelled_Count = Total_Medicines THEN 'canceled'
                            WHEN Issued_Count = Total_Medicines THEN 'fully'
                            WHEN Issued_Count > 0 AND Issued_Count < Total_Medicines THEN 'partial'
                            WHEN Prescription_Expiry_Date < SYSDATE THEN 'expired'
                            ELSE 'pending'
                          END AS Status_Class
                        FROM PrescriptionSummary
                        ORDER BY Last_Prescription_Date DESC, Prescription_ID";
                    
                    $stid = oci_parse($conn, $query);
                    oci_bind_by_name($stid, ':from_date', $from_date);
                    oci_bind_by_name($stid, ':to_date', $to_date);
                    
                    if (!oci_execute($stid)) {
                        $error = oci_error($stid);
                        throw new Exception("Query failed: " . $error['message']);
                    }
                     
                    $prescriptions = [];
                    $total_prescriptions = 0;
                    
                    while ($row = oci_fetch_assoc($stid)) {
                        $prescriptions[] = $row;
                        $total_prescriptions++;
                    }
                     
                    if ($total_prescriptions > 0) { 
                        echo '<div class="status-legend">';
                        echo '<div class="legend-item"><div class="legend-color" style="background-color: #d4edda;"></div><span class="legend-text">Fully Given</span></div>';
                        echo '<div class="legend-item"><div class="legend-color" style="background-color: #fff3cd;"></div><span class="legend-text">Partially Given</span></div>';
                        echo '<div class="legend-item"><div class="legend-color" style="background-color: #ffcccc;"></div><span class="legend-text">Doctor Not Approved</span></div>';
                        echo '<div class="legend-item"><div class="legend-color" style="background-color: #f8d7da;"></div><span class="legend-text">Cancelled</span></div>';
                        echo '<div class="legend-item"><div class="legend-color" style="background-color: #f8d7da;"></div><span class="legend-text">Not Given</span></div>';
                        echo '<div class="legend-item"><div class="legend-color" style="background-color: #cce5ff;"></div><span class="legend-text">Pending</span></div>';
                        echo '<div class="legend-item"><div class="legend-color" style="background-color: #e2e3e5;"></div><span class="legend-text">Expired</span></div>';
                        echo '</div>';
                         
                        echo '<h3 class="section-title">Prescription Medicine Summary</h3>';
                        
                        echo '<table class="detailed-table">';
                        echo '<thead>';
                        echo '<tr>';
                        echo '<th>Prescription ID</th>';
                        echo '<th>Visit Number</th>';
                        echo '<th>Create ID</th>';
                        echo '<th>Last Prescription Date</th>';
                        echo '<th>Prescription Expiry Date</th>';
                        echo '<th>Total Medicines</th>';
                        echo '<th>Issued</th>';
                        echo '<th>Requested</th>';
                        echo '<th>Cancelled</th>';
                        echo '<th>Not Approved</th>';
                        echo '<th>Status</th>';
                        echo '</tr>';
                        echo '</thead>';
                        echo '<tbody>';
                        
                        foreach ($prescriptions as $row) {
                            echo '<tr>';
                            echo '<td>' . $row['PRESCRIPTION_ID'] . '</td>';
                            echo '<td>' . $row['VISIT_NUMBER'] . '</td>';
                            echo '<td>' . ($row['CREATE_ID'] ? $row['CREATE_ID'] : 'N/A') . '</td>';
                            echo '<td>' . $row['LAST_PRESCRIPTION_DATE'] . '</td>';
                            echo '<td>' . ($row['PRESCRIPTION_EXPIRY_DATE'] ? $row['PRESCRIPTION_EXPIRY_DATE'] : 'N/A') . '</td>';
                            echo '<td>' . $row['TOTAL_MEDICINES'] . '</td>';
                            echo '<td>' . $row['ISSUED_COUNT'] . '</td>';
                            echo '<td>' . $row['REQUESTED_COUNT'] . '</td>';
                            echo '<td>' . $row['CANCELLED_COUNT'] . '</td>';
                            echo '<td>' . $row['NOTAPPROVED_COUNT'] . '</td>';
                            echo '<td><span class="status-cell ' . $row['STATUS_CLASS'] . '">' . $row['DISPENSING_STATUS'] . '</span></td>';
                            echo '</tr>';
                        }
                        
                        echo '</tbody>';
                        echo '</table>';
                         
                        echo '<div class="info-box" style="margin-top: 20px;">';
                        echo '<strong>Summary Statistics:</strong><br>';
                        echo 'Total Prescriptions: ' . $total_prescriptions . ' | ';
                         
                        $status_counts = [
                            'fully' => 0,
                            'partial' => 0,
                            'notapproved' => 0,
                            'canceled' => 0,
                            'pending' => 0,
                            'expired' => 0
                        ];
                        
                        foreach ($prescriptions as $row) {
                            $status_class = strtolower($row['STATUS_CLASS']);
                            if (isset($status_counts[$status_class])) {
                                $status_counts[$status_class]++;
                            }
                        }
                        
                        echo 'Fully Given: ' . $status_counts['fully'] . ' | ';
                        echo 'Partially Given: ' . $status_counts['partial'] . ' | ';
                        echo 'Doctor Not Approved: ' . $status_counts['notapproved'] . ' | ';
                        echo 'Cancelled: ' . $status_counts['canceled'] . ' | ';
                        echo 'Pending: ' . $status_counts['pending'] . ' | ';
                        echo 'Expired: ' . $status_counts['expired'];
                        echo '</div>';
                         
                        echo '<button class="export-btn" onclick="exportToExcel()">Export to Excel</button>';
                    } else { 
                        echo '<div class="no-results">';
                        echo '<div class="no-results-icon">📭</div>';
                        echo '<h3>No Data Found</h3>';
                        echo '<p>No prescriptions were found for the selected period:<br>';
                        echo '<strong>' . date('d-M-Y', strtotime($from_date)) . ' to ' . date('d-M-Y', strtotime($to_date)) . '</strong></p>';
                        echo '</div>';
                    }
                    
                    oci_free_statement($stid);
                    
                } catch (Exception $e) {
                    echo '<div class="error-box">';
                    echo '<strong>Error:</strong> ' . $e->getMessage();
                    echo '<br><small>Check if the table CONSULTATION_DOCTORDESK exists and has the required columns.</small>';
                    echo '</div>';
                }
                
            } else {
                echo '<div class="no-results">';
                echo '<div class="no-results-icon">📊</div>';
                echo '<h3>Ready to Generate Report</h3>';
                echo '<p>Select a date range and click "Generate Report" to view prescription medicine dispensing status.</p>';
                echo '</div>';
            }
            ?>
        </div>
    </div>
    
    <script> 
        document.getElementById('reportForm').addEventListener('submit', function(e) {
            const fromDate = document.getElementById('from_date').value;
            const toDate = document.getElementById('to_date').value;
            
            if (!fromDate || !toDate) {
                e.preventDefault();
                alert('Please select both from and to dates.');
                return;
            }
            
            if (new Date(fromDate) > new Date(toDate)) {
                e.preventDefault();
                alert('From date cannot be after to date.');
                return;
            }
             
            const today = new Date().toISOString().split('T')[0];
            if (new Date(fromDate) > new Date(today) || new Date(toDate) > new Date(today)) {
                if (!confirm('Selected dates are in the future. Continue anyway?')) {
                    e.preventDefault();
                    return;
                }
            }
        });
         
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
             
            document.getElementById('from_date').max = today;
            document.getElementById('to_date').max = today;
             
            document.getElementById('from_date').addEventListener('change', function() {
                document.getElementById('to_date').min = this.value;
                if (document.getElementById('to_date').value < this.value) {
                    document.getElementById('to_date').value = this.value;
                }
            });
             
            document.getElementById('to_date').addEventListener('change', function() {
                document.getElementById('from_date').max = this.value;
            });
        });
         
        function exportToExcel() {
            const table = document.querySelector('.detailed-table');
            if (!table) {
                alert('No data to export!');
                return;
            }
            
            const fromDate = document.getElementById('from_date').value;
            const toDate = document.getElementById('to_date').value;
            const filename = 'prescription_medicine_report_' + fromDate + '_to_' + toDate + '.xls';
            
            const html = table.outerHTML;
            const blob = new Blob([html], { type: 'application/vnd.ms-excel' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = filename;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
        }
    </script>
</body>
</html>