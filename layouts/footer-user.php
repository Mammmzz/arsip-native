    </div>
    <!-- End Main Content -->

    <!-- Footer -->
    <?php include '../../../includes/footer-content.php'; ?>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    
    <!-- Toast Notification JS -->
    <script src="<?php echo get_asset_path('js/toast.js'); ?>"></script>

    <script>
        
        // Initialize DataTables
        $(document).ready(function() {
            if ($.fn.DataTable) {
                $('.datatable').DataTable({
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
                    },
                    pageLength: 10,
                    ordering: true,
                    searching: true,
                    responsive: true
                });
            }
        });

        // Confirm delete
        function confirmDelete(message = 'Yakin ingin menghapus data ini?') {
            return confirm(message);
        }
    </script>
</body>
</html>

