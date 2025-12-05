<?php

namespace TaskPriorityPredictor;

use Rubix\ML\Classifiers\KNearestNeighbors;
use Rubix\ML\PersistentModel;
use Rubix\ML\Persisters\Filesystem;
use Rubix\ML\Datasets\Labeled;
use Rubix\ML\Datasets\Unlabeled;
use Rubix\ML\Transformers\OneHotEncoder;
use Rubix\ML\Transformers\NumericStringConverter;
use Exception;

class PriorityPredictor
{
    private $estimator;
    private $modelPath;
    private $categories = ['work', 'school', 'personal', 'other'];

    public function __construct($modelPath = null)
    {
        $this->modelPath = $modelPath ?? __DIR__ . '/../models/task-priority.model';
        
        // Initialize KNN classifier with 3 neighbors
        $this->estimator = new KNearestNeighbors(3);
    }

    public function train(array $samples, array $labels)
    {
        // Convert category strings to numeric (one-hot encoding)
        $encodedSamples = $this->encodeCategories($samples);
        
        $dataset = new Labeled($encodedSamples, $labels);
        
        // Apply numeric conversion
        $dataset->apply(new NumericStringConverter());
        
        $this->estimator->train($dataset);
        
        // Save the trained model
        $persistent = new PersistentModel($this->estimator, new Filesystem($this->modelPath));
        $persistent->save();
        
        return true;
    }

    public function predict(array $features)
    {
        try {
            // Load the trained model
            $estimator = PersistentModel::load(new Filesystem($this->modelPath));
            
            // Encode category in features
            $encodedFeatures = $this->encodeSingleCategory($features);
            
            $dataset = new Unlabeled([$encodedFeatures]);
            $dataset->apply(new NumericStringConverter());
            
            return $estimator->predict($dataset)[0];
        } catch (Exception $e) {
            // Fallback to rule-based prediction
            return $this->fallbackPredict($features);
        }
    }

    private function fallbackPredict(array $features)
    {
        // Rule-based fallback using YOUR exact examples
        $taskLength = $features[0] ?? 0;
        $deadlineDays = $features[1] ?? 30;
        $category = $features[2] ?? 'other';
        
        // High priority: short tasks with near deadlines
        if ($deadlineDays <= 2 && $taskLength <= 60) {
            return 'High';
        }
        
        // Medium priority: moderate tasks
        if ($deadlineDays <= 7 && $taskLength <= 120) {
            return 'Medium';
        }
        
        // Low priority: everything else
        return 'Low';
    }

    private function encodeCategories(array $samples)
    {
        $encoded = [];
        foreach ($samples as $sample) {
            $encoded[] = $this->encodeSingleCategory($sample);
        }
        return $encoded;
    }

    private function encodeSingleCategory(array $features)
    {
        $taskLength = $features[0];
        $deadlineDays = $features[1];
        $category = strtolower($features[2] ?? 'other');
        
        // One-hot encoding for categories
        $categoryEncoding = [];
        foreach ($this->categories as $cat) {
            $categoryEncoding[] = ($cat === $category) ? 1 : 0;
        }
        
        // Return: [taskLength, deadlineDays, work, school, personal, other]
        return array_merge([$taskLength, $deadlineDays], $categoryEncoding);
    }

    public function getFeatures($taskLength, $deadlineDays, $category)
    {
        // Validate and prepare features
        $taskLength = max(0, intval($taskLength));
        $deadlineDays = max(0, intval($deadlineDays));
        $category = in_array(strtolower($category), $this->categories) 
            ? strtolower($category) 
            : 'other';
        
        return [$taskLength, $deadlineDays, $category];
    }

    public function getCategoryOptions()
    {
        return $this->categories;
    }
}