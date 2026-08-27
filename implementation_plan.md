# CT Learning Recommendation System (CT-LRS) — Implementation Plan

Sistem Rekomendasi Strategi Pembelajaran Berdasarkan Klasifikasi Computational Thinking Menggunakan Algoritma Naive Bayes

---

## User Review Required

> [!IMPORTANT]
> **Database choice**: The PRD specifies MySQL 8, but the current `.env` uses SQLite. This plan will configure MySQL as the primary database. Please ensure MySQL 8 is installed and a database `ct_lrs` is created before running migrations.

> [!IMPORTANT]
> **AdminLTE integration**: The user request specifies AdminLTE for the admin dashboard template. We will use AdminLTE 3 (Bootstrap 5 compatible) loaded via CDN/npm, NOT Laravel Breeze's default Tailwind views. Laravel Breeze will be installed for auth scaffolding only; all views will be replaced with AdminLTE-based Blade templates.

> [!WARNING]
> **Python dependency**: The ML module requires Python 3.12 with `pandas`, `numpy`, `scikit-learn`, and `joblib`. PHP must have `exec()` / `proc_open()` enabled to call Python scripts from Laravel. Please verify `python3 --version` on your system.

> [!IMPORTANT]
> **Dataset**: The PRD mentions 6841 records. We will generate a synthetic CT dataset via a Python script for development/testing, AND provide the import mechanism for real CSV/XLSX datasets.

---

## Open Questions

> [!IMPORTANT]
> 1. **MySQL credentials**: What are your MySQL host, port, database name, username, and password? Plan defaults to `127.0.0.1:3306`, database `ct_lrs`, user `root`, password empty.
> 2. **Python path**: What is the full path to your Python 3.12 binary? (e.g., `/usr/local/bin/python3` or `/opt/homebrew/bin/python3`)
> 3. **AdminLTE version**: Shall we use AdminLTE 3.2 (latest Bootstrap 5 compatible) via CDN, or install via npm?
> 4. **Deployment target**: Will this be deployed to a VPS, shared hosting, or Docker? This affects the deployment phase configuration.

---

## Architecture Overview

```mermaid
graph TB
    subgraph Frontend["Frontend Layer"]
        A["AdminLTE + Bootstrap 5"]
        B["Chart.js Visualizations"]
        C["DataTables"]
    end

    subgraph Backend["Laravel Backend"]
        D["Controllers"]
        E["Services"]
        F["Repositories"]
        G["Form Requests"]
        H["Middleware"]
        I["Policies"]
    end

    subgraph ML["Python ML Service"]
        J["train_model.py"]
        K["predict.py"]
        L["evaluate.py"]
        M["model.pkl"]
    end

    subgraph DB["MySQL 8"]
        N["users"]
        O["students"]
        P["ct_scores"]
        Q["classifications"]
        R["strategies"]
        S["recommendations"]
        T["model_evaluations"]
        U["datasets"]
    end

    A --> D
    B --> D
    C --> D
    D --> E
    E --> F
    E --> K
    E --> J
    F --> N & O & P & Q & R & S & T & U
    J --> M
    K --> M
    L --> M
```

---

## Database ERD

```mermaid
erDiagram
    users ||--o{ students : "teacher manages"
    students ||--o{ ct_scores : "has scores"
    students ||--o{ classifications : "has classifications"
    classifications ||--o{ recommendations : "generates"
    strategies ||--o{ recommendations : "referenced by"
    users {
        bigint id PK
        string name
        string username UK
        string email UK
        string password
        enum role "admin|teacher|student"
        bigint student_id FK "nullable, for student role"
        timestamps created_at
        timestamps updated_at
    }
    students {
        bigint id PK
        string nis UK
        string nama
        string kelas
        string jurusan
        bigint user_id FK "nullable, linked teacher"
        timestamps created_at
        timestamps updated_at
    }
    ct_scores {
        bigint id PK
        bigint student_id FK
        integer decomposition "0-100"
        integer pattern_recognition "0-100"
        integer abstraction "0-100"
        integer algorithmic_thinking "0-100"
        bigint classified_by FK "user who input"
        timestamps created_at
        timestamps updated_at
    }
    classifications {
        bigint id PK
        bigint student_id FK
        bigint ct_score_id FK
        string kategori "Rendah|Sedang|Tinggi"
        json probabilities
        float confidence
        bigint classified_by FK
        timestamp classified_at
        timestamps created_at
        timestamps updated_at
    }
    strategies {
        bigint id PK
        string kategori "Rendah|Sedang|Tinggi"
        string tipe "strategy|material"
        string nama
        text deskripsi
        integer urutan
        timestamps created_at
        timestamps updated_at
    }
    recommendations {
        bigint id PK
        bigint classification_id FK
        bigint strategy_id FK
        timestamps created_at
        timestamps updated_at
    }
    model_evaluations {
        bigint id PK
        float accuracy
        float precision_score
        float recall
        float f1_score
        json confusion_matrix
        json classification_report
        integer dataset_size
        integer training_size
        integer testing_size
        string model_path
        bigint trained_by FK
        timestamp trained_at
        timestamps created_at
        timestamps updated_at
    }
    datasets {
        bigint id PK
        float decomposition
        float pattern_recognition
        float abstraction
        float algorithmic_thinking
        string label_ct "Rendah|Sedang|Tinggi"
        string source "import|manual"
        timestamps created_at
        timestamps updated_at
    }
```

