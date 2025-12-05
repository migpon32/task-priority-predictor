<?php
require_once __DIR__ . '/../vendor/autoload.php';

use TaskPriorityPredictor\PriorityPredictor;
use TaskPriorityPredictor\TrainingData;

ob_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Train ML Model</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            min-height: 100vh;
            padding: 20px;
            background-image: url('https://images.unsplash.com/photo-1555949963-aa79dcee981c?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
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
        
        .success {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
            animation: fadeIn 0.5s ease-in;
        }
        
        .error {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            color: #721c24;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .training-info {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
            border: 1px solid #e0e0e0;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px;
            text-align: left;
        }
        
        td {
            padding: 12px;
            border-bottom: 1px solid #e0e0e0;
        }
        
        tr:hover {
            background: #f8f9fa;
        }
        
        .actions {
            margin-top: 30px;
            text-align: center;
        }
        
        .btn-train, .btn-back {
            display: inline-block;
            padding: 14px 28px;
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
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }
        
        .btn-train {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        
        .btn-back {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        
        .btn-train:hover, .btn-back:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        }
        
        .ml-details {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 15px;
            padding: 25px;
            margin-top: 30px;
            border-left: 4px solid #667eea;
        }
        
        .ml-details h3 {
            margin-bottom: 15px;
            font-size: 1.3em;
            color: #333;
        }
        
        .ml-details ul {
            list-style: none;
            padding: 0;
        }
        
        .ml-details li {
            padding: 8px 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        }
        
        .ml-details li:last-child {
            border-bottom: none;
        }
        
        @media (max-width: 600px) {
            .container {
                padding: 10px;
            }
            
            .card {
                padding: 20px;
            }
            
            h1 {
                font-size: 2em;
            }
            
            .btn-train, .btn-back {
                width: 100%;
                margin: 5px 0;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🎯 Train Machine Learning Model</h1>
        <p class="subtitle">Train the ML model with example data</p>
        
        <div class="card">
            <?php
            try {
                // Get training data
                $trainingData = TrainingData::generate();
                
                // Initialize and train predictor
                $predictor = new PriorityPredictor();
                $result = $predictor->train($trainingData['samples'], $trainingData['labels']);
                
                echo '<div class="success">';
                echo '<h2>✅ Model Trained Successfully!</h2>';
                echo '<p>The ML model has been trained with ' . count($trainingData['samples']) . ' samples.</p>';
                
                echo '<div class="training-info">';
                echo '<h3>📚 Training Data Sample:</h3>';
                echo '<table>';
                echo '<tr><th>Task Length</th><th>Deadline Days</th><th>Category</th><th>Priority</th></tr>';
                
                for ($i = 0; $i < min(5, count($trainingData['samples'])); $i++) {
                    echo '<tr>';
                    echo '<td>' . $trainingData['samples'][$i][0] . ' mins</td>';
                    echo '<td>' . $trainingData['samples'][$i][1] . ' days</td>';
                    echo '<td>' . ucfirst($trainingData['samples'][$i][2]) . '</td>';
                    echo '<td>' . $trainingData['labels'][$i] . '</td>';
                    echo '</tr>';
                }
                echo '</table>';
                echo '</div>';
                echo '</div>';
                
            } catch (Exception $e) {
                echo '<div class="error">';
                echo '<h2>❌ Training Failed</h2>';
                echo '<p>Error: ' . $e->getMessage() . '</p>';
                echo '</div>';
            }
            ?>
            
            <div class="actions">
                <a href="index.php" class="btn-back">← Go to Predictor</a>
                <a href="train.php" class="btn-train" onclick="location.reload()">🔄 Retrain Model</a>
            </div>
            
            <div class="ml-details">
                <h3>🧠 Model Details:</h3>
                <ul>
                    <li><strong>Algorithm:</strong> K-Nearest Neighbors (K=3)</li>
                    <li><strong>Features:</strong> Task length, Deadline days, Category</li>
                    <li><strong>Output:</strong> High/Medium/Low priority</li>
                    <li><strong>Training Samples:</strong> 20 examples</li>
                    <li><strong>Library:</strong> Rubix ML (from Packagist)</li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>
<?php
ob_end_flush();