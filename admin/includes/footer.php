            </div> <!-- container-fluid -->
        </div> <!-- page-content-wrapper -->
    </div> <!-- wrapper -->

    <!-- Footer -->
    <footer class="bg-white border-top">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 text-center">
                    <p class="mb-0 text-muted">&copy; <?php echo date('Y'); ?> Jewelry Shop - Hệ thống quản trị</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap core JavaScript -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>
    
    <!-- Custom scripts -->
    <script>
        // Toggle the side navigation
        $("#menu-toggle").click(function(e) {
            e.preventDefault();
            $("#wrapper").toggleClass("toggled");
            $("#sidebar-wrapper").toggleClass("active");
            // Store state in localStorage
            localStorage.setItem('sidebarToggled', $("#wrapper").hasClass("toggled"));
        });
        
        // Check if sidebar should be toggled based on localStorage
        $(document).ready(function() {
            if (localStorage.getItem('sidebarToggled') === 'true') {
                $("#wrapper").addClass("toggled");
                $("#sidebar-wrapper").addClass("active");
            }
            
            // Tooltip initialization
            $('[data-toggle="tooltip"]').tooltip();
            
            // Auto-hide alerts after 5 seconds
            setTimeout(function() {
                $('.alert').alert('close');
            }, 5000);
            
            // DataTables initialization
            $('.dataTable').DataTable({
                "language": {
                    "lengthMenu": "Hiển thị _MENU_ bản ghi mỗi trang",
                    "zeroRecords": "Không tìm thấy bản ghi nào",
                    "info": "Trang _PAGE_ / _PAGES_",
                    "infoEmpty": "Không có bản ghi nào",
                    "infoFiltered": "(lọc từ _MAX_ bản ghi)",
                    "search": "Tìm kiếm:",
                    "paginate": {
                        "first": "Đầu",
                        "last": "Cuối",
                        "next": "Tiếp",
                        "previous": "Trước"
                    }
                },
                "responsive": true,
                "autoWidth": false,
                "pageLength": 10
            });
        });
        
        // Responsive behavior for sidebar
        $(window).resize(function() {
            if ($(window).width() < 768) {
                $("#wrapper").addClass("toggled");
                $("#sidebar-wrapper").removeClass("active");
            } else {
                if (localStorage.getItem('sidebarToggled') !== 'true') {
                    $("#wrapper").removeClass("toggled");
                    $("#sidebar-wrapper").removeClass("active");
                }
            }
        });
        
        // Run once on page load
        $(window).trigger('resize');
        
        // Confirm delete with custom modal
        $('.btn-delete').on('click', function(e) {
            e.preventDefault();
            let deleteUrl = $(this).attr('href');
            
            // Show confirmation dialog
            $('#confirmDeleteModal').remove();
            $('body').append(`
                <div class="modal fade" id="confirmDeleteModal" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Xác nhận xóa</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <p>Bạn có chắc chắn muốn xóa mục này? Hành động này không thể hoàn tác.</p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Hủy</button>
                                <a href="${deleteUrl}" class="btn btn-danger">Xóa</a>
                            </div>
                        </div>
                    </div>
                </div>
            `);
            
            $('#confirmDeleteModal').modal('show');
        });
        
        // Add active class to current menu item based on URL
        $(document).ready(function() {
            const currentLocation = window.location.pathname;
            $('.list-group-item').each(function() {
                const link = $(this).attr('href');
                if (currentLocation.includes(link) && link !== '/') {
                    $(this).addClass('active');
                }
            });
        });
    </script>
</body>
</html> 