---

## Proposed Changes

### Phase 1: Project Setup

#### [MODIFY] [composer.json](file:///Users/zetax/Documents/Laravel/computational-thinking/composer.json)
- Add dependencies: `laravel/breeze`, `barryvdh/laravel-dompdf`, `maatwebsite/excel`
- Remove Tailwind-related packages from `package.json`

#### [MODIFY] [.env](file:///Users/zetax/Documents/Laravel/computational-thinking/.env)
- Switch from SQLite to MySQL 8
- Add `PYTHON_PATH` configuration
- Update `APP_NAME` to `CT-LRS`

#### [MODIFY] [package.json](file:///Users/zetax/Documents/Laravel/computational-thinking/package.json)
- Remove tailwindcss, postcss, autoprefixer
- Add bootstrap 5, admin-lte, chart.js, datatables.net

#### [DELETE] [tailwind.config.js](file:///Users/zetax/Documents/Laravel/computational-thinking/tailwind.config.js)
#### [DELETE] [postcss.config.js](file:///Users/zetax/Documents/Laravel/computational-thinking/postcss.config.js)

#### [MODIFY] [vite.config.js](file:///Users/zetax/Documents/Laravel/computational-thinking/vite.config.js)
- Configure for Bootstrap/AdminLTE asset compilation

#### [NEW] `config/ml.php`
- ML configuration: Python path, model path, scripts path

---

### Phase 2: Database & Authentication

#### [MODIFY] [0001_01_01_000000_create_users_table.php](file:///Users/zetax/Documents/Laravel/computational-thinking/database/migrations/0001_01_01_000000_create_users_table.php)
- Add `username`, `role` (enum: admin, teacher, student), `student_id` (nullable FK)
- Keep email but make it nullable (students may not have email)

#### [NEW] `database/migrations/xxxx_create_students_table.php`
```
Schema: id, nis (unique), nama, kelas, jurusan, user_id (nullable FK), timestamps
```

#### [NEW] `database/migrations/xxxx_create_ct_scores_table.php`
```
Schema: id, student_id (FK), decomposition, pattern_recognition, abstraction, algorithmic_thinking, classified_by (FK), timestamps
```

#### [NEW] `database/migrations/xxxx_create_classifications_table.php`
```
Schema: id, student_id (FK), ct_score_id (FK), kategori, probabilities (JSON), confidence, classified_by (FK), classified_at, timestamps
```

#### [NEW] `database/migrations/xxxx_create_strategies_table.php`
```
Schema: id, kategori, tipe, nama, deskripsi, urutan, timestamps
```

#### [NEW] `database/migrations/xxxx_create_recommendations_table.php`
```
Schema: id, classification_id (FK), strategy_id (FK), timestamps
```

#### [NEW] `database/migrations/xxxx_create_model_evaluations_table.php`
```
Schema: id, accuracy, precision_score, recall, f1_score, confusion_matrix (JSON), classification_report (JSON), dataset_size, training_size, testing_size, model_path, trained_by (FK), trained_at, timestamps
```

#### [NEW] `database/migrations/xxxx_create_datasets_table.php`
```
Schema: id, decomposition, pattern_recognition, abstraction, algorithmic_thinking, label_ct, source, timestamps
```

#### [MODIFY] [User.php](file:///Users/zetax/Documents/Laravel/computational-thinking/app/Models/User.php)
- Add `username`, `role`, `student_id` to fillable
- Add role checking methods: `isAdmin()`, `isTeacher()`, `isStudent()`
- Add relationships: `student()`, `classifications()`

