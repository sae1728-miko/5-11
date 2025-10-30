<?php
class Student {
    private $name;
    private $studentId;

    public function __construct($name, $studentId) {
        $this->name = $name;
        $this->studentId = $studentId;
    }

    public function getName() {
        return $this->name;
    }

    public function getStudentId() {
        return $this->studentId;
    }
}

class Course {
    private $name;
    private $students = [];

    public function __construct($name) {
        $this->name = $name;
    }

    public function addStudent($student) {
        $this->students[] = $student;
    }

    public function getStudents() {
        return $this->students;
    }

    public function getName() {
        return $this->name;
    }
}

class Grade {
    private $student;
    private $course;
    private $grade;

    public function __construct($student, $course, $grade) {
        $this->student = $student;
        $this->course = $course;
        $this->grade = $grade;
    }

    public function getGrade() {
        return $this->grade;
    }

    public function getStudent() {
        return $this->student;
    }

    public function getCourse() {
        return $this->course;
    }
}

$student1 = new Student("田中太郎", "S001");
$student2 = new Student("佐藤花子", "S002");

$course1 = new Course("数学");
$course2 = new Course("英語");

$course1->addStudent($student1);
$course1->addStudent($student2);
$course2->addStudent($student2);

$grade1 = new Grade($student1, $course1, "A");
$grade2 = new Grade($student2, $course1, "B");
$grade3 = new Grade($student2, $course2, "A");

echo "【成績一覧】\n";
$grades = [$grades1, $grade2, $grade3];
foreach ($grades as $g) {
    echo $g->getStudent()->getName() . "(" . $g->getStudent()->getStudentId() . ") - " . $g->getCourse()->getName() . " : " . $g->getGrade() . "\n"; 
}
?>