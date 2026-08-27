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
import joblib
import numpy as np

def main():
    parser = argparse.ArgumentParser(description="Predict Computational Thinking category using Naive Bayes")
    parser.add_argument("--decomposition", type=float, required=True)
    parser.add_argument("--pattern_recognition", type=float, required=True)
    parser.add_argument("--abstraction", type=float, required=True)
    parser.add_argument("--algorithmic_thinking", type=float, required=True)
    parser.add_argument("--model-dir", type=str, default="storage/app/ml")
    args = parser.parse_args()

    model_path = os.path.join(args.model_dir, "model.pkl")
    encoder_path = os.path.join(args.model_dir, "label_encoder.pkl")

    if not os.path.exists(model_path) or not os.path.exists(encoder_path):
        print(json.dumps({"error": "Model files not found. Please train the model first."}))
        sys.exit(1)

    try:
        # Load model and encoder
        model = joblib.load(model_path)
        label_encoder = joblib.load(encoder_path)

        # Prepare input features
        # Must match order in training: decomposition, pattern_recognition, abstraction, algorithmic_thinking
        features = np.array([[
            args.decomposition,
            args.pattern_recognition,
            args.abstraction,
            args.algorithmic_thinking
        ]])

        # Predict class index
        pred_idx = model.predict(features)[0]
        prediction = label_encoder.inverse_transform([pred_idx])[0]

        # Predict probabilities
        probabilities = model.predict_proba(features)[0]

        # Map classes to probabilities
        classes = label_encoder.classes_.tolist()
        prob_dict = {
            cls: float(prob) for cls, prob in zip(classes, probabilities)
        }

        output = {
            "prediction": prediction,
            "probabilities": prob_dict
        }

        print(json.dumps(output))
        sys.exit(0)

    except Exception as e:
        print(json.dumps({"error": str(e)}))
        sys.exit(1)

if __name__ == "__main__":
    main()
