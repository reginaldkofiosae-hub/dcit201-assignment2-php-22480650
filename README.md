# DCIT 201 – Assignment 2: Object-Oriented Programming Principles in PHP

**Name:** REGINALD OSAE  
**Student ID:** 22480650  
**Public repository:** https://github.com/reginaldkofiosae-hub/dcit201-assignment2-php-22480650

> Replace the student ID and repository link placeholders before submission. Update the name if your official registered name is different.

## Requirements

- PHP 8.1 or later (the solution uses enums, `match`, constructor property promotion and `readonly`).
- Run commands from the repository's top-level directory.
- Each PHP file starts with `declare(strict_types=1);`.

## Folder structure

```text
dcit201-assignment2-php/
├── q1-encapsulation/
├── q2-inheritance/
├── q3-polymorphism/
├── q4-abstraction/
└── README.md
```

## Question 1 – Encapsulation

Run:

```bash
php q1-encapsulation/index.php
```

The program creates a student record, adds valid course scores, rejects an out-of-range score, duplicate course and invalid course code, calculates the average and displays grades. It also demonstrates that an empty name, outside access to the private scores array and modification of the readonly student ID are rejected.

### Private versus readonly

`private` controls visibility: a private property can only be accessed from inside the class that declares it. The `$scores` array is private so callers cannot bypass `addScore()` and insert unchecked values.

`readonly` controls reassignment after initialization. The public readonly `$studentId` can be read by code outside the class, but it cannot be changed after the object is constructed. It is public because other parts of a program may need to identify the record, and readonly because the ID must remain fixed.

### Sample output

```text
Student: REGINALD OSAE
Student ID: 12345678

DCIT 201 added: Yes
MATH 122 added: Yes
STAT 223 added: Yes
Score above 100 accepted: No
Duplicate course accepted: No
Bad course code accepted: No

Course count: 3
Average: 77.17
DCIT 201 grade: A
MATH 122 grade: B+
Unknown course grade: N/A
Empty name rejected: Name cannot be empty.
Outside access to scores rejected: Cannot access private property StudentRecord::$scores
Changing readonly student ID rejected: Cannot modify readonly property StudentRecord::$studentId
```

PHP may phrase the final two error messages slightly differently depending on the PHP version.

## Question 2 – Inheritance

Run:

```bash
php q2-inheritance/index.php
```

The test creates two food products, an electronic item and a smartphone. It prints summaries, checks expiry dates, applies a discount to the phone, and checks the smartphone's inheritance relationship.

### Why SmartPhone can use `$this->name` but not `$this->sku`

`$name` is protected in `Product`. Protected properties are accessible inside the class and its subclasses, so `SmartPhone` can access it through inheritance. `$sku` is private in `Product`; private properties are accessible only inside `Product`, so subclasses cannot access `$sku` directly. The subclass can use the public `getSku()` method instead.

### Attempt to override `getSku()`

If `FoodItem` declares its own `getSku()` method, PHP reports a fatal error similar to:

```text
Cannot override final method Product::getSku()
```

The method is final, so a child class is not allowed to replace it. The implementation keeps `getSummary()` overridable because the question specifically requires `FoodItem`, `ElectronicItem` and `SmartPhone` to extend their parent summaries. Making `getSummary()` final would contradict that requirement.

## Question 3 – Polymorphism

Run:

```bash
php q3-polymorphism/index.php
```

The test puts mobile money, card, cash and bank transfer objects in one array. It calls the same `checkout()` function for each payment type and adds the fees.

### How checkout gives different results

`checkout()` accepts the `PaymentMethod` interface. Each payment class implements `getName()` and `getFee()` in its own way. When `checkout()` calls those methods, PHP runs the implementation belonging to the actual object. This is polymorphism: one common interface supports different behaviours without changing the checkout function.

To add a gift voucher, create a `GiftVoucher` class that implements `PaymentMethod` and define its name and fee rules. The existing `checkout()` function and the existing payment classes would not need to change.

### Sample output

```text
Payment method: MTN Mobile Money (0241234567)
Amount: GHS 200.00
Fee: GHS 2.00
Total: GHS 202.00

Payment method: Card ending 3456
Amount: GHS 200.00
Fee: GHS 5.00
Total: GHS 205.00

Payment method: Cash
Amount: GHS 200.00
Fee: GHS 0.00
Total: GHS 200.00

Payment method: Bank Transfer (GCB Bank)
Amount: GHS 200.00
Fee: GHS 3.50
Total: GHS 203.50

Total of all fees: GHS 10.50
Invalid mobile money number rejected: Phone number must be 10 digits and start with 0.
```

## Question 4 – Abstraction

Run:

```bash
php q4-abstraction/index.php
```

The program exports three student-score records as CSV and Markdown, prints both exports, and saves them in `q4-abstraction/output/`.

### Why export() is final while formatHeader() and formatRow() are abstract

`export()` is final because the overall export sequence should remain consistent: create the header, process every row and add the footer. Making it final prevents subclasses from changing that sequence. `formatHeader()` and `formatRow()` are abstract because each exporter must provide its own format-specific implementation. CSV uses comma-separated values, while Markdown uses headings and table syntax.

### Interface, abstract class and trait

- **Interface (`Exportable`):** defines the methods that every exporter must provide. It specifies what an exporter can do without specifying how it does it.
- **Abstract class (`ReportExporter`):** provides shared report data and the common export process. It also declares formatting methods that concrete subclasses must implement.
- **Trait (`Timestampable`):** provides reusable timestamp functionality that the report exporter can include without inheriting from another class.

The CSV file is saved as `q4-abstraction/output/lab-scores.csv`, and the Markdown file is saved as `q4-abstraction/output/lab-scores.md`.

## AI-use statement

I used ChatGPT to help generate and organize the PHP code, explain the object-oriented programming principles, and prepare the README. I will review, run and understand the code so I can explain the implementation during a demonstration.
