
<?php
// PHP opening tag
// This page currently uses HTML, CSS, and JavaScript.
// PHP can be added here later if server-side functionality is required.
?>

<!DOCTYPE html>
<html>
<head>
    <!-- Defines the title displayed in the browser tab -->
    <title>My Calculator</title>

    <style>

        /* Applies box-sizing to all HTML elements.
           Includes padding and border inside the element's total width and height. */
        * {
            box-sizing: border-box;
        }

        /* Styles the complete webpage body */
        body {
            margin: 0;                  /* Removes default browser margin */
            height: 100vh;              /* Makes body height equal to screen height */
            display: flex;              /* Enables Flexbox layout */
            justify-content: center;    /* Centers calculator horizontally */
            align-items: center;        /* Centers calculator vertically */
            background: #e8eaf6;        /* Sets background color */
            font-family: Arial, sans-serif; /* Sets text font */
        }

        /* Main calculator container */
        .calculator {
            width: 320px;               /* Sets calculator width */
            padding: 22px;               /* Adds space inside the container */
            background: white;           /* Sets white background */
            border-radius: 25px;         /* Rounds container corners */
            box-shadow: 0 10px 30px #b5b9d3; /* Adds shadow around calculator */
        }

        /* Calculator heading */
        h2 {
            text-align: center;          /* Centers heading text */
            color: #6256a5;              /* Sets heading color */
        }

        /* Calculator display/input field */
        #display {
            width: 100%;                 /* Uses full available width */
            height: 75px;                /* Sets display height */
            margin-bottom: 18px;         /* Adds space below display */
            padding: 15px;               /* Adds internal spacing */
            border: none;                /* Removes default border */
            border-radius: 15px;         /* Rounds display corners */
            background: #f1efff;         /* Sets display background */
            color: #333;                 /* Sets displayed text color */
            font-size: 30px;             /* Sets text size */
            text-align: right;           /* Aligns numbers to the right */
        }

        /* Arranges calculator buttons in a grid */
        .buttons {
            display: grid;                       /* Enables CSS Grid */
            grid-template-columns: repeat(4, 1fr); /* Creates four equal columns */
            gap: 10px;                            /* Adds space between buttons */
        }

        /* Common styling for all calculator buttons */
        button {
            height: 58px;                /* Sets button height */
            border: none;                /* Removes default border */
            border-radius: 15px;         /* Rounds button corners */
            background: #e9e5ff;         /* Sets default button background */
            color: #51458c;              /* Sets button text color */
            font-size: 21px;             /* Sets button text size */
            cursor: pointer;             /* Changes cursor to pointer */
            transition: 0.2s;            /* Makes hover animation smooth */
        }

        /* Applies effects when the mouse moves over a button */
        button:hover {
            background: #d5ccff;         /* Changes background color */
            transform: scale(1.04);      /* Slightly increases button size */
        }

        /* Styling for mathematical operator buttons */
        .operator {
            background: #ffdce8;
            color: #d64b80;
        }

        /* Styling for clear button */
        .clear {
            background: #ffbfc4;
            color: #a52e40;
        }

        /* Styling for equal button */
        .equal {
            background: #8b80e8;
            color: white;
        }

        /* Makes the zero button occupy two grid columns */
        .zero {
            grid-column: span 2;
        }

    </style>
</head>

<body>

