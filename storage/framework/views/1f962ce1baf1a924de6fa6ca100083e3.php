<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($title ?? 'ML Integration'); ?></title>
    <script src="http://localhost:5173/<?php echo app('Illuminate\Foundation\Vite')(); ?>/client"></script>
    <script type="module" src="http://localhost:5173/resources/js/app.js"></script>
</head>
<body class="bg-[#000814] text-gray-100 antialiased">
    <?php $__inertiaSsrResponse = app(\Inertia\Ssr\SsrState::class)->setPage($page)->dispatch();  if ($__inertiaSsrResponse) { echo $__inertiaSsrResponse->body; } else { ?><script data-page="app" type="application/json"><?php echo json_encode($page); ?></script><div id="app"></div><?php } ?>
</body>
</html>
<?php /**PATH /var/www/resources/views/app.blade.php ENDPATH**/ ?>