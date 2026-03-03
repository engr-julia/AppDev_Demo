<?php
$isLoggedIn = false;
$name = null;
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
  <title>PHP on Conditional HTML Output</title>
</head>

<body class="bg-gray-100">
  <header class="bg-blue-500 text-white p-4">
    <div class="container mx-auto">
      <h1 class="text-3xl font-semibold">PHP on Conditional HTML Output</h1>
    </div>
  </header>

  <div class="container mx-auto p-4 mt-4">
    <div class="bg-white rounded-lg shadow-md p-6 mt-6">

      <!-- Conditional Output -->
      <?php if ($isLoggedIn && $name): ?>
        <p>Welcome <?= $name ?></p>

      <?php elseif ($isLoggedIn): ?>
        <p>Welcome to the app!</p>

      <?php else: ?>
        <p>Please log in to continue.</p>
      <?php endif; ?>

      <h1 class="text-3xl mt-4">Welcome</h1>

    </div>
  </div>
</body>

</html>