#### [NEW] `app/Models/Student.php`
#### [NEW] `app/Models/CtScore.php`
#### [NEW] `app/Models/Classification.php`
#### [NEW] `app/Models/Strategy.php`
#### [NEW] `app/Models/Recommendation.php`
#### [NEW] `app/Models/ModelEvaluation.php`
#### [NEW] `app/Models/Dataset.php`

#### [NEW] `database/seeders/RoleSeeder.php`
- Seed default admin user (admin/admin123)
- Seed default teacher user (guru/guru123)
- Seed strategies and materials for all 3 CT categories

#### [NEW] `database/seeders/StrategySeeder.php`
- Seed all strategies and materials per CT category from PRD

#### [NEW] `app/Http/Middleware/RoleMiddleware.php`
- Role-based access control middleware

#### Authentication Setup (Laravel Breeze)
- Install Breeze for auth scaffolding
- Override all Breeze views with AdminLTE-based templates
- Modify login to use `username` instead of `email`

---

### Phase 3: Machine Learning Module

#### [NEW] `python/requirements.txt`
```
pandas>=2.0
numpy>=1.24
scikit-learn>=1.3
joblib>=1.3
```

#### [NEW] `python/train_model.py`
- Load CSV from `storage/app/datasets/`
- Clean missing values (dropna / fillna with median)
- Encode labels with LabelEncoder
- Split 80/20 train/test
- Train GaussianNB
- Save `model.pkl` and `label_encoder.pkl` to `storage/app/ml/`
- Generate evaluation metrics
- Output JSON to stdout with: accuracy, precision, recall, f1_score, confusion_matrix, classification_report

#### [NEW] `python/predict.py`
- Accept CLI args: `--decomposition`, `--pattern_recognition`, `--abstraction`, `--algorithmic_thinking`
- Load `model.pkl` and `label_encoder.pkl`
- Predict class + probabilities
- Output JSON: `{ "prediction": "Sedang", "probabilities": { "Rendah": 0.15, "Sedang": 0.70, "Tinggi": 0.15 } }`

#### [NEW] `python/evaluate.py`
- Load model and test data
- Generate full evaluation report
- Output JSON with all metrics

#### [NEW] `python/generate_dataset.py`
- Generate synthetic 6841-record CT dataset for development
- Realistic distributions across Rendah/Sedang/Tinggi

#### [NEW] `app/Services/MachineLearningService.php`
- `trainModel(string $datasetPath): array` — calls `train_model.py`
- `predict(array $features): array` — calls `predict.py`
- `evaluate(): array` — calls `evaluate.py`
- Error handling, timeout management, JSON parsing

---

### Phase 4: Core Application Layers (Repository + Service Pattern)

#### Repositories

#### [NEW] `app/Repositories/Contracts/StudentRepositoryInterface.php`
#### [NEW] `app/Repositories/Contracts/CtScoreRepositoryInterface.php`
#### [NEW] `app/Repositories/Contracts/ClassificationRepositoryInterface.php`
#### [NEW] `app/Repositories/Contracts/StrategyRepositoryInterface.php`
#### [NEW] `app/Repositories/Contracts/DatasetRepositoryInterface.php`
#### [NEW] `app/Repositories/Contracts/ModelEvaluationRepositoryInterface.php`

#### [NEW] `app/Repositories/Eloquent/StudentRepository.php`
#### [NEW] `app/Repositories/Eloquent/CtScoreRepository.php`
#### [NEW] `app/Repositories/Eloquent/ClassificationRepository.php`
#### [NEW] `app/Repositories/Eloquent/StrategyRepository.php`
#### [NEW] `app/Repositories/Eloquent/DatasetRepository.php`
#### [NEW] `app/Repositories/Eloquent/ModelEvaluationRepository.php`

#### [NEW] `app/Providers/RepositoryServiceProvider.php`
- Bind interfaces to Eloquent implementations

---

#### Services

#### [NEW] `app/Services/StudentService.php`
- CRUD operations via repository
- Student search and filtering

#### [NEW] `app/Services/CtScoreService.php`
- Score input validation and storage
- Score retrieval with student data

#### [NEW] `app/Services/ClassificationService.php`
- Orchestrate: input scores → call ML → save classification → generate recommendations
- Classification history

#### [NEW] `app/Services/RecommendationService.php`
- Map classification result to strategies
- Build recommendation response

