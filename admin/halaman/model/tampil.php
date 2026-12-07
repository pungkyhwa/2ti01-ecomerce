<div class="app-content-header">
    <div class="container-fluid">
    <div class="row">
        <div class="col-sm-6">
        <h1 class="mb-0 fs-3">Tampil Data Model</h1>
        </div>
        <div class="col-sm-6">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="index.php?page=home">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Tampil Data Model</li>
            </ol>
        </nav>
        </div>
    </div>
    </div>
</div>
<div class="app-content">
    <div class="container-fluid">
    <div class="row g-4">
        
        <!-- Quick Example -->
        <div class="col-md-9">
        <div class="card card-primary card-outline mb-4">
            <div class="card-header">
            <div class="card-title">
                <div class="row">
                    <div class="col-md-6">menampilkan data model </div>
                    <div class="col-md-6">
                       <a href="index.php?page=halaman/model/tambah"><button class="btn btn-success">tambah</button></a> 
                    </div>
                </div>
            
            </div>
            </div>
           
                <table id="example" class="display">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Model</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            include "function.php";
                            $queri = "select * from model_barang";
                            $data = tampil($queri);
                            $no = 1;
                            foreach ($data as $row) {
                        ?>
                        <tr>
                            <td><?php echo $no;?></td>
                            <td><?php echo $row['nm_model'];?></td>
                            <td><?php echo $row['keterangan'];?></td>
                            <td>
                                <a href="index.php?page=halaman/model/edit&id=<?php echo $row['id_model']?>">edit</a> 
                                | 
                                <a href="index.php?page=halaman/model/hapus&id=<?php echo $row['id_model']?>">hapus</a>
                            </td>
                        </tr>
                        <?php $no++; }?>
                    </tbody>
                </table>













        </div>
        </div>

    </div>
    </div>
</div>

<script src="https://cdn.datatables.net/3.1.5/js/dataTables.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/3.1.5/css/dataTables.dataTables.min.css">
<script>
    new DataTable('#example');
</script>