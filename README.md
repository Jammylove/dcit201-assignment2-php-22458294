## Q1 - Encapsulation (Student Record)

Name: Jamila Ewusi
Student ID: 22458294
Repository: https://github.com/Jammylove/dcit201-assignment2-php-22458294

## How to run

php q1-encapsulation/index.php
## Design choices

- studentId is public readonly, so it can be read but never changed after creation.
- name and scores are private, so outside code cannot change them directly. This is encapsulation.
- The constructor validates the ID (exactly 8 digits) and name (not empty), and throws InvalidArgumentException if invalid.
- setName validates the new name the same way.
- addScore returns false for an invalid course code, a score outside 0 to 100, or a duplicate course. It returns true on success.
- getAverage returns 0.0 when there are no scores, to avoid dividing by zero.
- getGrade returns N/A for a course that does not exist.

## Q2 - Inheritance

Run: php q2-inheritance/index.php

Output:
Jasmine Rice 5kg (FD-001) - GHS 120.00 (expires: 2026-12-01)
Electric Kettle (EL-001) - GHS 250.00 (warranty: 12 months)
Galaxy A15 (EL-002) - GHS 1,850.00 (warranty: 24 months) - Brand: Samsung
Jasmine Rice 5kg (FD-001) - GHS 108.00 (expires: 2026-12-01)

FoodItem and ElectronicItem extend Product, so they inherit its properties and applyDiscount(). SmartPhone extends ElectronicItem, so it also inherits from Product.

Each child calls parent::__construct() for the shared name, price and SKU, and overrides getSummary() using parent::getSummary() plus its own extra information.

getSku() is final in Product, so it cannot be overridden. Adding getSku() to FoodItem gave: Fatal error: Cannot override final method Product::getSku(). I removed the test method after.

## Q3 - Polymorphism

Run: php q3-polymorphism/index.php

Output:
GHS 200.00 via Mobile Money (MTN - 0241234567) - Fee: GHS 2.00 - Total: GHS 202.00
GHS 200.00 via Card (**** 1234) - Fee: GHS 5.00 - Total: GHS 205.00
GHS 200.00 via Cash - Fee: GHS 0.00 - Total: GHS 200.00
GHS 200.00 via Bank Transfer (GCB) - Fee: GHS 3.50 - Total: GHS 203.50
Total fees: GHS 10.50

All four classes implement PaymentMethod, so each must provide getName() and fee(). checkout() only knows the PaymentMethod interface, not the exact class.

This is polymorphism: the same checkout() call and the same loop work for MobileMoney, CardPayment, CashPayment and BankTransfer, but each object calculates its own fee and name differently.

Network is a backed enum, so MobileMoney only accepts MTN, Telecel or AirtelTigo. An invalid network like Network::Vodafone gives an error because that case does not exist.
## Q4 - Abstraction

Exportable is an interface, so CsvExporter and MarkdownExporter must both provide export() and getFileExtension().

ReportExporter is an abstract class. It stores the shared title and generated date, and provides header(), but it cannot be instantiated directly because export() is abstract.

Timestampable is a trait used by ReportExporter to provide generatedAt().

saveReport() accepts any Exportable, so the same function saves both the CSV and Markdown files to the output folder without knowing the exact class.

## AI Declaration
I used AI to help understand OOP concepts and structure the code for Q1-Q4 and this README. I reviewed and tested the code, and I understand and can explain every part submitted.
