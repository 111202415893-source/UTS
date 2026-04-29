<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<style>
    /* Membuat font lebih kecil */
    .card, .card-body, .table, .table td, .table strong, .badge {
        font-size: 12px !important;
    }
    
    /* Menghilangkan semua garis table */
    .table, .table td, .table tr, .table tbody, .table-bordered {
        border: none !important;
    }
    
    /* Menghilangkan border pada card body */
    .card {
        border: none !important;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    
    /* Memberi efek transparan/putih bersih */
    .table td {
        padding: 10px 5px !important;
        border: none !important;
        background: transparent !important;
    }
    
    /* Optional: beri garis bawah tipis antar baris (bukan garis tabel) */
    .table tr {
        border-bottom: 1px solid #f0f0f0 !important;
    }
    
    .table tr:last-child {
        border-bottom: none !important;
    }
    
    /* Mengecilkan badge role */
    .badge {
        font-size: 10px !important;
        padding: 4px 8px !important;
    }
    
    /* Mengecilkan header card */
    .card-header h4 {
        font-size: 14px !important;
        font-weight: bold;
    }
    
    /* Membuat label lebih proposional */
    .table td:first-child {
        width: 25%;
        font-weight: 600;
    }
</style>

<div class="container mt-4">
    <div class="card">
        <div class="card-header text-black">
            <h4 class="mb-0">Profile Information</h4>
        </div>
        <div class="card-body">
            <table class="table">
                <tr>
                    <td width="20%" height="10%"><strong>Username</strong></td>
                    <td>
                        <?= session()->get('username') ?? '-' ?>
                        <span class="badge bg-info ms-2">
                            <?= session()->get('role') ?? 'User' ?>
                        </span>
                    </td>
                </tr>
                <tr>
                    <td><strong>Email</strong></td>
                    <td><?= session()->get('email') ?? '111202415893@mhs.dinus.ac.id' ?></td>
                </tr>
                <tr>
                    <td><strong>Login Time</strong></td>
                    <td><?= session()->get('loginTime') ?? date('Y-m-d H:i:s') ?></td>
                </tr>
                <tr>
                    <td><strong>Status</strong></td>
                    <td>
                        <span class="badge bg-success" style="background-color: #28a745 !important;">
                            ✅ Sudah Login
                        </span>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>