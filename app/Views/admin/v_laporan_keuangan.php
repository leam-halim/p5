<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Rahasia - Laporan Keuangan</title>
    <link href="<?= base_url('css/sb-admin-2.min.css') ?>" rel="stylesheet">
</head>
<body id="page-top" class="bg-light">

    <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
        <h1 class="h4 mb-0 text-gray-800 ml-3"><strong>ERP</strong> PT. Techno Solusi</h1>
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <a class="nav-link text-danger font-weight-bold" href="<?= base_url('auth/logout') ?>">
                    Logout
                </a>
            </li>
        </ul>
    </nav>

    <div class="container-fluid">

        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Dashboard Keuangan Internal</h1>
            <span class="badge badge-danger p-2">Tingkat Keamanan: RAHASIA (Level 1)</span>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="card shadow mb-4 border-left-danger">
                    <div class="card-header py-3 bg-danger">
                        <h6 class="m-0 font-weight-bold text-white">
                            RESTRICTED ACCESS - ADMIN ONLY
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-warning" role="alert">
                            Selamat datang, <strong><?= session()->get('username') ?></strong>. Anda mengakses data dengan otorisasi <strong><?= strtoupper(session()->get('role')) ?></strong>. 
                            <br>Dilarang menyebarkan data ini tanpa izin dari Direksi.
                        </div>

                        <p>Berikut adalah rekapitulasi data keuangan perusahaan (Q1 2026):</p>

                        <div class="table-responsive mt-3">
                            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>Bulan</th>
                                        <th>Total Pemasukan</th>
                                        <th>Total Pengeluaran</th>
                                        <th>Net Profit</th>
                                        <th>Status Audit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Januari 2026</td>
                                        <td>Rp 5.250.000.000</td>
                                        <td>Rp 3.100.000.000</td>
                                        <td class="text-success font-weight-bold">Rp 2.150.000.000</td>
                                        <td><span class="badge badge-success">Verified</span></td>
                                    </tr>
                                    <tr>
                                        <td>Februari 2026</td>
                                        <td>Rp 4.800.000.000</td>
                                        <td>Rp 3.500.000.000</td>
                                        <td class="text-success font-weight-bold">Rp 1.300.000.000</td>
                                        <td><span class="badge badge-success">Verified</span></td>
                                    </tr>
                                    <tr>
                                        <td>Maret 2026</td>
                                        <td>Rp 6.100.000.000</td>
                                        <td>Rp 4.200.000.000</td>
                                        <td class="text-success font-weight-bold">Rp 1.900.000.000</td>
                                        <td><span class="badge badge-warning">Pending</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>

    </div>

</body>
</html>