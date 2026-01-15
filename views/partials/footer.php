    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- JavaScript específico de la página -->
    <?php if (isset($jsFile) && $jsFile !== 'bootstrap.bundle.min.js'): ?>
        <script src="<?= asset('js/' . $jsFile) ?>"></script>
    <?php endif; ?>
    
    <!-- JavaScript adicionales opcionales -->
    <?php if (isset($additionalJS)): ?>
        <?php foreach ((array)$additionalJS as $js): ?>
            <?php if ($js !== 'bootstrap.bundle.min.js'): ?>
                <script src="<?= asset('js/' . $js) ?>"></script>
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