#### [NEW] `app/Services/DatasetService.php`
- Import CSV/XLSX datasets
- Validation, duplicate checking, error reporting
- Export dataset to CSV for ML training

#### [NEW] `app/Services/ReportService.php`
- Generate PDF reports (DomPDF)
- Generate Excel reports (Maatwebsite Excel)

#### [NEW] `app/Services/DashboardService.php`
- Aggregate statistics for admin/teacher dashboards

---

#### Form Requests

#### [NEW] `app/Http/Requests/StoreStudentRequest.php`
#### [NEW] `app/Http/Requests/UpdateStudentRequest.php`
#### [NEW] `app/Http/Requests/StoreCtScoreRequest.php`
#### [NEW] `app/Http/Requests/RunClassificationRequest.php`
#### [NEW] `app/Http/Requests/ImportDatasetRequest.php`

---

#### Controllers

#### [NEW] `app/Http/Controllers/DashboardController.php`
- `adminDashboard()`, `teacherDashboard()`, `studentDashboard()`

#### [NEW] `app/Http/Controllers/StudentController.php`
- Full CRUD + DataTables API

#### [NEW] `app/Http/Controllers/CtScoreController.php`
- Input form, store, index, show

#### [NEW] `app/Http/Controllers/ClassificationController.php`
- Run classification, show results, history

#### [NEW] `app/Http/Controllers/RecommendationController.php`
- View recommendations for a classification

#### [NEW] `app/Http/Controllers/DatasetController.php`
- Import, list, delete datasets

#### [NEW] `app/Http/Controllers/ModelTrainingController.php`
- Train model, view evaluation metrics

#### [NEW] `app/Http/Controllers/EvaluationController.php`
- Display confusion matrix, metrics, charts

#### [NEW] `app/Http/Controllers/ReportController.php`
- Generate and download PDF/Excel reports

#### [NEW] `app/Http/Controllers/UserManagementController.php`
- Admin CRUD for users

---

#### Policies

#### [NEW] `app/Policies/StudentPolicy.php`
#### [NEW] `app/Policies/ClassificationPolicy.php`

---

### Phase 5: Routes

#### [MODIFY] [web.php](file:///Users/zetax/Documents/Laravel/computational-thinking/routes/web.php)

```php
// Auth routes (Breeze)
// Dashboard routes (role-based redirect)
Route::middleware(['auth'])->group(function () {
    // Admin routes
    Route::middleware(['role:admin'])->prefix('admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin']);
        Route::resource('users', UserManagementController::class);
        Route::get('/datasets', [DatasetController::class, 'index']);
        Route::post('/datasets/import', [DatasetController::class, 'import']);
        Route::post('/model/train', [ModelTrainingController::class, 'train']);
        Route::get('/evaluation', [EvaluationController::class, 'index']);
        Route::get('/reports', [ReportController::class, 'adminIndex']);
    });

    // Teacher routes
    Route::middleware(['role:teacher'])->prefix('teacher')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'teacher']);
        Route::resource('students', StudentController::class);
        Route::resource('ct-scores', CtScoreController::class);
        Route::post('/classify', [ClassificationController::class, 'classify']);
        Route::get('/classifications', [ClassificationController::class, 'index']);
        Route::get('/recommendations/{id}', [RecommendationController::class, 'show']);
        Route::get('/reports', [ReportController::class, 'teacherIndex']);
        Route::get('/reports/pdf', [ReportController::class, 'exportPdf']);
        Route::get('/reports/excel', [ReportController::class, 'exportExcel']);
    });

    // Student routes
    Route::middleware(['role:student'])->prefix('student')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'student']);
        Route::get('/classification', [ClassificationController::class, 'myResult']);
        Route::get('/recommendations', [RecommendationController::class, 'myRecommendations']);
    });
});
```

---

### Phase 6: Frontend (AdminLTE + Blade Templates)

#### Layout

#### [NEW] `resources/views/layouts/app.blade.php`
- AdminLTE 3 master layout with sidebar, navbar, footer
- Dynamic sidebar based on user role
- CDN includes: Bootstrap 5, AdminLTE 3, Chart.js, DataTables, Font Awesome 6

#### [NEW] `resources/views/layouts/guest.blade.php`
- Clean login/guest layout with AdminLTE styling

---

#### Auth Views

#### [NEW] `resources/views/auth/login.blade.php`
- Styled login page with AdminLTE card layout
- Soft blue academic color palette
- Username + Password form

