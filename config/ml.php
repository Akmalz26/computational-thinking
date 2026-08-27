<?php

return [
    'python_path' => env('PYTHON_PATH', PHP_OS_FAMILY === 'Windows'
        ? 'C:\\Users\\Ismiani\\AppData\\Local\\Programs\\Python\\Python314\\python.exe'
        : '/usr/local/bin/python3'),
    'scripts_path' => base_path('python'),
    'model_path' => storage_path('app/ml/model.pkl'),
    'encoder_path' => storage_path('app/ml/label_encoder.pkl'),
    'metrics_path' => storage_path('app/ml/evaluation_metrics.json'),
    'default_dataset' => base_path('Dataset_CT_SMK_50_35_15.csv'),
    'dataset_storage_path' => storage_path('app/datasets/Dataset_CT_SMK_50_35_15.csv'),
];
