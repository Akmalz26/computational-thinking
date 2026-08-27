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
import pandas as pd
import numpy as np
from sklearn.model_selection import train_test_split
from sklearn.naive_bayes import GaussianNB
from sklearn.preprocessing import LabelEncoder, label_binarize
from sklearn.metrics import accuracy_score, precision_recall_fscore_support, confusion_matrix, roc_curve, auc, roc_auc_score
import joblib

def main():
    parser = argparse.ArgumentParser(description="Train Gaussian Naive Bayes model for Computational Thinking classification")
    parser.add_argument("--dataset", type=str, required=True, help="Path to the CSV dataset")
    parser.add_argument("--model-dir", type=str, default="storage/app/ml", help="Directory to save model files")
    args = parser.parse_args()

    if not os.path.exists(args.dataset):
        print(json.dumps({"error": f"Dataset file not found at {args.dataset}"}))
        sys.exit(1)

    os.makedirs(args.model_dir, exist_ok=True)

    try:
        # Load dataset
        df = pd.read_csv(args.dataset)

        # Standardize column names to lowercase/stripped to handle variation
        # Columns in original: ID_Siswa, Decomposition, Pattern_Recognition, Abstraction, Algorithmic_Thinking, Skor_CT, Label_CT
        # Let's map columns to standard names
        rename_map = {}
        for col in df.columns:
            cleaned = col.strip().lower()
            if cleaned in ['decomposition', 'pattern_recognition', 'patternrecognition']:
                rename_map[col] = 'decomposition' if cleaned == 'decomposition' else 'pattern_recognition'
            elif cleaned == 'abstraction':
                rename_map[col] = 'abstraction'
            elif cleaned in ['algorithmic_thinking', 'algorithmicthinking']:
                rename_map[col] = 'algorithmic_thinking'
            elif cleaned in ['label_ct', 'labelct', 'label', 'target']:
                rename_map[col] = 'label_ct'
            elif cleaned in ['id_siswa', 'idsiswa', 'id']:
                rename_map[col] = 'id_siswa'
        
        # Apply renaming
        # But if standard columns exist in dataset with exact names, let's map them explicitly:
        explicit_map = {
            'Decomposition': 'decomposition',
            'Pattern_Recognition': 'pattern_recognition',
            'Abstraction': 'abstraction',
            'Algorithmic_Thinking': 'algorithmic_thinking',
            'Label_CT': 'label_ct'
        }
        
        for k, v in explicit_map.items():
            if k in df.columns:
                rename_map[k] = v

        df = df.rename(columns=rename_map)

        required_cols = ['decomposition', 'pattern_recognition', 'abstraction', 'algorithmic_thinking', 'label_ct']
        missing_cols = [col for col in required_cols if col not in df.columns]
        if missing_cols:
            print(json.dumps({"error": f"Missing required columns in dataset: {missing_cols}. Available columns: {list(df.columns)}"}))
            sys.exit(1)

        # Clean missing values
        df = df.dropna(subset=required_cols)

        # Features and label
        X = df[['decomposition', 'pattern_recognition', 'abstraction', 'algorithmic_thinking']]
        y = df['label_ct'].astype(str).str.strip()

        # Encode labels
        label_encoder = LabelEncoder()
        y_encoded = label_encoder.fit_transform(y)
        
        # We want to ensure classes are encoded consistently. 
        # LabelEncoder fits classes in alphabetical order: 'Rendah', 'Sedang', 'Tinggi'
        # Classes: Rendah (0), Sedang (1), Tinggi (2)
        classes = label_encoder.classes_.tolist()

        # Split dataset 80% train, 20% test
        X_train, X_test, y_train, y_test = train_test_split(
            X, y_encoded, test_size=0.20, random_state=42, stratify=y_encoded
        )

        # Train Gaussian Naive Bayes
        model = GaussianNB()
        model.fit(X_train, y_train)

        # Predictions & Probabilities
        y_pred = model.predict(X_test)
        y_score = model.predict_proba(X_test)

        # Save model and encoder
        model_path = os.path.join(args.model_dir, "model.pkl")
        encoder_path = os.path.join(args.model_dir, "label_encoder.pkl")
        
        joblib.dump(model, model_path)
        joblib.dump(label_encoder, encoder_path)

        # Calculate standard metrics
        accuracy = accuracy_score(y_test, y_pred)
        precision, recall, f1, _ = precision_recall_fscore_support(y_test, y_pred, average='weighted')
        
        # Calculate confusion matrix
        cm = confusion_matrix(y_test, y_pred)
        
        # Standard metrics per class
        precision_per_class, recall_per_class, f1_per_class, _ = precision_recall_fscore_support(
            y_test, y_pred, labels=range(len(classes))
        )

        # Multi-class ROC & AUC (One-vs-Rest)
        y_test_bin = label_binarize(y_test, classes=list(range(len(classes))))
        if len(classes) == 2:
            y_test_bin = np.column_stack((1 - y_test_bin, y_test_bin))

        n_classes = len(classes)
        roc_data = {
            "classes": {},
            "macro": {},
            "micro": {},
            "auc_macro": 0.0,
            "auc_weighted": 0.0,
        }

        fpr_dict = {}
        tpr_dict = {}
        roc_auc_dict = {}

        for i, class_name in enumerate(classes):
            if np.sum(y_test_bin[:, i]) > 0:
                fpr, tpr, _ = roc_curve(y_test_bin[:, i], y_score[:, i])
                roc_auc = float(auc(fpr, tpr))
            else:
                fpr, tpr, roc_auc = np.array([0.0, 1.0]), np.array([0.0, 1.0]), 0.5

            fpr_dict[i] = fpr
            tpr_dict[i] = tpr
            roc_auc_dict[class_name] = roc_auc

            roc_data["classes"][class_name] = {
                "fpr": [round(float(v), 4) for v in fpr],
                "tpr": [round(float(v), 4) for v in tpr],
                "auc": round(float(roc_auc), 4)
            }

        # Micro-average ROC
        fpr_micro, tpr_micro, _ = roc_curve(y_test_bin.ravel(), y_score.ravel())
        auc_micro = float(auc(fpr_micro, tpr_micro))
        roc_data["micro"] = {
            "fpr": [round(float(v), 4) for v in fpr_micro],
            "tpr": [round(float(v), 4) for v in tpr_micro],
            "auc": round(float(auc_micro), 4)
        }

        # Macro-average ROC
        all_fpr = np.unique(np.concatenate([fpr_dict[i] for i in range(n_classes)]))
        mean_tpr = np.zeros_like(all_fpr)
        for i in range(n_classes):
            mean_tpr += np.interp(all_fpr, fpr_dict[i], tpr_dict[i])
        mean_tpr /= n_classes
        auc_macro = float(auc(all_fpr, mean_tpr))
        roc_data["macro"] = {
            "fpr": [round(float(v), 4) for v in all_fpr],
            "tpr": [round(float(v), 4) for v in mean_tpr],
            "auc": round(float(auc_macro), 4)
        }

        # Overall weighted AUC
        try:
            auc_weighted = float(roc_auc_score(y_test_bin, y_score, average='weighted'))
        except Exception:
            auc_weighted = float(auc_macro)

        roc_data["auc_macro"] = round(float(auc_macro), 4)
        roc_data["auc_weighted"] = round(float(auc_weighted), 4)

        report = {
            "accuracy": float(accuracy),
            "precision": float(precision),
            "recall": float(recall),
            "f1_score": float(f1),
            "auc_score": float(auc_weighted),
            "auc_macro": float(auc_macro),
            "auc_weighted": float(auc_weighted),
            "confusion_matrix": cm.tolist(),
            "classes": classes,
            "metrics_per_class": {
                c: {
                    "precision": float(precision_per_class[i]),
                    "recall": float(recall_per_class[i]),
                    "f1_score": float(f1_per_class[i]),
                    "auc": float(roc_auc_dict.get(c, 0.0))
                } for i, c in enumerate(classes)
            },
            "roc_curve": roc_data,
            "dataset_size": len(df),
            "training_size": len(X_train),
            "testing_size": len(X_test),
            "model_path": model_path,
            "encoder_path": encoder_path
        }

        # Save evaluation metrics JSON
        metrics_path = os.path.join(args.model_dir, "evaluation_metrics.json")
        with open(metrics_path, 'w') as f:
            json.dump(report, f, indent=4)

        print(json.dumps(report))
        sys.exit(0)

    except Exception as e:
        import traceback
        print(json.dumps({"error": str(e), "traceback": traceback.format_exc()}))
        sys.exit(1)

if __name__ == "__main__":
    main()
