<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Stork POS</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<link rel="stylesheet"
href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap4.min.css">

<link rel="stylesheet"
href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700">

<style>

body {
    font-family: 'Source Sans Pro', sans-serif;
    font-size: 14px;
}

.brand-link{
    background:#5b4fd4;
}

.main-sidebar{
    background:linear-gradient(
        180deg,
        #5b4fd4,
        #7c5cff
    );
}

//.content-wrapper {
    //margin-top: 0 !important;
    //padding-top: 6px !important;
    //font-size: 14px;
   // min-height: calc(100vh - 56px) !important;
    //margin-left: 250px !important;
    //transition: margin-left .3s ease;
}

body.sidebar-collapse .content-wrapper {
    margin-left: 80px !important;
}

.main-sidebar {
    width: 250px !important;
    transition: width .3s ease;
}

body.sidebar-collapse .main-sidebar {
    width: 80px !important;
}

body.sidebar-collapse .main-sidebar .brand-text,
body.sidebar-collapse .main-sidebar .nav-link p,
body.sidebar-collapse .main-sidebar .nav-header {
    display: none !important;
}

.main-footer {
    margin-left: 250px !important;
    transition: margin-left .3s ease;
}

body.sidebar-collapse .main-footer {
    margin-left: 80px !important;
}

.content {
    padding-top: 0 !important;
    margin-top: 0 !important;
}

.container-fluid {
    padding-top: 0 !important;
}

.main-header {
    position: relative;
}

.toggle-btn {
    background: none;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 24px;
    cursor: pointer;
    padding: 6px 10px;
    color: #111827;
}

.card-title,
.card-body,
.card-header,
.nav-sidebar .nav-link,
.brand-text {
    font-size: 14px;
}

.content {
    padding-top: 0px !important;
}

.card{
    border-radius:0px;
}

.small-box{
    border-radius:0px;
}

.nav-sidebar .nav-link,
.nav-sidebar .nav-icon,
.nav-header,
.brand-link,
.brand-link .brand-text {
        color: #ffffff !important;
    }

</style>

</head>

<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">