# 5.2 Grade Report

**Topic:** Module 5: Collections & Data Transformation

## Purpose
Produce a nested student grade report grouped by class and subject where every known subject appears with deterministic ordering even if it has zero grades.

## What You'll Learn
Building multi-level `groupBy` pipelines, guaranteeing stable sorted keys regardless of input order, and filling missing categories with zeroed defaults.

## Idea

Nested `groupBy` with stable keys.

## Statement

Group student grades by class then subject. Every subject must appear for each class, even when empty.

## Detailed Contract

### Service Class

- **Class:** `App\Services\GradeReportService` (`app/Services/GradeReportService.php`)
- **Method:** `public function generate(array $grades, array $subjects): array`

### Input Shape

- `$grades`: list of grade records:
  ```php
  [
      'student' => 'Amina',
      'class' => '10-A',
      'subject' => 'Math',
      'score' => 92.5,
  ]
  ```
- `$subjects`: list of all expected subject names, e.g. `['Math', 'Science', 'History']`.

### Output Shape

An associative array keyed by **sorted class name** (ascending), where each value is an associative array keyed by **sorted subject name** (ascending):

```php
[
    '10-A' => [
        'History' => ['count' => 0, 'average' => 0.0],
        'Math' => ['count' => 2, 'average' => 87.5],
        'Science' => ['count' => 1, 'average' => 90.0],
    ],
]
```

### Rules

- Every class present in `$grades` appears in alphabetical (ascending) key order.
- Every subject in `$subjects` (plus any subject found in `$grades`) appears under every class in alphabetical (ascending) key order.
- A subject with no grades in a given class has `['count' => 0, 'average' => 0.0]`.
- `average` is a float rounded to 2 decimal places.
- If `$grades` is empty, return `[]`.
- The order of elements in `$grades` or `$subjects` must not affect the output.

## Test Cases

- [ ] Keys (classes and subjects) are ordered and stable
- [ ] A subject without grades has `count = 0` and `average = 0.0`
- [ ] Averages are correct and rounded to 2 decimal places
- [ ] Input order does not change the result
