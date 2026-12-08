<?php
// Student: Abdullah Alfattani | Student ID: 2338121

require_once dirname(__DIR__) . '/controllers/assessment.php';
require __DIR__ . '/header.php';
?>
<h1>PHP &amp; MariaDB assessment</h1>
<?php if ($assessmentError): ?><p role="alert" class="error"><?= escape($assessmentError) ?></p><?php endif; ?>
<section class="panel"><h2>1. Power function</h2><p>Iterative exponentiation by squaring, including zero and negative integer exponents. By convention, 0^0 = 1.</p><form method="post" action="../controllers/assessment.php"><input type="hidden" name="csrf" value="<?= escape($_SESSION['csrf']) ?>"><input type="hidden" name="action" value="power"><div class="fields"><div><label for="base">Base</label><input id="base" name="base" type="number" step="any" required value="2"></div><div><label for="exponent">Integer exponent</label><input id="exponent" name="exponent" type="number" step="1" min="-10000" max="10000" required value="8"></div></div><button>Calculate power</button></form><p role="status" id="power-result"><?= escape($powerResult) ?></p></section>
<section class="panel"><h2>2. Person / Professor inheritance</h2><p><code>Professor extends Person</code>. Person has name, speak() and getName(); Professor adds salary and Teach().</p><pre><?= escape($professor->speak() . "
" . $professor->getName() . "
Salary: SAR " . $professor->salary . "
" . $professor->Teach()) ?></pre></section>
<section class="panel"><h2>3. List databases</h2><p>Runs <code>SHOW DATABASES</code> using PDO in the Database model.</p><form method="post" action="../controllers/assessment.php"><input type="hidden" name="csrf" value="<?= escape($_SESSION['csrf']) ?>"><input type="hidden" name="action" value="databases"><button>Show databases</button></form><ul id="databases"><?php foreach ($databases as $name): ?><li><?= escape($name) ?></li><?php endforeach; ?></ul></section>
<?php require __DIR__ . '/footer.php'; ?>
