<?php
// Enable error reporting for debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set content type
header('Content-Type: text/html; charset=UTF-8');

// Function to read and parse CSV file
function readCSV($filename) {
    $data = [];
    
    if (!file_exists($filename)) {
        return ['error' => 'CSV file not found'];
    }
    
    $file = fopen($filename, 'r');
    if ($file === false) {
        return ['error' => 'Cannot read CSV file'];
    }
    
    // Read header row
    $headers = fgetcsv($file, 1000, ",", '"', "\\");
    if ($headers === false) {
        fclose($file);
        return ['error' => 'Invalid CSV format'];
    }
    
    // Read data rows
    while (($row = fgetcsv($file, 1000, ",", '"', "\\")) !== false) {
        if (count($row) === count($headers)) {
            $data[] = array_combine($headers, $row);
        }
    }
    
    fclose($file);
    return $data;
}

// Function to search for a name in the CSV data
function findStudent($data, $searchName) {
    $searchName = strtolower(trim($searchName));
    
    foreach ($data as $row) {
        $csvName = strtolower(trim($row['Your Full name'] ?? $row['Your Full Name'] ?? ''));
        
        if ($csvName === $searchName) {
            return $row;
        }
    }
    
    return false;
}

// Function to display error page
function showError($message) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Certificate Not Found - PySphere</title>
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 20px;
            }

            .error-container {
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(10px);
                border-radius: 20px;
                box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
                padding: 40px;
                max-width: 500px;
                width: 100%;
                text-align: center;
                border: 1px solid rgba(255, 255, 255, 0.2);
            }

            .error-icon {
                font-size: 4em;
                color: #e74c3c;
                margin-bottom: 20px;
            }

            .error-title {
                color: #2c3e50;
                font-size: 1.8em;
                font-weight: 700;
                margin-bottom: 15px;
            }

            .error-message {
                color: #7f8c8d;
                font-size: 1.1em;
                margin-bottom: 30px;
                line-height: 1.6;
            }

            .btn {
                background: linear-gradient(135deg, #667eea, #764ba2);
                color: white;
                border: none;
                padding: 15px 30px;
                font-size: 16px;
                font-weight: 600;
                border-radius: 12px;
                cursor: pointer;
                transition: all 0.3s ease;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                gap: 10px;
            }

            .btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
            }

            .suggestions {
                background: rgba(52, 152, 219, 0.1);
                border: 1px solid rgba(52, 152, 219, 0.2);
                border-radius: 12px;
                padding: 20px;
                margin: 30px 0;
                text-align: left;
            }

            .suggestions h3 {
                color: #3498db;
                margin-bottom: 10px;
                font-size: 1.1em;
            }

            .suggestions ul {
                color: #5a6c7d;
                line-height: 1.6;
            }

            .suggestions li {
                margin-bottom: 5px;
            }
        </style>
    </head>
    <body>
        <div class="error-container">
            <div class="error-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h1 class="error-title">Certificate Not Found</h1>
            <p class="error-message"><?php echo htmlspecialchars($message); ?></p>
            
            <div class="suggestions">
                <h3><i class="fas fa-lightbulb"></i> Suggestions:</h3>
                <ul>
                    <li>Check your name spelling exactly as registered</li>
                    <li>Include your full name (first and last name)</li>
                    <li>Ensure you completed the training program</li>
                    <li>Contact support if you believe this is an error</li>
                </ul>
            </div>
            
            <a href="index.html" class="btn">
                <i class="fas fa-arrow-left"></i>
                Try Again
            </a>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Main logic
try {
    // Check if form was submitted
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: index.html');
        exit;
    }
    
    // Get and validate input
    $fullName = $_POST['fullName'] ?? '';
    $fullName = trim($fullName);
    
    if (empty($fullName)) {
        showError('Please enter your full name.');
    }
    
    // Read CSV file
    $csvFile = 'assignment.csv';
    $csvData = readCSV($csvFile);
    
    if (isset($csvData['error'])) {
        showError('System error: ' . $csvData['error'] . '. Please contact support.');
    }
    
    if (empty($csvData)) {
        showError('No records found in the system. Please contact support.');
    }
    
    // Search for the student
    $student = findStudent($csvData, $fullName);
    
    if ($student === false) {
        showError('No certificate found for "' . htmlspecialchars($fullName) . '". Please check your name spelling and try again.');
    }
    
    // Student found, redirect to certificate page
    $studentName = $student['Your Full name'] ?? $student['Your Full Name'] ?? 'Unknown';
    $serialNumber = $student['Your Serial Number'] ?? $student['Serial Number'] ?? 'N/A';
    
    // URL encode the parameters
    $encodedName = urlencode($studentName);
    $encodedSerial = urlencode($serialNumber);
    
    // Redirect to certificate page
    header("Location: certificate.php?name={$encodedName}&serial={$encodedSerial}");
    exit;
    
} catch (Exception $e) {
    // Log error in production
    error_log('Certificate system error: ' . $e->getMessage());
    showError('An unexpected error occurred. Please try again later or contact support.');
}
?>