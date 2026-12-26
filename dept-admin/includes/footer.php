            </main><!-- /.admin-content -->
        </div><!-- /.admin-main -->
    </div><!-- /.admin-layout -->
    <script>
    (function () {
        var MAX_UPLOAD_MB = 100;
        var MAX_UPLOAD_BYTES = MAX_UPLOAD_MB * 1024 * 1024;
        function validateDeptFiles(input) {
            if (!input || !input.files || !input.files.length) return true;
            for (var i = 0; i < input.files.length; i++) {
                if (input.files[i].size > MAX_UPLOAD_BYTES) {
                    var sizeMb = (input.files[i].size / (1024 * 1024)).toFixed(1);
                    alert('Selected file "' + input.files[i].name + '" (' + sizeMb + ' MB) exceeds the 100 MB upload limit.');
                    input.value = '';
                    return false;
                }
            }
            return true;
        }
        document.addEventListener('change', function (e) {
            if (e.target && e.target.matches('input[type="file"]')) {
                validateDeptFiles(e.target);
            }
        });
        document.addEventListener('submit', function (e) {
            var form = e.target;
            if (!form || !form.querySelectorAll) return;
            var inputs = form.querySelectorAll('input[type="file"]');
            for (var i = 0; i < inputs.length; i++) {
                if (!validateDeptFiles(inputs[i])) {
                    e.preventDefault();
                    inputs[i].focus();
                    return;
                }
            }
        });
    })();
    </script>
    <script src="../admin/js/multi-photo-picker.js?v=<?= @filemtime(__DIR__ . '/../../admin/js/multi-photo-picker.js') ?: '1' ?>"></script>
</body>
</html>
