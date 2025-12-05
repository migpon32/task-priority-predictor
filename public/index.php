<?php
// Start output buffering
ob_start();

// Load dependencies at the TOP of the file
require_once __DIR__ . '/../vendor/autoload.php';

// Define helper functions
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

// Check if form was submitted
$predictionResult = null;
$features = null;
$taskInput = '';
$lengthInput = '';
$deadlineInput = '';
$categoryInput = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['predict'])) {
    $task = $_POST['task'] ?? '';
    $length = $_POST['length'] ?? '';
    $deadline = $_POST['deadline'] ?? '';
    $category = $_POST['category'] ?? '';
    
    // Store inputs for form persistence
    $taskInput = $task;
    $lengthInput = $length;
    $deadlineInput = $deadline;
    $categoryInput = $category;
    
    if (!empty($length) && !empty($deadline) && !empty($category)) {
        try {
            // Use the fully qualified class name
            $predictor = new \TaskPriorityPredictor\PriorityPredictor();
            $features = $predictor->getFeatures($length, $deadline, $category);
            $predictionResult = $predictor->predict($features);
        } catch (Exception $e) {
            $predictionResult = 'Error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Priority Predictor</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            min-height: 100vh;
            padding: 20px;
            background-image: url('https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            position: relative;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.6);
            z-index: -1;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            position: relative;
            z-index: 1;
        }
        
        h1 {
            color: white;
            text-align: center;
            margin-bottom: 10px;
            font-size: 2.5em;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }
        
        .subtitle {
            color: rgba(255, 255, 255, 0.9);
            text-align: center;
            margin-bottom: 40px;
            font-size: 1.2em;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.5);
        }
        
        .card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            margin-bottom: 30px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .example-container {
            background: rgba(248, 249, 250, 0.9);
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
        }
        
        .example-category {
            margin-bottom: 25px;
            border-left: 4px solid #667eea;
            padding-left: 15px;
        }
        
        .example-category.high { border-color: #ff6b6b; }
        .example-category.medium { border-color: #ffd93d; }
        .example-category.low { border-color: #6bcf7f; }
        
        .example-task {
            background: white;
            padding: 10px;
            margin: 8px 0;
            border-radius: 5px;
            border: 1px solid #e0e0e0;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .example-task:hover {
            transform: translateX(5px);
            border-color: #667eea;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.2);
        }
        
        .example-task .task-info {
            font-size: 14px;
            color: #666;
            margin-top: 5px;
        }
        
        .prediction-result {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 15px;
            padding: 25px;
            margin: 25px 0;
            border: 2px solid rgba(102, 126, 234, 0.3);
            animation: fadeIn 0.5s ease-in;
            backdrop-filter: blur(10px);
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .priority-explanation {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 10px;
            padding: 15px;
            margin: 15px 0;
            border-left: 4px solid #667eea;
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
            border-radius: 10px;
            text-align: center;
            border: 1px solid #e0e0e0;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        
        .feature-item:hover {
            transform: translateY(-5px);
        }
        
        .feature-value {
            font-size: 24px;
            font-weight: bold;
            color: #667eea;
            margin: 10px 0;
        }
        
        /* NEW TRAINING RULES SECTION - UPDATED */
        .training-rules-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border-radius: 16px;
            padding: 25px;
            margin: 30px 0;
            border: 1px solid rgba(102, 126, 234, 0.1);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            position: relative;
            overflow: hidden;
        }

        .training-rules-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #4facfe, #00f2fe);
            border-radius: 16px 16px 0 0;
        }

        .rules-header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 2px solid rgba(102, 126, 234, 0.1);
        }

        .rules-header h3 {
            color: #333;
            font-size: 1.6em;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .rules-icon {
            font-size: 1.3em;
        }

        .rules-subtitle {
            color: #666;
            font-size: 0.95em;
            opacity: 0.8;
        }

        .rules-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .rule-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }

        .rule-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        .rule-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
        }

        .rule-high::before {
            background: linear-gradient(90deg, #ff6b6b, #ff8e8e);
        }

        .rule-medium::before {
            background: linear-gradient(90deg, #ffd93d, #ffed99);
        }

        .rule-low::before {
            background: linear-gradient(90deg, #6bcf7f, #a8e6cf);
        }

        .rule-icon {
            font-size: 2em;
            margin-bottom: 15px;
            display: inline-block;
        }

        .rule-content h4 {
            font-size: 1.2em;
            margin-bottom: 15px;
            color: #333;
            font-weight: 600;
        }

        .rule-formula {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 12px;
            margin: 15px 0;
            font-family: 'Courier New', monospace;
            border: 1px solid #e9ecef;
            text-align: center;
        }

        .condition {
            display: inline-block;
            background: white;
            padding: 6px 12px;
            border-radius: 6px;
            margin: 2px;
            border: 1px solid #dee2e6;
            font-weight: 500;
        }

        .operator {
            color: #667eea;
            font-weight: bold;
            margin: 0 8px;
        }

        .example-match {
            margin: 15px 0;
            text-align: center;
        }

        .match-indicator {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 15px;
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            border-radius: 20px;
            color: #155724;
            font-size: 0.9em;
        }

        .match-indicator.active {
            background: linear-gradient(135deg, #ffd93d, #ffed99);
            color: #856404;
            animation: pulse 2s infinite;
        }

        .match-icon {
            font-size: 1.1em;
        }

        .rule-examples {
            margin: 15px 0;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .example-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            background: rgba(255, 255, 255, 0.7);
            border-radius: 6px;
            font-size: 0.85em;
            border: 1px solid #e9ecef;
        }

        .example-icon {
            color: #28a745;
            font-weight: bold;
        }

        .rule-description {
            color: #666;
            font-size: 0.9em;
            margin-top: 10px;
            font-style: italic;
            text-align: center;
        }

        .rules-summary {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.05), rgba(79, 172, 254, 0.05));
            border-radius: 12px;
            padding: 20px;
            border-left: 4px solid #ffd93d;
            display: flex;
            align-items: flex-start;
            gap: 15px;
            animation: slideIn 0.5s ease-out;
        }

        .summary-icon {
            font-size: 1.8em;
            flex-shrink: 0;
        }

        .summary-content p {
            margin: 5px 0;
        }

        .summary-formula {
            background: white;
            padding: 10px 15px;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            margin-top: 10px !important;
            border: 1px solid #ffd93d;
            color: #333;
            font-weight: 500;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        
        @media (max-width: 600px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .container {
                padding: 10px;
            }
            
            .card {
                padding: 20px;
            }
            
            h1 {
                font-size: 2em;
            }
            
            .rules-grid {
                grid-template-columns: 1fr;
            }
            
            .rules-summary {
                flex-direction: column;
                text-align: center;
            }
        }
        
        select, textarea, input[type="number"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
            background: white;
            transition: all 0.3s ease;
        }
        
        select:focus, textarea:focus, input[type="number"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
        }
        
        textarea {
            resize: vertical;
            min-height: 60px;
        }
        
        small {
            display: block;
            color: #666;
            font-size: 12px;
            margin-top: 5px;
        }
        
        .priority-high {
            background: linear-gradient(135deg, #ff6b6b 0%, #ff8e8e 100%);
            color: white;
            padding: 10px 25px;
            border-radius: 25px;
            display: inline-block;
            font-weight: bold;
            animation: pulse 2s infinite;
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.4);
        }
        
        .priority-medium {
            background: linear-gradient(135deg, #ffd93d 0%, #ffed99 100%);
            color: #333;
            padding: 10px 25px;
            border-radius: 25px;
            display: inline-block;
            font-weight: bold;
            box-shadow: 0 4px 15px rgba(255, 217, 61, 0.4);
        }
        
        .priority-low {
            background: linear-gradient(135deg, #6bcf7f 0%, #a8e6cf 100%);
            color: white;
            padding: 10px 25px;
            border-radius: 25px;
            display: inline-block;
            font-weight: bold;
            box-shadow: 0 4px 15px rgba(107, 207, 127, 0.4);
        }
        
        .error {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            color: #721c24;
            padding: 15px;
            border-radius: 10px;
            margin: 15px 0;
            border: 1px solid #f5c6cb;
        }
        
        .btn-predict, .btn-train, .btn-back {
            display: inline-block;
            padding: 14px 28px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            margin: 10px 5px;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-predict:hover, .btn-train:hover, .btn-back:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
        }
        
        .btn-back {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        
        .btn-train {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        
        .actions {
            margin-top: 30px;
            text-align: center;
        }
        
        .info {
            color: #666;
            font-style: italic;
            margin-top: 20px;
            text-align: center;
        }
        
        .ml-info {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 25px;
            color: #333;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        
        .ml-info h3 {
            margin-bottom: 15px;
            font-size: 1.5em;
            color: #333;
        }
        
        .ml-info ul {
            list-style: none;
            padding: 0;
        }
        
        .ml-info li {
            padding: 10px 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
        }
        
        .ml-info li:before {
            content: "✓";
            color: #667eea;
            font-weight: bold;
            margin-right: 10px;
        }
        
        .ml-info li:last-child {
            border-bottom: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📋 Task Priority Predictor</h1>
        <p class="subtitle">Machine Learning with PHP + Rubix ML</p>
        
        <?php if ($predictionResult): ?>
        <div class="prediction-result">
            <h2>🔮 Prediction Result</h2>
            
            <?php if (!empty($taskInput)): ?>
                <h3>Task: <?php echo htmlspecialchars($taskInput); ?></h3>
            <?php endif; ?>
            
            <h2>Predicted Priority: 
                <span class="priority-<?php echo strtolower($predictionResult); ?>">
                    <?php echo $predictionResult; ?>
                </span>
            </h2>
            
            <div class="priority-explanation">
                <?php if ($predictionResult === 'High'): ?>
                    <p>⏰ <strong>High Priority</strong>: Short tasks with urgent deadlines (≤2 days) require immediate attention.</p>
                <?php elseif ($predictionResult === 'Medium'): ?>
                    <p>⚖️ <strong>Medium Priority</strong>: Moderate tasks with deadlines within a week should be scheduled soon.</p>
                <?php else: ?>
                    <p>📅 <strong>Low Priority</strong>: Longer tasks with distant deadlines can be planned for later.</p>
                <?php endif; ?>
            </div>
            
            <?php if ($features): ?>
            <div class="feature-breakdown">
                <div class="feature-item">
                    <div>Task Length</div>
                    <div class="feature-value"><?php echo $features[0]; ?> mins</div>
                    <small><?php echo getLengthCategory($features[0]); ?></small>
                </div>
                
                <div class="feature-item">
                    <div>Days Until Deadline</div>
                    <div class="feature-value"><?php echo $features[1]; ?> days</div>
                    <small><?php echo getDeadlineCategory($features[1]); ?></small>
                </div>
                
                <div class="feature-item">
                    <div>Category</div>
                    <div class="feature-value"><?php echo ucfirst($features[2]); ?></div>
                    <small><?php echo getCategoryDescription($features[2]); ?></small>
                </div>
            </div>
            
            <!-- NEW UPDATED TRAINING RULES SECTION -->
            <div class="training-rules-card">
                <div class="rules-header">
                    <h3><i class="rules-icon">📘</i> ML Decision Rules</h3>
                    <p class="rules-subtitle">How the model makes predictions</p>
                </div>
                
                <div class="rules-grid">
                    <!-- High Priority Rule -->
                    <div class="rule-card rule-high">
                        <div class="rule-icon">🔥</div>
                        <div class="rule-content">
                            <h4>High Priority</h4>
                            <div class="rule-formula">
                                <span class="condition">Task Length ≤ 60 mins</span>
                                <span class="operator">AND</span>
                                <span class="condition">Deadline ≤ 2 days</span>
                            </div>
                            <?php if ($features && $features[0] <= 60 && $features[1] <= 2): ?>
                            <div class="example-match">
                                <div class="match-indicator active">
                                    <span class="match-icon">🎯</span>
                                    <span class="match-text">Your task matches this rule</span>
                                </div>
                            </div>
                            <?php endif; ?>
                            <div class="rule-examples">
                                <div class="example-badge">
                                    <span class="example-icon">✓</span>
                                    <span>15 min task due tomorrow</span>
                                </div>
                                <div class="example-badge">
                                    <span class="example-icon">✓</span>
                                    <span>45 min task due today</span>
                                </div>
                            </div>
                            <p class="rule-description">Requires immediate attention</p>
                        </div>
                    </div>

                    <!-- Medium Priority Rule -->
                    <div class="rule-card rule-medium">
                        <div class="rule-icon">⚖️</div>
                        <div class="rule-content">
                            <h4>Medium Priority</h4>
                            <div class="rule-formula">
                                <span class="condition">Task Length ≤ 120 mins</span>
                                <span class="operator">AND</span>
                                <span class="condition">Deadline ≤ 7 days</span>
                            </div>
                            <?php if ($features && $features[0] <= 120 && $features[1] <= 7 && !($features[0] <= 60 && $features[1] <= 2)): ?>
                            <div class="example-match">
                                <div class="match-indicator active">
                                    <span class="match-icon">🎯</span>
                                    <span class="match-text">Your task matches this rule</span>
                                </div>
                            </div>
                            <?php endif; ?>
                            <div class="rule-examples">
                                <div class="example-badge">
                                    <span class="example-icon">✓</span>
                                    <span>60 min task in 3 days</span>
                                </div>
                                <div class="example-badge">
                                    <span class="example-icon">✓</span>
                                    <span>90 min task in 5 days</span>
                                </div>
                            </div>
                            <p class="rule-description">Schedule within this week</p>
                        </div>
                    </div>

                    <!-- Low Priority Rule -->
                    <div class="rule-card rule-low">
                        <div class="rule-icon">📅</div>
                        <div class="rule-content">
                            <h4>Low Priority</h4>
                            <div class="rule-formula">
                                <span class="condition">All other cases</span>
                            </div>
                            <?php if ($features && !($features[0] <= 120 && $features[1] <= 7)): ?>
                            <div class="example-match">
                                <div class="match-indicator active">
                                    <span class="match-icon">🎯</span>
                                    <span class="match-text">Your task matches this rule</span>
                                </div>
                            </div>
                            <?php endif; ?>
                            <div class="rule-examples">
                                <div class="example-badge">
                                    <span class="example-icon">✓</span>
                                    <span>120+ min task in 14 days</span>
                                </div>
                                <div class="example-badge">
                                    <span class="example-icon">✓</span>
                                    <span>Any task beyond 7 days</span>
                                </div>
                            </div>
                            <p class="rule-description">Plan for future scheduling</p>
                        </div>
                    </div>
                </div>

                <div class="rules-summary">
                    <div class="summary-icon">🧠</div>
                    <div class="summary-content">
                        <p><strong>Your task (<?php echo $features[0]; ?> mins, <?php echo $features[1]; ?> days)</strong> 
                        <?php 
                        if ($features[0] <= 60 && $features[1] <= 2) {
                            echo 'matches the <strong>High Priority</strong> rule:';
                            echo '<p class="summary-formula">' . $features[0] . ' ≤ 60 mins AND ' . $features[1] . ' ≤ 2 days → Both conditions satisfied</p>';
                        } elseif ($features[0] <= 120 && $features[1] <= 7) {
                            echo 'matches the <strong>Medium Priority</strong> rule:';
                            echo '<p class="summary-formula">' . $features[0] . ' ≤ 120 mins AND ' . $features[1] . ' ≤ 7 days → Both conditions satisfied</p>';
                        } else {
                            echo 'matches the <strong>Low Priority</strong> rule:';
                            echo '<p class="summary-formula">' . $features[0] . ' > 120 mins OR ' . $features[1] . ' > 7 days → No conditions satisfied</p>';
                        }
                        ?></p>
                    </div>
                </div>
            </div>
            <!-- END TRAINING RULES SECTION -->
            <?php endif; ?>
            
            <div class="actions" style="text-align: center; margin-top: 30px;">
                <a href="index.php" class="btn-back">← Predict Another Task</a>
                <a href="train.php" class="btn-train">🎯 Retrain Model</a>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="card">
            <h2>Predict Task Priority</h2>
            
            <form id="predictionForm" method="POST">
                <input type="hidden" name="predict" value="1">
                
                <div class="form-group">
                    <label for="task">Task Description (Optional):</label>
                    <textarea id="task" name="task" rows="2" 
                              placeholder="E.g., 'Submit monthly report'"><?php echo htmlspecialchars($taskInput); ?></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="length">Task Length (minutes):</label>
                        <input type="number" id="length" name="length" min="1" max="480" 
                               placeholder="e.g., 60" required value="<?php echo $lengthInput; ?>">
                        <small>How many minutes will it take?</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="deadline">Deadline (days from now):</label>
                        <input type="number" id="deadline" name="deadline" min="0" max="365" 
                               placeholder="e.g., 3" required value="<?php echo $deadlineInput; ?>">
                        <small>How many days until deadline?</small>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="category">Category:</label>
                    <select id="category" name="category" required>
                        <option value="">Select category</option>
                        <option value="work" <?php echo $categoryInput === 'work' ? 'selected' : ''; ?>>Work</option>
                        <option value="school" <?php echo $categoryInput === 'school' ? 'selected' : ''; ?>>School</option>
                        <option value="personal" <?php echo $categoryInput === 'personal' ? 'selected' : ''; ?>>Personal</option>
                        <option value="other" <?php echo $categoryInput === 'other' ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>
                
                <button type="submit" class="btn-predict">🔮 Predict Priority</button>
            </form>
            
            <div class="example-container">
                <h3>📚 Example Tasks (Click to auto-fill)</h3>
                
                <?php
                // Load examples data
                try {
                    $examples = \TaskPriorityPredictor\TrainingData::getExampleTasks();
                    
                    foreach ($examples as $priority => $tasks):
                        $class = strtolower(explode(' ', $priority)[0]);
                    ?>
                        <div class="example-category <?php echo $class; ?>">
                            <h4><?php echo $priority; ?></h4>
                            <?php foreach ($tasks as $task): ?>
                                <div class="example-task" onclick="fillForm(<?php echo $task['length']; ?>, <?php echo $task['deadline']; ?>, '<?php echo $task['category']; ?>', '<?php echo addslashes($task['task']); ?>')">
                                    <strong><?php echo $task['task']; ?></strong>
                                    <div class="task-info">
                                        Length: <?php echo $task['length']; ?> mins • 
                                        Deadline: <?php echo $task['deadline']; ?> days • 
                                        Category: <?php echo ucfirst($task['category']); ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach;
                } catch (Exception $e) {
                    echo '<div class="error">Unable to load examples: ' . $e->getMessage() . '</div>';
                }
                ?>
            </div>
            
            <div class="actions">
                <a href="train.php" class="btn-train">🎯 Train/Retrain Model</a>
                <a href="examples.php" class="btn-train">📚 View All Examples</a>
                <p class="info">The ML model analyzes task length, deadline days, and category</p>
            </div>
        </div>
        
        <div class="ml-info">
            <h3>🤖 How the ML Works:</h3>
            <ul>
                <li>Uses K-Nearest Neighbors algorithm (K=3)</li>
                <li>Analyzes: Task length (minutes), Deadline days, Category</li>
                <li>Categories encoded with one-hot encoding</li>
                <li>Predicts: High, Medium, or Low priority</li>
                <li>Built with Rubix ML (via Composer/Packagist)</li>
                <li>Based on real training examples</li>
            </ul>
        </div>
    </div>

    <script>
        function fillForm(length, deadline, category, taskDescription = '') {
            document.getElementById('length').value = length;
            document.getElementById('deadline').value = deadline;
            document.getElementById('category').value = category;
            document.getElementById('task').value = taskDescription;
            
            // Scroll to form
            document.getElementById('predictionForm').scrollIntoView({behavior: 'smooth'});
            
            // Highlight the form
            const form = document.getElementById('predictionForm');
            form.style.border = '2px solid #667eea';
            form.style.borderRadius = '10px';
            form.style.padding = '15px';
            form.style.transition = 'all 0.3s';
            
            setTimeout(() => {
                form.style.border = '';
                form.style.padding = '';
            }, 1500);
        }
        
        // Auto-submit if values are filled from localStorage
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('autofill')) {
                const data = JSON.parse(localStorage.getItem('quickFill') || '{}');
                if (data.length && data.deadline && data.category) {
                    fillForm(data.length, data.deadline, data.category, data.task || '');
                    localStorage.removeItem('quickFill');
                    
                    // Optional: auto-submit after 1 second
                    setTimeout(() => {
                        document.getElementById('predictionForm').submit();
                    }, 1000);
                }
            }
        });
    </script>
</body>
</html>
<?php
ob_end_flush();