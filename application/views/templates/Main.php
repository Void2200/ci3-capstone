<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stork POS</title>
    
    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/plugins/fontawesome-free/css/all.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/dist/css/adminlte.min.css') ?>">
    
    <!-- Custom CSS (kung meron) -->
    <style>
        /* Fix para sa sidebar collapse */
        .sidebar-mini.sidebar-collapse .main-sidebar {
            width: 4.6rem !important;
        }
        .sidebar-mini.sidebar-collapse .content-wrapper {
            margin-left: 4.6rem !important;
        }
        
        /* Para hindi mag-overlap ang navbar */
        .content-wrapper {
            margin-left: 250px;
            min-height: calc(100vh - 57px);
            transition: margin-left 0.3s ease-in-out;
        }
        
        .main-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 1038;
        }
        
        .main-header {
            position: fixed;
            top: 0;
            left: 250px;
            right: 0;
            z-index: 1037;
            transition: left 0.3s ease-in-out;
        }
        
        /* Kapag naka-collapse ang sidebar */
        .sidebar-collapse .main-header {
            left: 4.6rem;
        }
        
        .sidebar-collapse .content-wrapper {
            margin-left: 4.6rem;
        }
        
        /* Para may space sa taas (dahil fixed ang navbar) */
        .content {
            padding-top: 57px;
        }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">

    <!-- WRAPPER - IMPORTANTE ITO! -->
    <div class="wrapper">
        
        <!-- Navbar -->
        <?php $this->load->view('templates/navbar'); ?>
        
        <!-- Sidebar -->
        <?php $this->load->view('templates/sidebar'); ?>
        
        <!-- Content Wrapper -->
        <div class="content-wrapper">
            <!-- Main Content -->
            <div class="content">
                <div class="container-fluid">
                    <!-- DITO ILALAGAY ANG DASHBOARD CONTENT -->
                    <?php $this->load->view($view, $data); ?>
                </div>
            </div>
        </div>
        
    </div>

    <!-- Scripts -->
    <script src="<?= base_url('assets/plugins/jquery/jquery.min.js') ?>"></script>
    <script src="<?= base_url('assets/plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= base_url('assets/dist/js/adminlte.min.js') ?>"></script>
    
    <script>
        // Initialize tooltips
        $(function () {
            $('[data-toggle="tooltip"]').tooltip();
            
            // Ensure sidebar state is correct
            if ($('body').hasClass('sidebar-collapse')) {
                $('.content-wrapper').css('margin-left', '4.6rem');
            }
        });
    </script>
</body>
</html>