<!-- Main calculator container -->
<div class="calculator">

    <!-- Calculator heading -->
    <h2>My Calculator</h2>

    <!-- Displays numbers and mathematical expressions.
         readonly prevents users from typing directly into the display. -->
    <input type="text" id="display" value="0" readonly>

    <!-- Container holding all calculator buttons -->
    <div class="buttons">

        <!-- Clear button: removes the current expression -->
        <button class="clear" onclick="clearDisplay()">C</button>

        <!-- Backspace button: removes the last character -->
        <button class="operator" onclick="deleteLast()">⌫</button>

        <!-- Adds percentage operator -->
        <button class="operator" onclick="add('%')">%</button>

        <!-- Adds division operator -->
        <button class="operator" onclick="add('/')">÷</button>

        <!-- Number buttons -->
        <button onclick="add('7')">7</button>
        <button onclick="add('8')">8</button>
        <button onclick="add('9')">9</button>

        <!-- Multiplication operator -->
        <button class="operator" onclick="add('*')">×</button>

        <button onclick="add('4')">4</button>
        <button onclick="add('5')">5</button>
        <button onclick="add('6')">6</button>

        <!-- Subtraction operator -->
        <button class="operator" onclick="add('-')">−</button>

        <button onclick="add('1')">1</button>
        <button onclick="add('2')">2</button>
        <button onclick="add('3')">3</button>

        <!-- Addition operator -->
        <button class="operator" onclick="add('+')">+</button>

        <!-- Zero button occupies two columns -->
        <button class="zero" onclick="add('0')">0</button>

        <!-- Decimal point button -->
        <button onclick="add('.')">.</button>

        <!-- Calculates the mathematical expression -->
        <button class="equal" onclick="calculate()">=</button>

    </div>

</div>

<script>

    // Gets the HTML input element using its ID.
    // This variable allows JavaScript to read and update the calculator display.
    let display = document.getElementById("display");


    // FUNCTION 1: add(value)
    // PURPOSE: Adds a number or mathematical operator to the display.
    // PARAMETER: value - the number or operator clicked by the user.
    function add(value) {

        // If the display contains 0 or Error, replace it with the new value.
        if (display.value === "0" ||
            display.value === "Error") {

            display.value = value;

        } else {

            // Otherwise, append the new value to the existing expression.
            display.value += value;
        }
    }


    // FUNCTION 2: clearDisplay()
    // PURPOSE: Clears the complete expression from the display.
    // PARAMETER: None.
    function clearDisplay() {

        // Resets the display to its initial value.
        display.value = "0";
    }


    // FUNCTION 3: deleteLast()
    // PURPOSE: Removes the last character from the display.
    // PARAMETER: None.
    function deleteLast() {

        // slice(0, -1) returns the string without its last character.
        // If the display becomes empty, || "0" sets it back to zero.
        display.value = display.value.slice(0, -1) || "0";
    }


    // FUNCTION 4: calculate()
    // PURPOSE: Evaluates the mathematical expression and displays the result.
    // PARAMETER: None.
    function calculate() {

        // try...catch handles errors without stopping the entire script.
        try {

            // Stores the current mathematical expression.
            let expression = display.value;


            // REGULAR EXPRESSION VALIDATION
            // Allows only digits, mathematical operators, decimal points and spaces.
            // Prevents unwanted characters from entering the calculation.
            if (!/^[0-9+\-*/%. ]+$/.test(expression)) {

                // Throws an error if invalid characters are found.
                throw new Error("Invalid");
            }


            // Checks whether the expression ends with a number.
            // For example: 10+5 is valid, but 10+ is invalid.
            if (!/[0-9]$/.test(expression)) {

                // Throws an error if the expression is incomplete.
                throw new Error("Invalid");
            }


            // FUNCTION CONSTRUCTOR
            // Function() creates and executes JavaScript code.
            // Here it evaluates the mathematical expression and returns its result.
            let result = Function(
                '"use strict"; return (' + expression + ')'
            )();


            // NUMBER VALIDATION
            // Number.isFinite() checks whether the result is a valid finite number.
            // Rejects Infinity and NaN.
            if (!Number.isFinite(result)) {

                // Throws an error if the result is invalid.
                throw new Error("Invalid");
            }


            // RESULT FORMATTING
            // toPrecision(12) limits the result to 12 significant digits.
            // Number() converts the formatted value back into a number.
            // This helps reduce unnecessary decimal digits.
            display.value = Number(result.toPrecision(12));


        } catch {

            // If any error occurs during calculation,
            // displays Error instead of stopping the application.
            display.value = "Error";
        }
    }

</script>

</body>
</html>
