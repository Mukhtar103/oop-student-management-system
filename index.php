
<?php

declare(strict_types=1);

namespace App;

use InvalidArgumentException;


interface Printable
{
    public function display(): string;
}



class Student implements Printable
{
    public function __construct(
        private int $id,
        private string $name,
        private string $email
    ) {}

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function display(): string
    {
        return $this->id . " - " . $this->name
            . " - " . $this->email;
    }
}



class Course implements Printable
{
    public const MIN_CREDITS = 1;
    public const MAX_CREDITS = 6;

    public function __construct(
        private string $code,
        private string $title,
        private int $credits
    ) {}

    public function getCode(): string
    {
        return $this->code;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getCredits(): int
    {
        return $this->credits;
    }

    public function display(): string
    {
        return $this->code . " - " . $this->title
            . " (" . $this->credits . " Credits)";
    }
}


class Enrollment implements Printable
{
    public function __construct(
        private Student $student,
        private Course $course
    ) {}

    public function getStudent(): Student
    {
        return $this->student;
    }

    public function getCourse(): Course
    {
        return $this->course;
    }

    public function display(): string
    {
        return $this->student->getName()
            . " enrolled in "
            . $this->course->getTitle();
    }
}


final class Validator
{
    public static function validate(array $data): array
    {
        $errors = [];

        if (
            filter_var(
                $data["id"],
                FILTER_VALIDATE_INT,
                ["options" => ["min_range" => 1]]
            ) === false
        ) {
            $errors[] = "Student ID must be a positive integer.";
        }

        if ($data["name"] === "") {
            $errors[] = "Student name is required.";
        }

        if (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Enter a valid email address.";
        }

        if (!preg_match("/^[A-Z0-9-]{2,20}$/", $data["code"])) {
            $errors[] = "Enter a valid course code.";
        }

        if ($data["title"] === "") {
            $errors[] = "Course title is required.";
        }

        if (
            filter_var(
                $data["credits"],
                FILTER_VALIDATE_INT,
                [
                    "options" => [
                        "min_range" => Course::MIN_CREDITS,
                        "max_range" => Course::MAX_CREDITS
                    ]
                ]
            ) === false
        ) {
            $errors[] = "Credits must be between 1 and 6.";
        }

        return $errors;
    }
}


final class Renderer
{
    public static function escape(string $value): string
    {
        return htmlspecialchars(
            $value,
            ENT_QUOTES | ENT_SUBSTITUTE,
            "UTF-8"
        );
    }

