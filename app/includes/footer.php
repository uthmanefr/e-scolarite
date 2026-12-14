<?php $layout = $layout ?? 'app'; ?>
<?php if ($layout === 'auth'): ?>
</main>
<?php else: ?>
        </main>
        <footer class="app-footer">
            <?= e(APP_NAME) ?> · <?= e(APP_ETABLISSEMENT) ?> · <?= date('Y') ?>
        </footer>
    </div>
</div>
<?php endif; ?>
<script src="/assets/js/main.js"></script>
<?php foreach ($pageScripts ?? [] as $script): ?>
<script src="<?= e($script) ?>"></script>
<?php endforeach; ?>
</body>
</html>
