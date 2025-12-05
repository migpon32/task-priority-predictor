<?php
require_once __DIR__ . '/../vendor/autoload.php';

use TaskPriorityPredictor\TrainingData;

ob_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Training Examples</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            min-height: 100vh;
            padding: 20px;
            background-image: url('https://images.unsplash.com/photo-1517077304055-6e89abbf09b0?ixlib=rb-4.0.3&auto=format&fit=crop&w=2069&q=80');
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
            max-width: 1000px;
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
        
        .example-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .example-table th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        
        .example-table td {
            padding: 12px;
            border-bottom: 1px solid #e0e0e0;
            transition: all 0.3s ease;
        }
        
        .example-table tr:hover {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            cursor: pointer;
            transform: translateX(5px);
        }
        
        .priority-badge {
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
            min-width: 60px;
            text-align: center;
        }
        
        .badge-high { 
            background: linear-gradient(135deg, #ff6b6b 0%, #ff8e8e 100%);
            color: white;
            box-shadow: 0 3px 10px rgba(255, 107, 107, 0.3);
        }
        
        .badge-medium { 
            background: linear-gradient(135deg, #ffd93d 0%, #ffed99 100%);
            color: #333;
            box-shadow: 0 3px 10px rgba(255, 217, 61, 0.3);
        }
        
        .badge-low { 
            background: linear-gradient(135deg, #6bcf7f 0%, #a8e6cf 100%);
            color: white;
            box-shadow: 0 3px 10px rgba(107, 207, 127, 0.3);
        }
        
        .section-title {
            color: #333;
            margin: 30px 0 15px 0;
            padding-bottom: 10px;
            border-bottom: 3px solid #667eea;
            font-size: 1.4em;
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
        
        .ml-details li strong {
            color: #667eea;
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
            
            .example-table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📚 Training Dataset Examples</h1>
        <p class="subtitle">Complete set of examples used to train the ML model</p>
        
        <div class="card">
            <?php
            $trainingData = TrainingData::generate();
            $examples = TrainingData::getExampleTasks();
            
            // Show categorized examples
            foreach ($examples as $priority => $tasks):
                $badgeClass = 'badge-' . strtolower(explode(' ', $priority)[0]);
            ?>
                <h2 class="section-title">
                    <?php echo $priority; ?>
                    <span class="priority-badge <?php echo $badgeClass; ?>">
                        <?php echo explode(' ', $priority)[0]; ?> Priority
                    </span>
                </h2>
                
                <table class="example-table">
                    <thead>
                        <tr>
                            <th>Task Description</th>
                            <th>Length (mins)</th>
                            <th>Deadline (days)</th>
                            <th>Category</th>
                            <th>Priority</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tasks as $task): ?>
                        <tr onclick="fillFormAndRedirect(<?php echo $task['length']; ?>, <?php echo $task['deadline']; ?>, '<?php echo $task['category']; ?>', '<?php echo addslashes($task['task']); ?>')">
                            <td><?php echo $task['task']; ?></td>
                            <td><?php echo $task['length']; ?></td>
                            <td><?php echo $task['deadline']; ?></td>
                            <td><?php echo ucfirst($task['category']); ?></td>
                            <td><span class="priority-badge <?php echo $badgeClass; ?>"><?php echo explode(' ', $priority)[0]; ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endforeach; ?>
            
            <h2 class="section-title">📊 Complete Training Data</h2>
            <table class="example-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Task Length</th>
                        <th>Deadline Days</th>
                        <th>Category</th>
                        <th>Priority</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    for ($i = 0; $i < count($trainingData['samples']); $i++):
                        $sample = $trainingData['samples'][$i];
                        $label = $trainingData['labels'][$i];
                        $badgeClass = 'badge-' . strtolower($label);
                    ?>
                    <tr onclick="fillFormAndRedirect(<?php echo $sample[0]; ?>, <?php echo $sample[1]; ?>, '<?php echo $sample[2]; ?>', '')">
                        <td><?php echo $i + 1; ?></td>
                        <td><?php echo $sample[0]; ?> mins</td>
                        <td><?php echo $sample[1]; ?> days</td>
                        <td><?php echo ucfirst($sample[2]); ?></td>
                        <td><span class="priority-badge <?php echo $badgeClass; ?>"><?php echo $label; ?></span></td>
                    </tr>
                    <?php endfor; ?>
                </tbody>
            </table>
            
            <div class="actions">
                <a href="index.php" class="btn-back">← Back to Predictor</a>
                <a href="train.php" class="btn-train">🎯 Train Model</a>
            </div>
            
            <div class="ml-details">
                <h3>🧮 Dataset Statistics:</h3>
                <ul>
                    <li><strong>Total Samples:</strong> <?php echo count($trainingData['samples']); ?></li>
                    <li><strong>High Priority:</strong> <?php echo array_count_values($trainingData['labels'])['High'] ?? 0; ?> samples</li>
                    <li><strong>Medium Priority:</strong> <?php echo array_count_values($trainingData['labels'])['Medium'] ?? 0; ?> samples</li>
                    <li><strong>Low Priority:</strong> <?php echo array_count_values($trainingData['labels'])['Low'] ?? 0; ?> samples</li>
                    <li><strong>Categories:</strong> Work, School, Personal, Other</li>
                </ul>
            </div>
        </div>
    </div>
    
    <script>
        function fillFormAndRedirect(length, deadline, category, taskDescription = '') {
            // Store in localStorage
            localStorage.setItem('quickFill', JSON.stringify({
                length: length,
                deadline: deadline,
                category: category,
                task: taskDescription
            }));
            
            // Redirect to index.php with autofill parameter
            window.location.href = 'index.php?autofill=true';
        }
    </script>
</body>
</html>
<?php
ob_end_flush();