    public static function render(Printable $object): string
    {
        return self::escape($object->display());
    }
}

function e(string $value): string
{
    return Renderer::escape($value);
}



$students = [];
$courses = [];
$enrollments = [];
$errors = [];

$fields = [
    "id",
    "name",
    "email",
    "code",
    "title",
    "credits"
];

$labels = [
    "id" => "Student ID",
    "name" => "Full Name",
    "email" => "Email Address",
    "code" => "Course Code",
    "title" => "Course Title",
    "credits" => "Credits"
];

$types = [
    "id" => "number",
    "name" => "text",
    "email" => "email",
    "code" => "text",
    "title" => "text",
    "credits" => "number"
];

$rows = [array_fill_keys($fields, "")];

$submitted = ($_SERVER["REQUEST_METHOD"] ?? "GET") === "POST";



if ($submitted) {

    $rows = [];

    $input = $_POST["records"] ?? [];

    if (!is_array($input) || count($input) < 1 || count($input) > 50) {
        $errors[] = "Submit between 1 and 50 records.";
        $input = [];
    }

    $validRows = [];
    $studentData = [];
    $courseData = [];
    $enrollmentKeys = [];

    foreach ($input as $rawRow) {

        $data = [];

        foreach ($fields as $field) {

            $value = is_array($rawRow)
                ? ($rawRow[$field] ?? "")
                : "";

            $data[$field] = is_string($value)
                ? trim($value)
                : "";
        }

        $data["code"] = strtoupper($data["code"]);

        $rows[] = $data;

        $number = count($rows);

        $rowErrors = Validator::validate($data);

        if (!empty($rowErrors)) {

            foreach ($rowErrors as $error) {
                $errors[] = "Record $number: " . $error;
            }

            continue;
        }

        $id = (int) $data["id"];
        $code = $data["code"];

        $studentInfo = [
            $data["name"],
            $data["email"]
        ];

        $courseInfo = [
            $data["title"],
            (int) $data["credits"]
        ];

        $key = $id . ":" . $code;

        if (
            isset($studentData[$id]) &&
            $studentData[$id] !== $studentInfo
        ) {
            $errors[] = "Record $number: Conflicting student information.";
            continue;
        }

        if (
            isset($courseData[$code]) &&
            $courseData[$code] !== $courseInfo
        ) {
            $errors[] = "Record $number: Conflicting course information.";
            continue;
        }

        if (isset($enrollmentKeys[$key])) {
            $errors[] = "Record $number: Duplicate enrollment.";
            continue;
        }

        $studentData[$id] = $studentInfo;
        $courseData[$code] = $courseInfo;
        $enrollmentKeys[$key] = true;

        $validRows[] = $data;
    }


    if (empty($errors)) {

        foreach ($validRows as $data) {

            $id = (int) $data["id"];
            $code = $data["code"];

            if (!isset($students[$id])) {

                $students[$id] = new Student(
                    $id,
                    $data["name"],
                    $data["email"]
                );
            }

            if (!isset($courses[$code])) {

                $courses[$code] = new Course(
                    $code,
                    $data["title"],
                    (int) $data["credits"]
                );
            }

            $enrollments[] = new Enrollment(
                $students[$id],
                $courses[$code]
            );
        }
    }

    if (empty($rows)) {
        $rows[] = array_fill_keys($fields, "");
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>EduManage | Student Management System</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <!-- Sidebar -->

    <aside class="sidebar">

        <div class="brand">

            <div class="logo">E</div>

            <div>
                <h2>EduManage</h2>
                <p>Academic Management</p>
            </div>

        </div>

        <span class="menu-title">WORKSPACE</span>

        <nav>

            <a href="#dashboard">Dashboard</a>

            <a href="#registration">Registration</a>

            <a href="#students">Students</a>

            <a href="#courses">Courses</a>

            <a href="#enrollments">Enrollments</a>

        </nav>

        <div class="sidebar-footer">

            Web Development II
            <br>
            Lecture 06 - PHP OOP

        </div>

    </aside>

    <!-- Main Content -->

    <main class="main">

        <header class="header">

            <div>

                <span class="subtitle">
                    ACADEMIC MANAGEMENT SYSTEM
                </span>

                <h1>Student Management System</h1>

                <p>
                    Manage students, courses and enrollments.
                </p>

            </div>

            <span class="badge">PHP OOP</span>

        </header>

        <!-- Dashboard Cards -->

        <section class="stats" id="dashboard">

            <div class="stat-card">

                <div class="stat-icon purple">S</div>

                <p>Total Students</p>

                <h2><?= count($students) ?></h2>

            </div>

            <div class="stat-card">

                <div class="stat-icon blue">C</div>

                <p>Total Courses</p>

                <h2><?= count($courses) ?></h2>

            </div>

            <div class="stat-card">

                <div class="stat-icon green">E</div>

                <p>Total Enrollments</p>

                <h2><?= count($enrollments) ?></h2>

            </div>

        </section>

        <!-- Error Messages -->

        <?php if (!empty($errors)): ?>

            <div class="alert error">

                <strong>Please correct the following errors:</strong>

                <ul>

                    <?php foreach ($errors as $error): ?>

                        <li><?= e($error) ?></li>

                    <?php endforeach; ?>

                </ul>

            </div>

        <?php endif; ?>

        <!-- Success Message -->

        <?php if ($submitted && empty($errors)): ?>

            <div class="alert success">

                Registration completed successfully.

                <?= count($students) ?> student(s),
                <?= count($courses) ?> course(s), and
                <?= count($enrollments) ?> enrollment(s)
                created.

            </div>

        <?php endif; ?>

        <!-- Registration Form -->

        <section class="card" id="registration">

            <h2>Student Registration</h2>

            <p class="description">

                Enter student and course information.
                You can add multiple records before submitting.

            </p>

            <form method="POST" action="index.php" novalidate>

                <div id="records">

                    <?php foreach ($rows as $index => $row): ?>

                        <div class="record">

                            <div class="record-header">

                                <h3 class="record-title">
                                    Record <?= $index + 1 ?>
                                </h3>

                                <button
                                    type="button"
                                    class="remove-btn"
                                    onclick="removeRecord(this)"
                                >
                                    Remove
                                </button>

                            </div>

                            <div class="form-grid">

                                <?php foreach ($fields as $field): ?>

                                    <div class="form-group">

                                        <label>

                                            <?= e($labels[$field]) ?>

                                            <input
                                                type="<?= $types[$field] ?>"
                                                name="records[<?= $index ?>][<?= $field ?>]"
                                                value="<?= e($row[$field]) ?>"
                                                placeholder="<?= e($labels[$field]) ?>"
                                                required
                                            >

                                        </label>

                                    </div>

                                <?php endforeach; ?>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

                <div class="actions">

                    <button
                        type="button"
                        class="btn secondary"
                        onclick="addRecord()"
                    >
                        + Add Record
                    </button>

                    <a href="index.php" class="btn secondary">
                        Reset
                    </a>

                    <button type="submit" class="btn primary">
                        Register Students
                    </button>

                </div>

            </form>

            <div class="notice">

                Records are stored temporarily in PHP arrays
                during the current request.

            </div>

        </section>

        <!-- Students Table -->

        <section class="card" id="students">

            <h2>Registered Students</h2>

            <p class="description">
                Student information and identity records.
            </p>

            <div class="table-wrapper">

                <table>

                    <thead>

                        <tr>
                            <th>Student ID</th>
                            <th>Full Name</th>
                            <th>Email Address</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php if (empty($students)): ?>

                            <tr>
                                <td colspan="3" class="empty">
                                    No students registered.
                                </td>
                            </tr>

                        <?php endif; ?>

                        <?php foreach ($students as $student): ?>

                            <tr>

                                <td>
                                    <?= $student->getId() ?>
                                </td>

                                <td>
                                    <?= e($student->getName()) ?>
                                </td>

                                <td>
                                    <?= e($student->getEmail()) ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </section>

        <!-- Courses Table -->

        <section class="card" id="courses">

            <h2>Available Courses</h2>

            <p class="description">
                Course information and academic credits.
            </p>

            <div class="table-wrapper">

                <table>

                    <thead>

                        <tr>
                            <th>Course Code</th>
                            <th>Course Title</th>
                            <th>Credits</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php if (empty($courses)): ?>

                            <tr>
                                <td colspan="3" class="empty">
                                    No courses available.
                                </td>
                            </tr>

                        <?php endif; ?>

                        <?php foreach ($courses as $course): ?>

                            <tr>

                                <td>
                                    <?= e($course->getCode()) ?>
                                </td>

                                <td>
                                    <?= e($course->getTitle()) ?>
                                </td>

                                <td>
                                    <?= $course->getCredits() ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </section>

        <!-- Enrollments Table -->

        <section class="card" id="enrollments">

            <h2>Enrollment Records</h2>

            <p class="description">
                Students and their registered courses.
            </p>

            <div class="table-wrapper">

                <table>

                    <thead>

                        <tr>
                            <th>#</th>
                            <th>Student</th>
                            <th>Course</th>
                            <th>Credits</th>
                            <th>Status</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php if (empty($enrollments)): ?>

                            <tr>
                                <td colspan="5" class="empty">
                                    No enrollment records found.
                                </td>
                            </tr>

                        <?php endif; ?>

                        <?php foreach ($enrollments as $i => $enrollment): ?>

                            <tr>

                                <td><?= $i + 1 ?></td>

                                <td>
                                    <?= e($enrollment->getStudent()->getName()) ?>
                                </td>

                                <td>
                                    <?= e($enrollment->getCourse()->getTitle()) ?>
                                </td>

                                <td>
                                    <?= $enrollment->getCourse()->getCredits() ?>
                                </td>

                                <td>
                                    <span class="status">Enrolled</span>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </section>

        <!-- Polymorphism Demonstration -->

        <?php if (!empty($enrollments)): ?>

            <section class="card">

                <h2>Polymorphism Demonstration</h2>

                <p class="description">

                    Different objects displayed through
                    the same Printable interface.

                </p>

                <div class="output">

                    <?php

                    $objects = array_merge(
                        array_values($students),
                        array_values($courses),
                        $enrollments
                    );

                    foreach ($objects as $object):

                    ?>

                        <p><?= Renderer::render($object) ?></p>

                    <?php endforeach; ?>

                </div>

            </section>

        <?php endif; ?>

        <footer>

            EduManage &copy; <?= date("Y") ?>
            | Web Development II
            | Lecture 06

        </footer>

    </main>

    <!-- JavaScript -->

    <script>

        let nextIndex = <?= count($rows) ?>;

        const fields = [
            ["id", "Student ID", "number"],
            ["name", "Full Name", "text"],
            ["email", "Email Address", "email"],
            ["code", "Course Code", "text"],
            ["title", "Course Title", "text"],
            ["credits", "Credits", "number"]
        ];

        function addRecord() {

            const container = document.getElementById("records");

            if (container.children.length >= 50) {
                alert("Maximum 50 records are allowed.");
                return;
            }

            const record = document.createElement("div");

            record.className = "record";

            const inputs = fields.map(([key, label, type]) => `
                <div class="form-group">
                    <label>
                        ${label}
                        <input
                            type="${type}"
                            name="records[${nextIndex}][${key}]"
                            placeholder="${label}"
                            required
                        >
                    </label>
                </div>
            `).join("");

            record.innerHTML = `
                <div class="record-header">
                    <h3 class="record-title">New Record</h3>

                    <button
                        type="button"
                        class="remove-btn"
                        onclick="removeRecord(this)"
                    >
                        Remove
                    </button>
                </div>

                <div class="form-grid">
                    ${inputs}
                </div>
            `;

            container.appendChild(record);

            nextIndex++;

            updateNumbers();
        }

        function removeRecord(button) {

            const container = document.getElementById("records");

            if (container.children.length <= 1) {
                alert("At least one record is required.");
                return;
            }

            button.closest(".record").remove();

            updateNumbers();
        }

        function updateNumbers() {

            document.querySelectorAll(".record-title")
                .forEach((title, index) => {

                    title.textContent = "Record " + (index + 1);

                });
        }

    </script>

</body>

</html>
