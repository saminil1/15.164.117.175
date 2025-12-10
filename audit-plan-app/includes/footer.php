            </div><!-- .content-wrapper -->
        </div><!-- .main-content -->

        <!-- 푸터 -->
        <footer class="main-footer">
            <p>COPYRIGHT (C) <?php echo date('Y'); ?> (주)아이지씨인증원. ALL RIGHTS RESERVED.</p>
        </footer>
    </div><!-- .app-container -->

    <script src="<?php echo APP_URL; ?>/assets/js/main.js"></script>
    <?php if (isset($pageScripts)): ?>
        <?php foreach ($pageScripts as $script): ?>
            <script src="<?php echo $script; ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
