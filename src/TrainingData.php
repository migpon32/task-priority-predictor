<?php

namespace TaskPriorityPredictor;

class TrainingData
{
    public static function generate()
    {
        // USING YOUR EXACT EXAMPLES
        return [
            'samples' => [
                // High Priority Examples (Short, urgent tasks)
                [15, 1, 'school'],    // Short school task due tomorrow
                [30, 1, 'work'],      // Work task due tomorrow
                [45, 2, 'personal'],  // Personal task due in 2 days
                [20, 0, 'school'],    // School task due today
                [10, 1, 'other'],     // Other task due tomorrow
                
                // Medium Priority Examples
                [60, 3, 'work'],      // 1-hour work task in 3 days
                [90, 5, 'school'],    // 1.5-hour school task in 5 days
                [75, 7, 'personal'],  // 1.25-hour personal task in week
                [50, 4, 'work'],      // 50-min work task in 4 days
                [80, 5, 'other'],     // 1.3-hour other task in 5 days
                
                // Low Priority Examples
                [120, 14, 'school'],  // 2-hour school task in 2 weeks
                [150, 10, 'work'],    // 2.5-hour work task in 10 days
                [180, 20, 'personal'],// 3-hour personal task in 20 days
                [200, 30, 'other'],   // 3.3-hour other task in month
                [240, 25, 'work'],    // 4-hour work task in 25 days
                
                // Additional training samples for better accuracy
                [5, 0, 'work'],       // Very short, due today
                [120, 2, 'work'],     // Long but urgent
                [30, 14, 'school'],   // Short but far deadline
                [180, 3, 'work'],     // Long and somewhat urgent
                [60, 0, 'personal'],  // Moderate, due today
            ],
            'labels' => [
                // High priorities
                'High', 'High', 'High', 'High', 'High',
                
                // Medium priorities
                'Medium', 'Medium', 'Medium', 'Medium', 'Medium',
                
                // Low priorities
                'Low', 'Low', 'Low', 'Low', 'Low',
                
                // Additional labels
                'High', 'High', 'Low', 'Medium', 'High'
            ]
        ];
    }

    public static function getExampleTasks()
    {
        return [
            'High Priority Examples' => [
                ['task' => 'Submit urgent report', 'length' => 15, 'deadline' => 1, 'category' => 'work'],
                ['task' => 'Study for quiz tomorrow', 'length' => 30, 'deadline' => 1, 'category' => 'school'],
                ['task' => 'Doctor appointment prep', 'length' => 45, 'deadline' => 2, 'category' => 'personal'],
            ],
            'Medium Priority Examples' => [
                ['task' => 'Complete project documentation', 'length' => 60, 'deadline' => 3, 'category' => 'work'],
                ['task' => 'Prepare presentation slides', 'length' => 90, 'deadline' => 5, 'category' => 'school'],
                ['task' => 'Grocery shopping', 'length' => 75, 'deadline' => 7, 'category' => 'personal'],
            ],
            'Low Priority Examples' => [
                ['task' => 'Research paper', 'length' => 120, 'deadline' => 14, 'category' => 'school'],
                ['task' => 'Annual report preparation', 'length' => 150, 'deadline' => 10, 'category' => 'work'],
                ['task' => 'Home renovation planning', 'length' => 180, 'deadline' => 20, 'category' => 'personal'],
            ]
        ];
    }
}