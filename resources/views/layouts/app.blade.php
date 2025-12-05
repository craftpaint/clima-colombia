<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Clima Colombia')</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/modern-normalize/modern-normalize.css">
  <style>
    body{font-family: Arial, sans-serif; margin:20px;}
    header{display:flex;justify-content:space-between;align-items:center}
    .card{border:1px solid #ddd;padding:12px;border-radius:8px;margin:8px 0}
    .grid{display:grid;grid-template-columns:1fr 2fr;gap:20px}
    input,button{padding:8px;margin:6px 0}
  </style>
</head>
<body>
  <header>
    <h1>Clima Colombia</h1>
    <nav>
      <a href="<?php echo route('cities.index'); ?>">Inicio</a> |
      <a href="<?php echo route('cities.create'); ?>">Registrar ciudad</a>
    </nav>
  </header>

  <main>
    <?php if(session('success')): ?>
      <div class="card" style="background:#e6ffed;border-color:#a6f0b0"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <?php echo $__env->yieldContent('content'); ?>
  </main>

</body>
</html>
