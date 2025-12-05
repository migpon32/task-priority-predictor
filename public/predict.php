<?php
require_once __DIR__ . '/../vendor/autoload.php';

use TaskPriorityPredictor\PriorityPredictor;

// Start output buffering
ob_start();

// Define helper functions BEFORE they're used
function getLengthCategory($minutes) {
    if ($minutes <= 30) return 'Short';
    if ($minutes <= 120) return 'Moderate';
    return 'Long';
}

function getDeadlineCategory($days) {
    if ($days <= 1) return 'Urgent (Today/Tomorrow)';
    if ($days <= 3) return 'Very Soon';
    if ($days <= 7) return 'This Week';
    return 'Future';
}

function getCategoryDescription($category) {
    $descriptions = [
        'work' => 'Professional tasks',
        'school' => 'Educational tasks',
        'personal' => 'Personal matters',
        'other' => 'Other activities'
    ];
    return $descriptions[$category] ?? 'General task';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prediction Result</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .priority-explanation {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin: 15px 0;
        }
        .feature-breakdown {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }
        .feature-item {
            background: white;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            border: 1px solid #e0e0e0;
        }
        .feature-value {
            font-size: 24px;
            font-weight: bold;
            color: #667eea;
            margin: 10px 0;
        }
        .priority-rules {
            background: #fff9e6;
            border-left: 4px solid #ffd93d;
            padding: 15px;
            margin: 20px 0;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔮 Prediction Result</h1>
        
        <div class="card">
            <?php
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $task = $_POST['task'] ?? '';
                $length = $_POST['length'] ?? '';
                $deadline = $_POST['deadline'] ?? '';
                $category = $_POST['category'] ?? '';
                
                if (empty($length) || empty($deadline) || empty($category)) {
                    echo '<p class="error">Please fill in all required fields.</p>';
                    echo '<a href="index.php" class="btn-back">← Go Back</a>';
                } else {
                    // Initialize predictor
                    $predictor = new PriorityPredictor();
                    
                    // Prepare features
                    $features = $predictor->getFeatures($length, $deadline, $category);
                    
                    // Make prediction
                    $priority = $predictor->predict($features);
                    
                    // Display results
                    echo '<div class="result">';
                    
                    if (!empty($task)) {
                        echo '<h2>Task: ' . htmlspecialchars($task) . '</h2>';
                    }
                    
                    echo '<h2>Predicted Priority: <span class="priority-' . strtolower($priority) . '">' . $priority . '</span></h2>';
                    
                    // Priority explanation
                    echo '<div class="priority-explanation">';
                    if ($priority === 'High') {
                        echo '<p>⏰ <strong>High Priority</strong>: Short tasks with urgent deadlines (≤2 days) require immediate attention.</p>';
                    } elseif ($priority === 'Medium') {
                        echo '<p>⚖️ <strong>Medium Priority</strong>: Moderate tasks with deadlines within a week should be scheduled soon.</p>';
                    } else {
                        echo '<p>📅 <strong>Low Priority</strong>: Longer tasks with distant deadlines can be planned for later.</p>';
                    }
                    echo '</div>';
                    
                    // Feature breakdown
                    echo '<div class="feature-breakdown">';
                    echo '<div class="feature-item">';
                    echo '<div>Task Length</div>';
                    echo '<div class="feature-value">' . $features[0] . ' mins</div>';
                    echo '<small>' . getLengthCategory($features[0]) . '</small>';
                    echo '</div>';
                    
                    echo '<div class="feature-item">';
                    echo '<div>Days Until Deadline</div>';
                    echo '<div class="feature-value">' . $features[1] . ' days</div>';
                    echo '<small>' . getDeadlineCategory($features[1]) . '</small>';
                    echo '</div>';
                    
                    echo '<div class="feature-item">';
                    echo '<div>Category</div>';
                    echo '<div class="feature-value">' . ucfirst($features[2]) . '</div>';
                    echo '<small>' . getCategoryDescription($features[2]) . '</small>';
                    echo '</div>';
                    echo '</div>';
                    
                    // Show similar training examples
                    echo '<div class="priority-rules">';
                    echo '<h3>📊 Based on Training Rules:</h3>';
                    echo '<ul>';
                    echo '<li><strong>High Priority</strong>: ≤60 mins AND ≤2 days deadline</li>';
                    echo '<li><strong>Medium Priority</strong>: ≤120 mins AND ≤7 days deadline</li>';
                    echo '<li><strong>Low Priority</strong>: Other cases</li>';
                    echo '</ul>';
                    echo '</div>';
                    
                    echo '</div>';
                }
            } else {
                echo '<p class="error">Invalid request.</p>';
            }
            ?>
            
            <div class="actions">
                <a href="index.php" class="btn-back">← Predict Another Task</a>
                <a href="train.php" class="btn-train">🎯 Retrain Model</a>
                <a href="examples.php" class="btn-train">📚 View All Examples</a>
            </div>
        </div>
    </div>
</body>
</html>
<?php
ob_end_flush();