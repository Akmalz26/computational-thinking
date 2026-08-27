<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;

class MachineLearningService
{
    protected string $pythonPath;
    protected string $scriptsPath;
    protected string $modelDir;

    public function __construct()
    {
        $configuredPython = trim((string) config('ml.python_path', ''));
        $this->pythonPath = $this->resolvePythonPath($configuredPython);
        $this->scriptsPath = config('ml.scripts_path', base_path('python'));
        $this->modelDir = storage_path('app/ml');
    }

    protected function resolvePythonPath(string $configuredPython): string
    {
        if ($configuredPython !== '' && !str_contains($configuredPython, '/venv/bin/python3') && !str_contains($configuredPython, '/bin/python3')) {
            $normalized = str_replace('\\', '/', $configuredPython);
            if (file_exists($configuredPython) && is_file($configuredPython)) {
                return $configuredPython;
            }

            if (file_exists($normalized) && is_file($normalized)) {
                return $normalized;
            }
        }

        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            foreach (['py', 'python', 'python3'] as $candidate) {
                $process = new Process([$candidate, '--version'], null, $this->getEnvironment());
                $process->run();

                if ($process->isSuccessful()) {
                    return $candidate;
                }
            }

            return 'py';
        }

        return $configuredPython !== '' ? $configuredPython : 'python3';
    }

    /**
     * Get environment variables for Python subprocess execution.
     * Ensures critical Windows networking and system variables (SYSTEMROOT, WINDIR, PATH, TEMP)
     * are present, even when executed under Apache/PHP-FPM/CGI.
     */
    protected function getEnvironment(): array
    {
        $env = [];

        // Collect string values from $_SERVER and $_ENV
        foreach ($_SERVER as $k => $v) {
            if (is_string($v) && $v !== '') {
                $env[$k] = $v;
            }
        }
        foreach ($_ENV as $k => $v) {
            if (is_string($v) && $v !== '') {
                $env[$k] = $v;
            }
        }

        // Essential variables from getenv
        $keys = [
            'SYSTEMROOT', 'SystemRoot',
            'WINDIR', 'windir',
            'PATH', 'Path',
            'TEMP', 'TMP',
            'USERPROFILE', 'APPDATA', 'LOCALAPPDATA',
            'COMSPEC', 'PATHEXT'
        ];

        foreach ($keys as $key) {
            $val = getenv($key);
            if ($val !== false && $val !== '') {
                $env[$key] = $val;
            }
        }

        // Guarantees for Windows environment
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            $sysRoot = $env['SYSTEMROOT'] ?? $env['SystemRoot'] ?? getenv('SYSTEMROOT') ?: getenv('SystemRoot') ?: 'C:\\Windows';
            $env['SYSTEMROOT'] = $sysRoot;
            $env['SystemRoot'] = $sysRoot;

            $windir = $env['WINDIR'] ?? $env['windir'] ?? getenv('WINDIR') ?: getenv('windir') ?: $sysRoot;
            $env['WINDIR'] = $windir;
            $env['windir'] = $windir;

            if (empty($env['PATH']) && empty($env['Path'])) {
                $env['PATH'] = "{$sysRoot}\\system32;{$sysRoot};{$sysRoot}\\System32\\Wbem";
            }

            if (empty($env['TEMP']) && empty($env['TMP'])) {
                $env['TEMP'] = "{$sysRoot}\\Temp";
                $env['TMP'] = "{$sysRoot}\\Temp";
            }
        }

        return $env;
    }

    /**
     * Train the Gaussian Naive Bayes model.
     *
     * @param string $datasetPath Path to the CSV dataset
     * @return array Training results (accuracy, precision, recall, f1, confusion matrix, etc.)
     * @throws \Exception
     */
    public function trainModel(string $datasetPath): array
    {
        if (!file_exists($datasetPath)) {
            throw new \Exception("Dataset file not found at: {$datasetPath}");
        }

        // Ensure storage directory for model exists
        if (!is_dir($this->modelDir)) {
            mkdir($this->modelDir, 0755, true);
        }

        $script = $this->scriptsPath . '/train_model.py';

        $process = new Process(
            [
                $this->pythonPath,
                $script,
                '--dataset',
                $datasetPath,
                '--model-dir',
                $this->modelDir
            ],
            base_path(),
            $this->getEnvironment()
        );
        
        $process->setTimeout(60); // Max 60 seconds
        $process->run();

        if (!$process->isSuccessful()) {
            throw new ProcessFailedException($process);
        }

        $output = $process->getOutput();
        $result = json_decode($output, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \Exception("Failed to parse training output: " . json_last_error_msg() . "\nRaw output: " . $output);
        }

        if (isset($result['error'])) {
            throw new \Exception("Python Error during training: " . $result['error'] . "\nTraceback: " . ($result['traceback'] ?? ''));
        }

        return $result;
    }

    /**
     * Predict CT Category and class probabilities based on score components.
     *
     * @param array $scores Keys: decomposition, pattern_recognition, abstraction, algorithmic_thinking
     * @return array Keys: prediction, probabilities
     * @throws \Exception
     */
    public function predict(array $scores): array
    {
        $script = $this->scriptsPath . '/predict.py';

        $process = new Process(
            [
                $this->pythonPath,
                $script,
                '--decomposition',
                (string)($scores['decomposition'] ?? 0),
                '--pattern_recognition',
                (string)($scores['pattern_recognition'] ?? 0),
                '--abstraction',
                (string)($scores['abstraction'] ?? 0),
                '--algorithmic_thinking',
                (string)($scores['algorithmic_thinking'] ?? 0),
                '--model-dir',
                $this->modelDir
            ],
            base_path(),
            $this->getEnvironment()
        );

        $process->setTimeout(60);
        $process->run();

        if (!$process->isSuccessful()) {
            throw new ProcessFailedException($process);
        }

        $output = $process->getOutput();
        $result = json_decode($output, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \Exception("Failed to parse prediction output: " . json_last_error_msg() . "\nRaw output: " . $output);
        }

        if (isset($result['error'])) {
            throw new \Exception("Python Error during prediction: " . $result['error']);
        }

        return $result;
    }

    /**
     * Get the saved evaluation metrics.
     *
     * @return array|null Metrics or null if not trained
     */
    public function getEvaluationMetrics(): ?array
    {
        $script = $this->scriptsPath . '/evaluate.py';

        $process = new Process(
            [
                $this->pythonPath,
                $script,
                '--model-dir',
                $this->modelDir
            ],
            base_path(),
            $this->getEnvironment()
        );

        $process->setTimeout(30);
        $process->run();

        if (!$process->isSuccessful()) {
            return null;
        }

        $output = $process->getOutput();
        $result = json_decode($output, true);

        if (json_last_error() !== JSON_ERROR_NONE || isset($result['error'])) {
            return null;
        }

        return $result;
    }
}
