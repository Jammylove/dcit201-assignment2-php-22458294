<?php
declare(strict_types=1);
// Jamila Ewusi - 22458294 - Question 1
require_once "StudentRecord.php";

$student = new StudentRecord("12345678", "Ama Serwaa");

echo "Name: " . $student->getName() . PHP_EOL;
echo "ID: " . $student->studentId . PHP_EOL;

var_dump($student->addScore("DCIT 201", 85));
var_dump($student->addScore("DCIT 201", 90));
var_dump($student->addScore("MATH 101", 150));
var_dump($student->addScore("dcit201", 70));
var_dump($student->addScore("STAT 202", 67));

echo "Courses: " . $student->getCourseCount() . PHP_EOL;
echo "Average: " . $student->getAverage() . PHP_EOL;
echo "DCIT 201 grade: " . $student->getGrade("DCIT 201") . PHP_EOL;
echo "STAT 202 grade: " . $student->getGrade("STAT 202") . PHP_EOL;
echo "ENGL 101 grade: " . $student->getGrade("ENGL 101") . PHP_EOL;
$student->setName("Ama Mensah");
echo "New name: " . $student->getName() . PHP_EOL;
try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Bad rename: " . $e->getMessage() . PHP_EOL;
}
echo "Name still: " . $student->getName() . PHP_EOL;

$newStudent = new StudentRecord("87654321", "Kofi Boateng");
echo "Empty average: " . $newStudent->getAverage() . PHP_EOL;

try {
    $bad = new StudentRecord("123", "Yaw");
} catch (InvalidArgumentException $e) {
    echo "Bad ID: " . $e->getMessage() . PHP_EOL;
}

try {
    $bad = new StudentRecord("11112222", "   ");
} catch (InvalidArgumentException $e) {
    echo "Empty name: " . $e->getMessage() . PHP_EOL;
}

try {
    echo $student->scores;
} catch (Error $e) {
    echo "Private scores: " . $e->getMessage() . PHP_EOL;
}

try {
    $student->studentId = "99999999";
} catch (Error $e) {
    echo "Readonly ID: " . $e->getMessage() . PHP_EOL;
}