---

#### Dashboard Views

#### [NEW] `resources/views/dashboard/admin.blade.php`
- Info cards: Total Students, Total Classifications, Total Dataset, Model Accuracy
- Chart.js: CT Distribution (pie), Classification Trend (line)

#### [NEW] `resources/views/dashboard/teacher.blade.php`
- Info cards: Total Students, Total Classifications
- Chart.js: CT Category Distribution (doughnut), Monthly Stats (bar)

#### [NEW] `resources/views/dashboard/student.blade.php`
- CT score display card
- Classification result with probability gauge
- Recommendation cards

---

#### Student Management Views

#### [NEW] `resources/views/students/index.blade.php` — DataTable listing
#### [NEW] `resources/views/students/create.blade.php` — Create form
#### [NEW] `resources/views/students/edit.blade.php` — Edit form
#### [NEW] `resources/views/students/show.blade.php` — Detail view

---

#### CT Score Views

#### [NEW] `resources/views/ct-scores/index.blade.php` — Score listing with student
#### [NEW] `resources/views/ct-scores/create.blade.php` — Input form (0–100 range sliders)

---

#### Classification Views

#### [NEW] `resources/views/classifications/index.blade.php` — Results table
#### [NEW] `resources/views/classifications/classify.blade.php` — Run classification form
#### [NEW] `resources/views/classifications/result.blade.php` — Result detail with probability chart

---

#### Evaluation Views

#### [NEW] `resources/views/evaluation/index.blade.php`
- Confusion matrix heatmap (Chart.js)
- Metric cards: Accuracy, Precision, Recall, F1
- Performance bar chart

---

#### Recommendation Views

#### [NEW] `resources/views/recommendations/show.blade.php`
- Strategy cards with descriptions
- Material list with icons

---

#### Dataset / Training Views

#### [NEW] `resources/views/datasets/index.blade.php` — Dataset list + import form
#### [NEW] `resources/views/training/index.blade.php` — Train model UI with progress

---

#### Report Views

#### [NEW] `resources/views/reports/index.blade.php` — Report filter + export buttons
#### [NEW] `resources/views/reports/pdf.blade.php` — PDF template

---

#### User Management Views

#### [NEW] `resources/views/users/index.blade.php`
#### [NEW] `resources/views/users/create.blade.php`
#### [NEW] `resources/views/users/edit.blade.php`

---

### Phase 7: Export (PDF & Excel)

#### [NEW] `app/Exports/ClassificationExport.php`
- Maatwebsite Excel export with formatting
- Headers: Student, NIS, CT Scores, Category, Probabilities, Recommendations

#### PDF Report
- DomPDF via `ReportService` with styled template

---

### Phase 8: Testing & Deployment

#### Seeders

#### [MODIFY] `database/seeders/DatabaseSeeder.php`
- Call RoleSeeder, StrategySeeder
- Optionally seed sample students and classifications

#### [NEW] `database/factories/StudentFactory.php`
#### [NEW] `database/factories/CtScoreFactory.php`

---

## Complete Project File Structure

