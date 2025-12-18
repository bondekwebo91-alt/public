# PHP Basics — Guide + Exercise

This guide introduces the foundations of PHP: **variables, arrays, loops, and mixing PHP with HTML**.  
At the end, you will apply them in a small project.

---

## 🧩 1. Variables
A variable stores information you can reuse.  
It always starts with `$`.

```php
<?php
$firstName = "Emma";     // text (string)
$age = 22;               // number (integer)
$height = 1.72;          // decimal (float)
$isStudent = true;       // boolean

echo $firstName;         // prints Emma
echo $age + 5;           // prints 27
?>
```

---

## 🧩 2. Arrays
An array is a list of values.

**Simple array:**
```php
<?php
$colors = ["red", "green", "blue"];
echo $colors[0];   // prints "red"
?>
```

**Associative array (key → value):**
```php
<?php
$person = [
  "name" => "Alex",
  "city" => "Brussels",
  "age" => 30
];

echo $person["name"];  // prints "Alex"
?>
```

**Array of arrays:**
```php
<?php
$students = [
  ["name" => "Alice", "grade" => 16],
  ["name" => "Bob", "grade" => 12],
];

echo $students[0]["name"]; // prints "Alice"
?>
```

---

## 🧩 3. Loops
A loop repeats code for each element in an array.

```php
<?php
$animals = ["dog", "cat", "rabbit"];

foreach ($animals as $animal) {
  echo "I like " . $animal . "<br>";
}
?>
```

Output:
```
I like dog
I like cat
I like rabbit
```

---

## 🧩 4. PHP inside HTML
We can mix PHP code with HTML using `<?php ... ?>`.

```php
<?php
$title = "My Web Page";
?>
<!DOCTYPE html>
<html>
<head>
  <title><?php echo $title; ?></title>
</head>
<body>
  <h1>Welcome to <?php echo $title; ?>!</h1>
</body>
</html>
```

---

## 🧩 5. Example Project — Class Schedule

We’ll make a simple page that shows your weekly schedule.  
Use variables, arrays, and a loop.

**Starter:**
```php
<?php
$week = ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"];

$classes = [
  ["day" => "Monday", "subject" => "Math"],
  ["day" => "Tuesday", "subject" => "History"],
  ["day" => "Wednesday", "subject" => "Biology"],
  ["day" => "Thursday", "subject" => "Art"],
  ["day" => "Friday", "subject" => "Computer Science"],
];
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Weekly Schedule</title>
</head>
<body>
  <h1>My Weekly Schedule</h1>
  <ul>
    <?php
    // TODO: loop through $classes and display each day + subject
    ?>
  </ul>
</body>
</html>
```

**Expected Output:**
```
Monday: Math
Tuesday: History
Wednesday: Biology
Thursday: Art
Friday: Computer Science
```

---

## ⭐ Stretch Ideas
- Add a second subject per day.  
- Highlight Wednesday in bold.  
- Sort the days alphabetically before printing.  

---

## 🎁 Bonus — Functions
Once you see repetition, you can group code into a function.

```php
<?php
function greet($name) {
  return "Hello, " . $name . "!";
}

echo greet("Alice"); // prints "Hello, Alice!"
echo greet("Bob");   // prints "Hello, Bob!"
?>
```

---

✅ With these tools (variables, arrays, loops, PHP in HTML), you can already build small interactive pages!
