    </div> <!-- End main-content -->
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-dismiss alerts after 4 seconds
        setTimeout(function() {
            document.querySelectorAll('.alert-flash').forEach(function(alert) {
                var bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 4000);

        // Confirm delete
        function confirmDelete(url) {
            if (confirm('Yakin ingin menghapus laporan ini?')) {
                window.location.href = url;
            }
        }

        // Preview foto sebelum upload
        function previewFoto(input) {
            var preview = document.getElementById('fotoPreview');
            var previewContainer = document.getElementById('fotoPreviewContainer');
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    previewContainer.style.display = 'block';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>
