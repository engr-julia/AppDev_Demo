# PHP Fundamentals: Lesson Demos

This README provides a structured overview of the PHP demonstration files, covering essential programming concepts from basic conditional logic to advanced functional programming and strict typing.

---

### 📂 File Overview

| File | Primary Focus | Key Concepts |
| :--- | :--- | :--- |
| **demo1.php** | Conditional Structures | `if`, `else`, `elseif`, nested `if`. |
| **demo2.php** | Conditional HTML | Mixing PHP with HTML/Tailwind CSS using alternative syntax. |
| **demo3.php** | Operators | Comparison (`==` vs `===`) and Logical (`and`, `or`, `xor`). |
| **demo4.php** | Basic Functions | Function declaration, calling, and `return` values. |
| **demo5.php** | Function Arguments | Default values and variadic parameters (`...$vars`). |
| **demo6.php** | Variable Scope | Global vs. Local scope and the `global` keyword. |
| **demo7.php** | Constants | Defining immutable values using `define()` and `const`. |
| **demo8.php** | Type Safety | Type hinting and `strict_types=1` declarations. |
| **demo9.php** | Advanced Functions | Anonymous functions (Closures) and the `use` keyword. |

---

### 🛠 Detailed Breakdowns

#### 1. Control Flow & Logic
* **demo1.php**: Demonstrates standard decision-making logic evaluating conditions such as age for voting eligibility and grade averages for passing/failing status.
* **demo2.php**: Shows the "Alternative Syntax" for control structures (e.g., `if: ... endif;`), which is cleaner when embedding logic directly inside HTML templates.
* **demo3.php**: Highlights the importance of **Type Checking**; for example, `$x == $y` checks only value, while `$x === $y` checks both value and data type.

#### 2. Functional Programming
* **demo4.php & demo5.php**: Covers the lifecycle of a function, including **Variadic Functions**, which allow a single function to process an unlimited number of arguments using the `...` operator.
* **demo8.php**: Introduces **Strict Typing**; by declaring `strict_types=1`, the script enforces that function arguments and return values match their declared types.
* **demo9.php**: Explores **Closures** and shows how a function can "capture" a variable from its outer scope using the `use` keyword to maintain state.

#### 3. Scope and Constants
* **demo6.php**: Explains variable scope, specifically how variables defined outside functions require the `global` keyword to be accessed within a function's local scope.
* **demo7.php**: Contrasts `define()` (run-time constants) with `const` (compile-time constants), both of which are globally accessible once defined.

---

### 🚀 How to Run
1. Ensure you have a PHP environment installed (like XAMPP, WAMP, or Local PHP).
2. Place these files in your web directory (e.g., `htdocs`).
3. Navigate to `localhost/filename.php` in your browser to see the output.
