<?php
// Student: Abdullah Alfattani | Student ID: 2338121

require_once __DIR__ . '/bootstrap.php';
require_once dirname(__DIR__) . '/models/Power.php';
require_once dirname(__DIR__) . '/models/Person.php';
require_once dirname(__DIR__) . '/models/Database.php';
$powerResult = ''; $assessmentError = ''; $databases = [];
$professor = new Professor('Dr. Khalid', 15000.0);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        checkCsrf();
        if (($_POST['action'] ?? '') === 'power') {
            $base = filter_var($_POST['base'] ?? null, FILTER_VALIDATE_FLOAT);
            $exponent = filter_var($_POST['exponent'] ?? null, FILTER_VALIDATE_INT);
            if ($base === false || $exponent === false) throw new InvalidArgumentException('Enter a numeric base and an integer exponent.');
            $powerResult = sprintf('%s raised to %d = %s', $base, $exponent, power($base, $exponent));
        } elseif (($_POST['action'] ?? '') === 'databases') { $databases = Database::names(); }
        else { throw new InvalidArgumentException('Unknown assessment action.'); }
    } catch (InvalidArgumentException $error) { $assessmentError = $error->getMessage(); }
    catch (PDOException $error) { $assessmentError = 'Database connection failed. Start MariaDB and check the configuration.'; }
}
// Only views include this controller; direct POST requests render the assessment view.
if (realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) require dirname(__DIR__) . '/views/assessment.php';
