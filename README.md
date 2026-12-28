# DCIT 201 Assignment 2: PHP Object-Oriented Programming

**Student:** Afful Desmond Baidoo  
**Student ID:** 22450731  
**Course:** DCIT 201

## Overview

This repository contains four PHP exercises covering encapsulation, inheritance, polymorphism, and abstraction. Each question is in its own folder and includes an `index.php` file that demonstrates the classes and methods.

## Requirements

- PHP 8 or later
- A terminal such as the VS Code integrated terminal

## How to run

From the repository root, run the question you want to view:

```powershell
C:\php\php.exe .\q1-encapsulation\index.php
C:\php\php.exe .\q2-inheritance\index.php
C:\php\php.exe .\q3-polymorphism\index.php
C:\php\php.exe .\q4-abstraction\index.php
```
## Question 1: Encapsulation

`StudentRecord` keeps its score data private and exposes methods for adding scores, calculating the average, and retrieving a grade. The student ID is readonly, so it cannot be changed after the object is created.

The example checks valid score entry and rejects invalid or duplicate entries and attempts to exceed the allowed number of scores. It also demonstrates that outside code cannot access the private scores or change the readonly student ID.

The displayed average for the accepted scores is **78.75**. The example also catches the error from creating a record with an empty student name.
## Question 2: Inheritance

`FoodItem` and `ElectronicItem` extend `Product`. `SmartPhone` extends `ElectronicItem`, so it also inherits from `Product`. The subclasses add their own details and customize the product summary. The example shows an expired food item, a fresh food item, product summaries, a discounted smartphone price, and the smartphone’s parent class chain.

I tried overriding the final `Product::getSku()` method in `FoodItem`. PHP reported:

```text
Fatal error: Cannot override final method Product::getSku()
```
`getSku()` is final in `Product`, so PHP prevents `FoodItem` from overriding it.

## Question 3: Polymorphism

`PaymentMethod` defines a common interface for the payment classes. `MobileMoney`, `CardPayment`, `CashPayment`, and `BankTransfer` each provide their own payment name and fee calculation. The `checkout()` function accepts any `PaymentMethod`, so it can process each payment type through the same interface.

For an amount of GHS 200.00, the fees shown are GHS 2.00 for Mobile Money, GHS 5.00 for Card, GHS 0.00 for Cash, and GHS 3.50 for Bank Transfer. The total fees are GHS 10.50. The example also rejects a mobile money number that does not meet the required format.

## Question 4: Abstraction

`Exportable` defines the methods that each exporter must provide. The abstract `ReportExporter` class contains the shared export process, while `CsvExporter` and `MarkdownExporter` format the report differently. The `Timestampable` trait adds a generated date to the report footer.

The example exports three student records to both formats and saves them as `output/student-scores.csv` and `output/student-scores.md`. It also catches the error raised when trying to instantiate the abstract `ReportExporter` class.

## GitHub Repository

https://github.com/Desmond-Cyborg/dcit201-assignment2-php-22450731

## Terminal Output

### Question 1

```text
Student: Afful Desmond Baidoo
Add DCIT 201: true
Add DCIT 202: true
Add score above 100: false
Add duplicate DCIT 201: false
Add badly formatted course code: false
Courses recorded: 2
Average: 78.75
DCIT 201 grade: A
DCIT 202 grade: B
Missing course grade: N/A
Empty name rejected: Name cannot be empty.
Private scores protected: Cannot access private property StudentRecord::$scores
Readonly student ID protected: Cannot modify readonly property StudentRecord::$studentId
```
### Question 2

```text
Jasmine Rice 5kg (FD-001) - GHS 120.00 - Expires: 2020-01-01
Expired? true

Fresh Milk (FD-002) - GHS 25.50 - Expires: 2099-12-31
Expired? false

Laptop (EL-001) - GHS 4500.00 - Warranty: 24 months
SmartPhone (SP-001) - GHS 3500.00 - Warranty: 12 months - Storage: 256 GB
Phone after 10% discount: SmartPhone (SP-001) - GHS 3150.00 - Warranty: 12 months - Storage: 256 GB
SmartPhone instanceof Product: true
SmartPhone parent chain: ElectronicItem -> Product
```
### Question 3

```text
Amount: GHS 200.00 | Method: Mobile Money (MTN - 0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 5678 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Invalid mobile money number rejected: Phone number must be 10 digits and start with 0.
```
### Question 4

```text
CSV report:
Student,DCIT 201,DCIT 202
Ama Mensah,82,76
Kojo Asare,68,71
Esi Owusu,91,85
Records: 3
Generated on 2026-12-28

Markdown report:
# Student Scores
| Student | DCIT 201 | DCIT 202 |
| --- | --- | --- |
| Ama Mensah | 82 | 76 |
| Kojo Asare | 68 | 71 |
| Esi Owusu | 91 | 85 |
Records: 3
Generated on 2026-12-28

Saved CSV: output/student-scores.csv
Saved Markdown: output/student-scores.md
ReportExporter cannot be instantiated: Cannot instantiate abstract class ReportExporter
```