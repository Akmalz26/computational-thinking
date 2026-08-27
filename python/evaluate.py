#!/usr/bin/env python3
import os
import sys

# Ensure Windows system environment variables are set before importing packages (Winsock LSP / _overlapped)
if sys.platform == 'win32':
    sys_root = os.environ.get('SYSTEMROOT') or os.environ.get('SystemRoot') or r'C:\Windows'
    os.environ['SYSTEMROOT'] = sys_root
    os.environ['SystemRoot'] = sys_root
    windir = os.environ.get('WINDIR') or os.environ.get('windir') or sys_root
    os.environ['WINDIR'] = windir
    os.environ['windir'] = windir
    if 'TEMP' not in os.environ and 'TMP' not in os.environ:
        os.environ['TEMP'] = os.path.join(sys_root, 'Temp')
        os.environ['TMP'] = os.path.join(sys_root, 'Temp')

import argparse
import json

def main():
    parser = argparse.ArgumentParser(description="Evaluate model and show metrics")
    parser.add_argument("--model-dir", type=str, default="storage/app/ml")
    args = parser.parse_args()

    metrics_path = os.path.join(args.model_dir, "evaluation_metrics.json")

    if not os.path.exists(metrics_path):
        print(json.dumps({"error": "No evaluation metrics found. Please train the model first."}))
        sys.exit(1)

    try:
        with open(metrics_path, 'r') as f:
            metrics = json.load(f)
        
        print(json.dumps(metrics))
        sys.exit(0)
    except Exception as e:
        print(json.dumps({"error": str(e)}))
        sys.exit(1)

if __name__ == "__main__":
    main()
