<?php
/**
 * Layout público — fechamento do documento e assets.
 *
 * Variável esperada: $pageJs (string, opcional).
 */
$pageJs = $pageJs ?? 'pages/auth';
?>
    </main>
    <script src="<?= \App\Core\Controller::asset('assets/js/app.min.js') ?>" defer></script>
    <script src="<?= \App\Core\Controller::asset('assets/js/' . e($pageJs) . '.min.js') ?>" defer></script>
</body>
</html>
