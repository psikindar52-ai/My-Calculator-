# My Calculator

## 1. Project Description

My Calculator is a simple web-based calculator.

It helps users perform basic mathematical calculations such as addition, subtraction, multiplication, and division.

The calculator has a simple design with buttons and a display screen.

## 2. Technologies Used

- **HTML:** Creates the calculator structure.
- **CSS:** Designs the calculator and its buttons.
- **JavaScript:** Handles button clicks and performs calculations.
- **PHP:** Used as the page file extension. PHP functionality is not currently implemented.

## 3. Features

- Addition (+)
- Subtraction (-)
- Multiplication (×)
- Division (÷)
- Percentage (%)
- Decimal point (.)
- Clear button (C)
- Delete last character (⌫)
- Error handling for invalid calculations

## 4. Project Structure

```text
My-Calculator/
│
└── index.php
```

## 5. How to Run the Project

Follow these steps to run the calculator.

**Step 1: Install a Local Server**

Install XAMPP on your computer.

**Step 2: Open XAMPP**

- Start Apache.
- Make sure Apache is running.

**Step 3: Create a Project Folder**

- Open the XAMPP installation folder.
- Open the `htdocs` folder.
- Create a new folder named `My-Calculator`.

**Step 4: Add the Project File**

- Open the `My-Calculator` folder.
- Create a file named `index.php`.
- Copy the calculator code into this file.
- Save the file.

**Step 5: Open the Calculator**

Open your browser and enter:

```text
http://localhost/My-Calculator/
```

**Step 6: Test the Calculator**

- Click number buttons.
- Select a mathematical operator.
- Enter another number.
- Click the equal (=) button.
- Check the result on the display.

## 6. How the Calculator Works

1. The user clicks a number or operator button.
2. JavaScript adds the selected value to the display.
3. When the user clicks the equal button, JavaScript calculates the expression.
4. The result appears on the calculator display.
5. If an invalid calculation occurs, the display shows an error message.

## 7. Main JavaScript Functions

| Function | Purpose |
|---|---|
| `add(value)` | Adds numbers or operators to the display. |
| `clearDisplay()` | Clears the complete display. |
| `deleteLast()` | Deletes the last character. |
| `calculate()` | Calculates the mathematical expression. |

## 8. Future Improvements

- Add keyboard support.
- Improve calculation validation.
- Add calculation history.
- Make the calculator responsive for mobile devices.

## 9. Conclusion

This project helped me understand how HTML, CSS, and JavaScript work together to create a simple web application.

I also learned about JavaScript functions, DOM manipulation, event handling, and basic error handling.
## image of My Calculator
![img_1.png](img_1.png)