```
computational-thinking/
├── app/
│   ├── Exports/
│   │   └── ClassificationExport.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   └── LoginController.php
│   │   │   ├── ClassificationController.php
│   │   │   ├── CtScoreController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── DatasetController.php
│   │   │   ├── EvaluationController.php
│   │   │   ├── ModelTrainingController.php
│   │   │   ├── RecommendationController.php
│   │   │   ├── ReportController.php
│   │   │   ├── StudentController.php
│   │   │   └── UserManagementController.php
│   │   ├── Middleware/
│   │   │   └── RoleMiddleware.php
│   │   └── Requests/
│   │       ├── ImportDatasetRequest.php
│   │       ├── RunClassificationRequest.php
│   │       ├── StoreCtScoreRequest.php
│   │       ├── StoreStudentRequest.php
│   │       └── UpdateStudentRequest.php
│   ├── Models/
│   │   ├── Classification.php
│   │   ├── CtScore.php
│   │   ├── Dataset.php
│   │   ├── ModelEvaluation.php
│   │   ├── Recommendation.php
│   │   ├── Strategy.php
│   │   ├── Student.php
│   │   └── User.php
│   ├── Policies/
│   │   ├── ClassificationPolicy.php
│   │   └── StudentPolicy.php
│   ├── Providers/
│   │   └── RepositoryServiceProvider.php
│   ├── Repositories/
│   │   ├── Contracts/
│   │   │   ├── ClassificationRepositoryInterface.php
│   │   │   ├── CtScoreRepositoryInterface.php
│   │   │   ├── DatasetRepositoryInterface.php
│   │   │   ├── ModelEvaluationRepositoryInterface.php
│   │   │   ├── StudentRepositoryInterface.php
│   │   │   └── StrategyRepositoryInterface.php
│   │   └── Eloquent/
│   │       ├── ClassificationRepository.php
│   │       ├── CtScoreRepository.php
│   │       ├── DatasetRepository.php
│   │       ├── ModelEvaluationRepository.php
│   │       ├── StudentRepository.php
│   │       └── StrategyRepository.php
│   └── Services/
│       ├── ClassificationService.php
│       ├── CtScoreService.php
│       ├── DashboardService.php
│       ├── DatasetService.php
│       ├── MachineLearningService.php
│       ├── RecommendationService.php
│       ├── ReportService.php
│       └── StudentService.php
├── config/
│   └── ml.php
├── database/
│   ├── factories/
│   │   ├── CtScoreFactory.php
│   │   ├── StudentFactory.php
│   │   └── UserFactory.php
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php (modified)
│   │   ├── 0001_01_01_000001_create_cache_table.php
│   │   ├── 0001_01_01_000002_create_jobs_table.php
│   │   ├── 2024_01_02_000001_create_students_table.php
│   │   ├── 2024_01_02_000002_create_ct_scores_table.php
│   │   ├── 2024_01_02_000003_create_classifications_table.php
│   │   ├── 2024_01_02_000004_create_strategies_table.php
│   │   ├── 2024_01_02_000005_create_recommendations_table.php
│   │   ├── 2024_01_02_000006_create_model_evaluations_table.php
│   │   └── 2024_01_02_000007_create_datasets_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── RoleSeeder.php
│       └── StrategySeeder.php
├── python/
│   ├── requirements.txt
│   ├── train_model.py
│   ├── predict.py
│   ├── evaluate.py
│   └── generate_dataset.py
├── resources/
│   └── views/
│       ├── auth/
│       │   └── login.blade.php
│       ├── classifications/
│       │   ├── classify.blade.php
│       │   ├── index.blade.php
│       │   └── result.blade.php
│       ├── ct-scores/
│       │   ├── create.blade.php
│       │   └── index.blade.php
│       ├── dashboard/
│       │   ├── admin.blade.php
│       │   ├── student.blade.php
│       │   └── teacher.blade.php
│       ├── datasets/
│       │   └── index.blade.php
│       ├── evaluation/
│       │   └── index.blade.php
│       ├── layouts/
│       │   ├── app.blade.php
│       │   └── guest.blade.php
│       ├── recommendations/
│       │   └── show.blade.php
│       ├── reports/
│       │   ├── index.blade.php
│       │   └── pdf.blade.php
│       ├── students/
│       │   ├── create.blade.php
│       │   ├── edit.blade.php
│       │   ├── index.blade.php
│       │   └── show.blade.php
│       ├── training/
│       │   └── index.blade.php
│       └── users/
│           ├── create.blade.php
│           ├── edit.blade.php
│           └── index.blade.php
├── routes/
│   └── web.php
├── storage/
│   └── app/
│       ├── datasets/
│       └── ml/
└── public/
    └── assets/
        └── css/
            └── custom.css
```

---

## Verification Plan

### Automated Tests

1. **Database**: Run `php artisan migrate:fresh --seed` — verify all tables created, seeders run without errors
2. **Python ML**:
   - Run `python3 python/generate_dataset.py` — verify CSV generated with 6841 records
   - Run `python3 python/train_model.py --dataset storage/app/datasets/ct_dataset.csv` — verify model.pkl saved, metrics JSON output
   - Run `python3 python/predict.py --decomposition 75 --pattern_recognition 80 --abstraction 70 --algorithmic_thinking 85` — verify JSON prediction output
3. **Auth**: Test login with admin/teacher/student accounts, verify role-based redirects
4. **CRUD**: Test student CRUD via browser
5. **Classification**: Run classification for a student, verify result and recommendations display
6. **Reports**: Generate PDF and Excel, verify content

### Manual Verification

1. Navigate all dashboard pages as each role
2. Test responsive layout on mobile viewport
3. Verify Chart.js charts render correctly
4. Test dataset import with CSV/XLSX
5. Test model training flow end-to-end
6. Verify PDF/Excel export downloads correctly
